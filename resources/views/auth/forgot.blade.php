@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi | NearBuy')

@section('content')
    <h1 class="text-2xl font-extrabold sm:text-3xl">Lupa kata sandi</h1>
    <p class="mt-2 text-sm text-brand-800/80">Masukkan email akun Anda. Kami akan mengirim kode 6 digit untuk membuat kata
        sandi baru.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus>
        </div>
        <button type="submit" class="btn btn-blue btn-block">Kirim kode</button>
        <p class="text-sm"><a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-800">&larr;
                Kembali ke halaman masuk</a></p>
    </form>
@endsection
