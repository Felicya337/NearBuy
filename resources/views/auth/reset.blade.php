@extends('layouts.auth')

@section('title', 'Reset Kata Sandi | NearBuy')

@section('content')
    <h1 class="text-2xl font-extrabold sm:text-3xl">Buat kata sandi baru</h1>
    <p class="mt-2 text-sm text-brand-800/80">Masukkan kode yang dikirim ke <strong>{{ $email }}</strong> dan kata
        sandi baru Anda.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="code" class="label">Kode verifikasi</label>
            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" pattern="\d{6}"
                class="input text-center text-2xl font-bold tracking-[.5em]" required autofocus
                autocomplete="one-time-code">
        </div>
        <div>
            <label for="password" class="label">Password baru</label>
            <input id="password" name="password" type="password" class="input" required minlength="8"
                autocomplete="new-password">
        </div>
        <div>
            <label for="password_confirmation" class="label">Konfirmasi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" required
                autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-blue btn-block">Simpan kata sandi</button>
    </form>

    <form method="POST" action="{{ route('password.resend') }}" class="mt-4 text-sm">
        @csrf
        Belum menerima kode?
        <button type="submit" class="font-semibold text-brand-600 underline hover:text-brand-800">Kirim ulang kode</button>
    </form>
@endsection
