<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class EditorialUserController extends Controller
{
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

        return redirect()->route('dashboard.index')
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
            return redirect()->route('dashboard.index')
                ->withErrors(['role' => 'Peran akun Admin yang sedang aktif digunakan tidak dapat diturunkan sendiri.']);
        }

        $payload = ['role' => $validated['role']];
        if (array_key_exists('unit', $validated) && filled($validated['unit'])) {
            $payload['unit'] = trim((string) $validated['unit']);
        }

        $user->update($payload);

        return redirect()->route('dashboard.index')
            ->with('status', "Data akun {$user->name} diperbarui menjadi {$user->roleLabel()}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        if ($actor->id === $user->id) {
            return redirect()->route('dashboard.index')
                ->withErrors(['user' => 'Akun Admin yang sedang aktif digunakan tidak dapat dihapus.']);
        }

        $deletedName = $user->name;
        $user->delete();

        return redirect()->route('dashboard.index')
            ->with('status', "Akun {$deletedName} telah dihapus.");
    }
}
