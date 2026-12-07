<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
  /**
   * Menampilkan instruksi verifikasi email.
   */
  public function notice()
  {
    if (request()->user()->hasVerifiedEmail()) {
      return redirect()->intended('/')
        ->with('success', 'Email kamu sudah terverifikasi.');
    }

    return response()->view('auth.verify-email');
  }

  /**
   * Memvalidasi tautan email bertanda tangan.
   */
  public function verify(EmailVerificationRequest $request)
  {
    if ($request->user()->hasVerifiedEmail()) {
      return redirect('/')
        ->with('success', 'Email kamu sudah terverifikasi.');
    }

    if ($request->user()->markEmailAsVerified()) {
      event(new Verified($request->user()));
    }

    return redirect('/')
      ->with('success', 'Email berhasil diverifikasi. Selamat menggunakan PinTa!');
  }

  /**
   * Mengirim ulang email verifikasi.
   */
  public function resend(Request $request)
  {
    if ($request->user()->hasVerifiedEmail()) {
      return redirect('/')
        ->with('success', 'Email kamu sudah terverifikasi.');
    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with('success', 'Tautan verifikasi baru berhasil dikirim. Periksa inbox atau folder spam.');
  }
}
