<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Memeriksa email dan password, lalu mengirim OTP.
     * Pengguna BELUM dianggap login sampai OTP benar.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', trim($credentials['email']))->first();

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password) ||
            $user->status !== 'active'
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ]);
        }

        // Buat OTP 6 digit dan simpan hash-nya, bukan kode aslinya.
        $otp = (string) random_int(100000, 999999);

        DB::table('login_otps')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5),
                'last_sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        try {
            Mail::raw(
                "Halo {$user->name},\n\nKode OTP login PinTa kamu adalah: {$otp}\n\nKode ini berlaku selama 5 menit dan hanya dapat digunakan satu kali. Jangan bagikan kode ini kepada siapa pun.\n\nJika kamu tidak merasa melakukan login, abaikan email ini.\n\nSalam,\nTim PinTa",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Kode OTP Login PinTa');
                }
            );
        } catch (Throwable $exception) {
            DB::table('login_otps')->where('user_id', $user->id)->delete();

            report($exception);

            throw ValidationException::withMessages([
                'email' => 'Kode OTP gagal dikirim. Silakan coba lagi beberapa saat.',
            ]);
        }

        // Simpan identitas sementara di session, tanpa membuat sesi autentikasi.
        $request->session()->put('login_otp_user_id', $user->id);
        $request->session()->put('login_otp_email', $user->email);

        return redirect()->route('login.otp')
            ->with('success', 'Kode OTP sudah dikirim ke email kamu. Periksa inbox atau folder spam.');
    }

    /**
     * Menampilkan halaman input OTP.
     */
    public function showOtp(Request $request)
    {
        if (!$request->session()->has('login_otp_user_id')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        return view('auth.login-otp', [
            'email' => $request->session()->get('login_otp_email'),
        ]);
    }

    /**
     * Memeriksa OTP dan baru kemudian membuat sesi login.
     */
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $userId = $request->session()->get('login_otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi OTP tidak ditemukan. Silakan login kembali.']);
        }

        $otpRecord = DB::table('login_otps')->where('user_id', $userId)->first();

        if (!$otpRecord) {
            $this->clearOtpSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Kode OTP tidak ditemukan. Silakan login kembali.']);
        }

        if (now()->greaterThan(\Illuminate\Support\Carbon::parse($otpRecord->expires_at))) {
            DB::table('login_otps')->where('user_id', $userId)->delete();
            $this->clearOtpSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Kode OTP sudah kedaluwarsa. Silakan login kembali.']);
        }

        if ((int) $otpRecord->attempts >= 5) {
            DB::table('login_otps')->where('user_id', $userId)->delete();
            $this->clearOtpSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Batas percobaan OTP habis. Silakan login kembali.']);
        }

        if (!Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $attempts = (int) $otpRecord->attempts + 1;

            DB::table('login_otps')
                ->where('user_id', $userId)
                ->update([
                    'attempts' => $attempts,
                    'updated_at' => now(),
                ]);

            if ($attempts >= 5) {
                DB::table('login_otps')->where('user_id', $userId)->delete();
                $this->clearOtpSession($request);

                return redirect()->route('login')
                    ->withErrors(['email' => 'Batas percobaan OTP habis. Silakan login kembali.']);
            }

            throw ValidationException::withMessages([
                'otp' => 'Kode OTP salah. Sisa percobaan: ' . (5 - $attempts) . '.',
            ]);
        }

        $user = User::find($userId);

        if (!$user || $user->status !== 'active') {
            DB::table('login_otps')->where('user_id', $userId)->delete();
            $this->clearOtpSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun tidak tersedia atau tidak aktif.']);
        }

        // OTP hanya bisa dipakai satu kali.
        DB::table('login_otps')->where('user_id', $userId)->delete();
        $this->clearOtpSession($request);

        Auth::login($user);
        $request->session()->regenerate();

        // Email yang belum diverifikasi tetap boleh login,
        // tetapi diarahkan ke halaman verifikasi email.
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('success', 'Login berhasil. Silakan verifikasi email untuk menggunakan fitur PinTa.');
        }

        return redirect()->intended('/')
            ->with('success', 'Login dan verifikasi OTP berhasil. Selamat datang kembali!');
    }

    /**
     * Kirim ulang OTP dengan jeda minimal 60 detik.
     */
    public function resendOtp(Request $request)
    {
        $userId = $request->session()->get('login_otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi OTP tidak ditemukan. Silakan login kembali.']);
        }

        $user = User::find($userId);
        $otpRecord = DB::table('login_otps')->where('user_id', $userId)->first();

        if (!$user || !$otpRecord || $user->status !== 'active') {
            $this->clearOtpSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login kembali untuk meminta OTP baru.']);
        }

        $secondsSinceLastSent = \Illuminate\Support\Carbon::parse(
            $otpRecord->last_sent_at
        )->diffInSeconds(now());

        if ($secondsSinceLastSent < 60) {
            $remaining = 60 - $secondsSinceLastSent;

            return back()->withErrors([
                'otp' => "Tunggu {$remaining} detik sebelum meminta OTP baru.",
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('login_otps')
            ->where('user_id', $userId)
            ->update([
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5),
                'last_sent_at' => now(),
                'updated_at' => now(),
            ]);

        try {
            Mail::raw(
                "Halo {$user->name},\n\nKode OTP login PinTa kamu adalah: {$otp}\n\nKode ini berlaku selama 5 menit dan hanya dapat digunakan satu kali. Jangan bagikan kode ini kepada siapa pun.\n\nJika kamu tidak merasa melakukan login, abaikan email ini.\n\nSalam,\nTim PinTa",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Kode OTP Login PinTa');
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'otp' => 'OTP gagal dikirim. Silakan coba lagi nanti.',
            ]);
        }

        return back()->with('success', 'OTP baru berhasil dikirim. Periksa email kamu.');
    }

    private function clearOtpSession(Request $request): void
    {
        $request->session()->forget([
            'login_otp_user_id',
            'login_otp_email',
        ]);
    }

    /**
     * Memproses logout user.
     */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Kamu berhasil logout.');
    }
}
