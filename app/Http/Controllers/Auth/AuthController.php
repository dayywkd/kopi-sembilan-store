<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('filament.admin.pages.dashboard')
                : redirect()->route('customer.dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses autentikasi login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();
        $levelKey = 'login_lockout_level:' . $throttleKey;

        // Cek jika sedang dalam masa lockout
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            $msg = __trans(
                'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $seconds . ' detik.',
                'Too many login attempts. Please try again in ' . $seconds . ' seconds.'
            );

            return back()
                ->withErrors(['email' => $msg])
                ->with('lockout_seconds', $seconds)
                ->withInput();
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);
            \Illuminate\Support\Facades\Cache::forget($levelKey);

            // Redirect kondisional sesuai role (Smart Redirect)
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('filament.admin.pages.dashboard'));
            }
            if ($request->has('redirect')) {
                return redirect($request->input('redirect'));
            }
            return redirect()->intended(route('customer.dashboard'));
        }

        // Login gagal: hit rate limiter dengan durasi lockout bertingkat (60s, 120s, 240s, dst)
        $level = (int) \Illuminate\Support\Facades\Cache::get($levelKey, 1);
        $decaySeconds = (int) min(60 * pow(2, max(0, $level - 1)), 3600);

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, $decaySeconds);

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Naikkan level lockout untuk kegagalan berikutnya
            \Illuminate\Support\Facades\Cache::put($levelKey, $level + 1, now()->addHours(24));
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            $msg = __trans(
                'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $seconds . ' detik.',
                'Too many login attempts. Please try again in ' . $seconds . ' seconds.'
            );

            return back()
                ->withErrors(['email' => $msg])
                ->with('lockout_seconds', $seconds)
                ->withInput();
        }

        return back()->withErrors([
            'email' => __trans('Email atau password yang dimasukkan salah.', 'The provided email or password is incorrect.'),
        ])->onlyInput('email');
    }

    /**
     * Tampilkan form registrasi.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('filament.admin.pages.dashboard')
                : redirect()->route('customer.dashboard');
        }
        return view('auth.register');
    }

    /**
     * Proses pendaftaran user baru.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Akun baru mendapatkan role default 'customer'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')
            ->with('welcome', 'Pendaftaran berhasil! Selamat datang di Toko Kopi Sembilan.');
    }

    /**
     * Proses logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Tampilkan form Lupa Password.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim tautan reset password ke email.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        // 1. Jika tidak terdaftar, beri tahu user
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar.',
            ])->onlyInput('email');
        }

        // 2. Jika terdaftar, buat token
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );

        // 3. Kirim email
        try {
            Mail::send('emails.forgot-password', ['token' => $token, 'email' => $user->email, 'name' => $user->name], function($message) use($request) {
                $message->to($request->email);
                $message->subject('Reset Password | Toko Kopi Sembilan');
            });
            logger()->info('Email reset password berhasil dikirim ke: ' . $request->email);
        } catch (\Throwable $e) {
            logger()->error('Gagal mengirim email reset password', [
                'email'     => $request->email,
                'mailer'    => config('mail.default'),
                'error'     => $e->getMessage(),
                'class'     => get_class($e),
                'trace'     => $e->getTraceAsString(),
            ]);
        }

        return back()->with('status', 'Tautan untuk memperbarui kata sandi telah dikirim ke email Anda.');
    }

    /**
     * Tampilkan form reset password.
     */
    public function showResetPassword($token, Request $request)
    {
        $email = $request->email;
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        if (!$record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Tautan reset password tidak valid atau telah kedaluwarsa.']);
        }

        // Cek kedaluwarsa token (60 menit)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Tautan reset password telah kedaluwarsa.']);
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Update password baru.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Tautan reset password tidak valid atau telah kedaluwarsa.']);
        }

        // Update password user
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            // Hapus token
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return redirect()->route('login')
                ->with('status', 'Kata sandi Anda berhasil diperbarui! Silakan log in menggunakan kata sandi baru.');
        }

        return back()->withErrors(['email' => 'Gagal memperbarui kata sandi. Pengguna tidak ditemukan.']);
    }
}
