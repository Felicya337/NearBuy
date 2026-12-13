@extends('layouts.app')

@section('title', 'Dashboard | NearBuy')

@section('content')
    <div class="mx-auto w-full max-w-[92rem] px-4 py-12 sm:px-6 lg:px-10">
        @if (session('status'))
            <div class="mb-5 rounded-md border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('status') }}</div>
        @endif

        <h1 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-brand-800/80">
            Anda masuk sebagai
            {{ auth()->user()->role === 'partner' ? 'Mitra (' . auth()->user()->store_name . ')' : 'Pembeli' }}.
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="btn btn-blue">Keluar</button>
        </form>
    </div>
@endsection
