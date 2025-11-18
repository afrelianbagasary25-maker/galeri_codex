<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Halaman login
     */
    public function showLogin(Request $request)
    {
        $isAdminPath = str_contains($request->path(), 'admin');

        if (Auth::check()) {

            // Jika admin dan akses admin → dashboard admin
            if ($isAdminPath && Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Jika user biasa & akses login biasa → ke home
            if (!$isAdminPath && !Auth::user()->isAdmin()) {
                return redirect()->route('home');
            }

            // Jika role tidak sesuai path → paksa logout
            Auth::logout();
        }

        return view('auth.login', ['isAdminPath' => $isAdminPath]);
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $isAdminPath = str_contains($request->path(), 'admin');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Jika akun nonaktif
            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
                ])->onlyInput('email');
            }

            // Login halaman admin
            if ($isAdminPath) {

                // Jika admin → dashboard admin
                if ($user->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                }

                // Jika bukan admin → tolak
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Anda tidak memiliki akses ke area admin.',
                ])->onlyInput('email');
            }

            // Login halaman user biasa
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Halaman register
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Proses register
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Daftarkan user sebagai user biasa (bukan admin)
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => false,
            'status' => true,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
