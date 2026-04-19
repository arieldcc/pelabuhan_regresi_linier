<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PIMPINAN])],
            'photo' => ['nullable', 'image', 'max:2048'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('profile-photos', 'public')
            : null;

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'photo_path' => $photoPath,
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi akun telah berhasil dan akses ke sistem telah diberikan sesuai peran pengguna.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'login' => 'Username/email atau password tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showForgotPassword(Request $request)
    {
        return view('auth.forgot-password', [
            'captcha' => $this->refreshCaptcha($request),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:8'],
            'captcha_answer' => ['required', 'integer'],
        ]);

        $captcha = $request->session()->get('password_reset_captcha');
        $expectedAnswer = data_get($captcha, 'left', 0) + data_get($captcha, 'right', 0);

        if ((int) $validated['captcha_answer'] !== $expectedAnswer) {
            $this->refreshCaptcha($request);

            return back()
                ->withErrors(['captcha_answer' => 'Hasil penjumlahan captcha tidak benar.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $field = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $validated['login'])->first();

        if (! $user) {
            $this->refreshCaptcha($request);

            return back()
                ->withErrors(['login' => 'Username/email tidak ditemukan.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->forget('password_reset_captcha');

        return redirect()->route('login')
            ->with('success', 'Password telah diperbarui dan akun dapat digunakan kembali melalui halaman masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Sesi autentikasi telah diakhiri.');
    }

    private function refreshCaptcha(Request $request): array
    {
        $captcha = [
            'left' => random_int(1, 9),
            'right' => random_int(1, 9),
        ];

        $request->session()->put('password_reset_captcha', $captcha);

        return $captcha;
    }
}
