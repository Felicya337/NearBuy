@extends('layouts.partner')

@section('title', $title . ' | NearBuy')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $title }}</h1>

    <div
        class="mt-8 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-20 text-center">
        <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">🚧</span>
        <p class="mt-4 font-semibold text-slate-800">Halaman ini sedang dikerjakan</p>
        <p class="mt-1 text-sm text-slate-500">Fitur {{ $title }} akan segera tersedia.</p>
    </div>
@endsection
