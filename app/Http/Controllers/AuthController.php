<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('guest.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'Super Admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('guest.home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('guest.register');
    }

    // Proses register pelanggan
    public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    // Membuat akun dan profil pelanggan dalam satu transaksi.
    $user = DB::transaction(function () use ($data) {

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pelanggan',
        ]);

        $nameParts = explode(' ', trim($data['name']), 2);

        Pelanggan::create([
            'user_id' => $user->id,
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'email' => $data['email'],
        ]);

        return $user;
    });

    // Mengirim link reset password ke email pelanggan.
    try {
        $status = Password::sendResetLink([
            'email' => $user->email,
        ]);
    } catch (\Throwable $e) {
        Log::warning('Gagal mengirim link reset password', [
            'user_id' => $user->id,
            'message' => $e->getMessage(),
        ]);

        $status = null;
    }

    Auth::login($user);
    $request->session()->regenerate();

    if ($status === Password::RESET_LINK_SENT) {
        return redirect()->route('guest.home')
            ->with('success', 'Registrasi berhasil! Link reset password telah dikirim ke email Anda.');
    }

    return redirect()->route('guest.home')
        ->with('success', 'Registrasi berhasil! Selamat datang di Aroma Avvolgente.');
}

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

   public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->user();

        if (!$googleUser->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Google tidak memberikan alamat email.']);
        }

        $user = DB::transaction(function () use ($googleUser) {
            $email = $googleUser->getEmail();

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: 'Pengguna Google',
                    'email' => $email,
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'pelanggan',
                ]);
            }

            // Buat atau hubungkan profil pelanggan untuk akun pelanggan.
            if ($user->role === 'pelanggan') {
                $pelanggan = Pelanggan::where('email', $email)->first();

                if (!$pelanggan) {
                    $nameParts = explode(' ', trim($user->name), 2);

                    Pelanggan::create([
                        'user_id' => $user->id,
                        'first_name' => $nameParts[0],
                        'last_name' => $nameParts[1] ?? '',
                        'email' => $email,
                    ]);
                } elseif (!$pelanggan->user_id) {
                    $pelanggan->update([
                        'user_id' => $user->id,
                    ]);
                }
            }

            return $user;
        });

        Auth::login($user);
        request()->session()->regenerate();

        if ($user->role === 'Super Admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('guest.home')
            ->with('success', 'Login dengan Google berhasil!');

    } catch (\Throwable $e) {
        Log::error('Google Login Error', [
            'message' => $e->getMessage(),
            'exception' => get_class($e),
        ]);

        return redirect()->route('login')
            ->withErrors(['email' => 'Login Google gagal. Silakan coba kembali.']);
    }
}
    // Proses logout

    // Menampilkan halaman lupa password
    public function showForgotPassword()
    {
        return view('guest.forgot-password');
    }

    // Mengirim link reset password ke email
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Link reset password berhasil dikirim ke email Anda.')
            : back()->withErrors([
                'email' => __($status),
            ]);
    }

    // Menampilkan halaman untuk membuat password baru
    public function showResetForm(Request $request, string $token)
    {
        return view('guest.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Memproses perubahan password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guest.home')
            ->with('success', 'Anda berhasil logout.');
    }
}


