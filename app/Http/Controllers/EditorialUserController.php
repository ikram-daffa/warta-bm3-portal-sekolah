<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class EditorialUserController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        $roleFilter = $request->string('peran')->trim()->toString();
        $searchQuery = $request->string('q')->trim()->toString();

        $users = User::query()
            ->withCount('posts')
            ->when(
                in_array($roleFilter, User::availableRoles(), true),
                fn (Builder $query): Builder => $query->where('role', $roleFilter)
            )
            ->when($searchQuery !== '', function (Builder $query) use ($searchQuery): void {
                $escaped = addcslashes($searchQuery, '%_\\');
                $query->where(function (Builder $subQuery) use ($escaped): void {
                    $subQuery
                        ->where('name', 'like', "%{$escaped}%")
                        ->orWhere('email', 'like', "%{$escaped}%")
                        ->orWhere('unit', 'like', "%{$escaped}%");
                });
            })
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'teacher' THEN 2 WHEN 'editor' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        $countsByRole = User::query()
            ->selectRaw('role, count(*) as aggregate')
            ->groupBy('role')
            ->pluck('aggregate', 'role');

        return view('dashboard.users.index', [
            'user' => $actor,
            'managedUsers' => $users,
            'roleFilter' => $roleFilter,
            'searchQuery' => $searchQuery,
            'roleCounts' => [
                'total' => (int) $countsByRole->sum(),
                'teacher' => (int) ($countsByRole[User::ROLE_TEACHER] ?? 0),
                'editor' => (int) ($countsByRole[User::ROLE_EDITOR] ?? 0),
                'admin' => (int) ($countsByRole[User::ROLE_ADMIN] ?? 0),
                'student' => (int) ($countsByRole[User::ROLE_STUDENT] ?? 0),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(User::availableRoles())],
            'unit' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        $created = User::query()->create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'unit' => trim($validated['unit']),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('editorial.users.index')
            ->with('status', "Akun {$created->name} ({$created->roleLabel()}) berhasil dibuat.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        $validated = $request->validate([
            'role' => ['required', Rule::in(User::availableRoles())],
            'unit' => ['nullable', 'string', 'max:120'],
        ]);

        if ($actor->id === $user->id && $validated['role'] !== User::ROLE_ADMIN) {
            return redirect()->route('editorial.users.index')
                ->withErrors(['role' => 'Peran akun Admin yang sedang aktif digunakan tidak dapat diturunkan sendiri.']);
        }

        $payload = ['role' => $validated['role']];
        if (array_key_exists('unit', $validated) && filled($validated['unit'])) {
            $payload['unit'] = trim((string) $validated['unit']);
        }

        $user->update($payload);

        return redirect()->route('editorial.users.index')
            ->with('status', "Data akun {$user->name} diperbarui menjadi {$user->roleLabel()}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        if ($actor->id === $user->id) {
            return redirect()->route('editorial.users.index')
                ->withErrors(['user' => 'Akun Admin yang sedang aktif digunakan tidak dapat dihapus.']);
        }

        $deletedName = $user->name;
        $user->delete();

        return redirect()->route('editorial.users.index')
            ->with('status', "Akun {$deletedName} telah dihapus.");
    }
}
