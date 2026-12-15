<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['nullable', Rule::in(['admin', 'pelanggan'])],
        ]);

        $adminEmail = strtolower((string) config('auth.admin_email'));
        $loginEmail = strtolower($data['email']);
        $selectedRole = $data['role'] ?? null;

        // Jika memilih role admin, email wajib sama dengan admin tunggal di config/.env
        if ($selectedRole === 'admin' && $loginEmail !== $adminEmail) {
            return back()
                ->withErrors(['email' => 'Email atau username admin tidak sesuai.'])
                ->onlyInput('email', 'role');
        }

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email', 'role');
        }

        /** @var User $user */
        $user = Auth::user();

        // Guard single-admin: akun ber-role admin di DB wajib sama dengan ADMIN_EMAIL
        if ($user->role === 'admin' && strtolower($user->email) !== $adminEmail) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun admin tidak valid.'])
                ->onlyInput('email', 'role');
        }

        // Jika form mengirim pilihan role, pastikan cocok dengan role asli di database
        if ($selectedRole !== null && $selectedRole !== $user->role) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['role' => 'Role yang dipilih tidak sesuai dengan akun ini.'])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function redirectByRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.products.index');
        }

        return redirect()->route('catalog.index');
    }
}