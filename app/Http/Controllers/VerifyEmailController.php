<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use App\Support\ValidationText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    public function show()
    {
        if (! session('otp_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify', ['email' => session('otp_email')]);
    }

    public function verify(Request $request, OtpService $otp)
    {
        $email = session('otp_email');
        if (! $email) {
            return redirect()->route('login');
        }

        $request->validate(['code' => ['required', 'digits:6']], ValidationText::MESSAGES, ValidationText::ATTRIBUTES);

        if (! $otp->check($email, 'verify', $request->input('code'))) {
            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->forceFill(['email_verified_at' => now()])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('otp_email');

        return redirect()->route('dashboard')->with('status', 'Email berhasil diverifikasi. Selamat datang!');
    }

    public function resend(OtpService $otp)
    {
        $email = session('otp_email');
        if (! $email) {
            return redirect()->route('login');
        }

        $sent = $otp->send($email, 'verify');

        return back()->with('status', $sent
            ? 'Kode baru sudah dikirim.'
            : 'Tunggu 60 detik sebelum meminta kode lagi, atau periksa pengaturan email server.');
    }
}
