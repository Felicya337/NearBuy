<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use App\Support\ValidationText;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendCode(Request $request, OtpService $otp)
    {
        $request->validate(['email' => ['required', 'email']], ValidationText::MESSAGES, ValidationText::ATTRIBUTES);

        $email = Str::lower(trim($request->input('email')));

        if (User::where('email', $email)->whereNotNull('email_verified_at')->exists()) {
            $otp->send($email, 'reset');
        }

        session(['reset_email' => $email]);

        // Pesan sama baik email terdaftar maupun tidak (anti enumerasi akun)
        return redirect()->route('password.reset.form')
            ->with('status', 'Jika email terdaftar, kode 6 digit sudah dikirim. Cek inbox atau folder spam.');
    }

    public function showReset()
    {
        if (! session('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset', ['email' => session('reset_email')]);
    }

    public function reset(Request $request, OtpService $otp)
    {
        $email = session('reset_email');
        if (! $email) {
            return redirect()->route('password.request');
        }

        $data = $request->validate([
            'code'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], ValidationText::MESSAGES, ValidationText::ATTRIBUTES);

        if (! $otp->check($email, 'reset', $data['code'])) {
            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->forceFill(['password' => $data['password']])->save();

        $request->session()->forget('reset_email');

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk.');
    }

    public function resend(OtpService $otp)
    {
        $email = session('reset_email');
        if (! $email) {
            return redirect()->route('password.request');
        }

        if (User::where('email', $email)->whereNotNull('email_verified_at')->exists()) {
            $otp->send($email, 'reset');
        }

        return back()->with('status', 'Jika email terdaftar, kode baru sudah dikirim.');
    }
}
