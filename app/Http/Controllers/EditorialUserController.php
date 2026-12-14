<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EditorialUserController extends Controller
{
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->isAdmin(), 403);

        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EDITOR, User::ROLE_STUDENT])],
        ]);

        if ($actor->id === $user->id && $validated['role'] !== User::ROLE_ADMIN) {
            return redirect()->route('dashboard.index')
                ->withErrors(['role' => 'Peran akun Admin yang sedang aktif digunakan tidak dapat diturunkan sendiri.']);
        }

        $user->update([
            'role' => $validated['role'],
        ]);

        return redirect()->route('dashboard.index')
            ->with('status', "Peran {$user->name} berhasil diperbarui menjadi {$user->roleLabel()}.");
    }
}
