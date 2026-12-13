<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    /** Kirim kode. Return false jika terlalu sering atau pengiriman email gagal. */
    public function send(string $email, string $purpose): bool
    {
        $last = OtpCode::where('email', $email)->where('purpose', $purpose)->first();
        if ($last && $last->created_at->gt(now()->subSeconds(60))) {
            return false;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::where('email', $email)->where('purpose', $purpose)->delete();
        OtpCode::create([
            'email'      => $email,
            'purpose'    => $purpose,
            'code_hash'  => Hash::make($code),
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $subject = $purpose === 'verify' ? 'Kode verifikasi NearBuy' : 'Kode reset kata sandi NearBuy';

        try {
            Mail::raw(
                "Kode Anda: {$code}\n\nBerlaku 10 menit. Jangan bagikan kode ini kepada siapa pun, termasuk pihak yang mengaku dari NearBuy.",
                fn($m) => $m->to($email)->subject($subject)
            );
        } catch (\Throwable $e) {
            report($e);
            return false;
        }

        return true;
    }

    public function check(string $email, string $purpose, string $code): bool
    {
        $otp = OtpCode::where('email', $email)->where('purpose', $purpose)->first();

        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= 5) {
            return false;
        }

        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            return false;
        }

        $otp->delete();
        return true;
    }
}
