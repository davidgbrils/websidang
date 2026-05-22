<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update($data);
        $user->mahasiswa?->update(['email' => $data['email'], 'phone' => $data['phone'] ?? null, 'telepon' => $data['phone'] ?? null]);
        $user->dosen?->update(['email' => $data['email'], 'phone' => $data['phone'] ?? null, 'telepon' => $data['phone'] ?? null]);
        $user->staff?->update(['email' => $data['email'], 'phone' => $data['phone'] ?? null, 'telepon' => $data['phone'] ?? null]);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => Hash::make($data['new_password'])]);

        return back()->with('status', 'Password berhasil diperbarui.');
    }
}
