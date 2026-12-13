@extends('layouts.auth')

@section('title', 'Masuk | NearBuy')

@section('content')
    <h1 class="text-2xl font-extrabold sm:text-3xl">Masuk ke NearBuy</h1>
    <div class="mt-6">
        @include('auth._login-form')
    </div>
    <p class="mt-4 text-sm">Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 underline hover:text-brand-800">Daftar</a>
    </p>
@endsection
