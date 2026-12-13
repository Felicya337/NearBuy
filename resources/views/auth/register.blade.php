@extends('layouts.auth')

@section('title', 'Daftar | NearBuy')

@section('content')
    <h1 class="text-2xl font-extrabold sm:text-3xl">Buat akun NearBuy</h1>
    <div class="mt-6">
        @include('auth._register-form')
    </div>
    <p class="mt-4 text-sm">Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 underline hover:text-brand-800">Masuk</a>
    </p>
@endsection
