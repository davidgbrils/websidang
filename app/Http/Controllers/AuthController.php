<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = $credentials['email'];
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';
        $email = $field === 'email' ? $login : Mahasiswa::where('nim', $login)->value('email');

        if (! $email || ! Auth::attempt(['email' => $email, 'password' => $credentials['password'], 'is_active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email/NIM atau password tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->dashboardFor($request->user()->primaryRole()));
    }

    public function showRegisterMahasiswa(): View
    {
        return view('auth.register-mahasiswa');
    }

    public function registerMahasiswa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:40', 'unique:mahasiswas,nim'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'role' => 'mahasiswa',
                'is_active' => true,
                'status' => 'active',
            ]);

            $role = Role::where('name', 'mahasiswa')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama' => $data['name'],
                'email' => $data['email'],
                'telepon' => $data['phone'],
                'phone' => $data['phone'],
                'status' => 'active',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/mahasiswa/dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function dashboardFor(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/dashboard',
            'operator' => '/admin/dashboard',
            'dosen_penguji' => '/dosen-penguji/dashboard',
            'dosen_pembimbing' => '/dosen-pembimbing/dashboard',
            'kaprodi' => '/kaprodi/dashboard',
            'staff' => '/staff/dashboard',
            default => '/mahasiswa/dashboard',
        };
    }
}
