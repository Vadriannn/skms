<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan form login sederhana.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login.
     */
    public function login(Request $request)
    {
        $input = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $input['login'];
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $fieldType  => $loginInput,
            'password'  => $input['password'],
            'is_active' => true,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $roleLabel = match ($user->role) {
                'super_admin' => 'Administrator Utama',
                'validator'   => 'Validator',
                'data_entry'  => 'Penyusun Informasi',
                default       => ucfirst((string) $user->role),
            };

            ActivityLog::log(
                "{$user->name} ({$roleLabel}) login ke sistem [IP: {$request->ip()}]",
                'autentikasi',
                $user->id
            );

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        $existingUser = User::where($fieldType, $loginInput)->first();
        $reason = ($existingUser && !$existingUser->is_active) ? 'akun nonaktif' : 'kredensial salah';

        ActivityLog::log(
            "Percobaan login gagal untuk \"{$loginInput}\" ({$reason}) [IP: {$request->ip()}]",
            'auth',
            $existingUser?->id
        );

        return back()->withErrors([
            'login' => 'Username/email atau password salah, atau akun Anda dinonaktifkan.',
        ])->onlyInput('login');
    }

    /**
     * Logout user dari sistem.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::log(
                "{$user->name} logout dari sistem [IP: {$request->ip()}]",
                'autentikasi',
                $user->id
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
