@extends('layouts.auth')

@section('title', 'Verifikasi Email | NearBuy')

@section('content')
    <h1 class="text-2xl font-extrabold sm:text-3xl">Verifikasi email</h1>
    <p class="mt-2 text-sm text-brand-800/80">
        Masukkan kode 6 digit yang dikirim ke <strong>{{ $email }}</strong>. Kode berlaku 10 menit.
    </p>

    <form method="POST" action="{{ route('verification.verify') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="code" class="label">Kode verifikasi</label>
            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" pattern="\d{6}"
                class="input text-center text-2xl font-bold tracking-[.5em]" required autofocus
                autocomplete="one-time-code">
        </div>
        <button type="submit" class="btn btn-blue btn-block">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('verification.resend') }}" class="mt-4 text-sm">
        @csrf
        Belum menerima kode?
        <button type="submit" class="font-semibold text-brand-600 underline hover:text-brand-800">Kirim ulang kode</button>
    </form>
@endsection
