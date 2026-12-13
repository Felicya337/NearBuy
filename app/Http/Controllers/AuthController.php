<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use App\Support\Phone;
use App\Support\ValidationText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, OtpService $otp)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => Phone::normalize((string) $request->input('phone')),
        ]);

        $role = $request->input('role') === 'partner' ? 'partner' : 'buyer';

        $rules = [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['required', 'regex:/^08\d{8,12}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8'],
        ];

        if ($role === 'buyer') {
            $rules['password'][] = 'confirmed';
        } else {
            $rules['store_name']    = ['required', 'string', 'max:100'];
            $rules['store_address'] = ['required', 'string', 'max:255'];
        }

        $data = $request->validate(
            $rules,
            ValidationText::MESSAGES,
            ValidationText::ATTRIBUTES
        );

        $user = new User();

        $user->forceFill([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'],
            'password'      => $data['password'],
            'role'          => $role,
            'store_name'    => $data['store_name'] ?? null,
            'store_address' => $data['store_address'] ?? null,
        ])->save();

        $sent = $otp->send($user->email, 'verify');

        session(['otp_email' => $user->email]);

        return redirect()->route('verification.notice')->with(
            'status',
            $sent
                ? 'Kode verifikasi sudah dikirim ke ' . $user->email . '.'
                : 'Akun dibuat, tetapi kode gagal dikirim. Klik "Kirim ulang kode".'
        );
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password'   => ['required', 'string'],
        ], ValidationText::MESSAGES, ValidationText::ATTRIBUTES);

        $id = trim($data['identifier']);
        $field = filter_var($id, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $id = $field === 'email' ? Str::lower($id) : Phone::normalize($id);

        $user = User::where($field, $id)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('identifier'))
                ->withErrors([
                    'identifier' => 'Email/nomor telepon atau password salah.',
                ]);
        }

        if (! $user->email_verified_at) {
            $otp->send($user->email, 'verify');
            session(['otp_email' => $user->email]);

            return redirect()->route('verification.notice')
                ->with(
                    'status',
                    'Email Anda belum diverifikasi. Masukkan kode yang kami kirim ke ' . $user->email . '.'
                );
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended($this->homeFor($user));
    }

    protected function homeFor(User $user): string
    {
        return match ($user->role) {
            'partner' => route('partner.dashboard'),
            default => route('buyer.dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
