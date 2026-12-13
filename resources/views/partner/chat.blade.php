@extends('layouts.partner')

@section('title', 'Chat | NearBuy')

@section('content')
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Chat dengan Pembeli</h1>
        <p class="mt-2 text-slate-500">Balas pertanyaan pembeli secara langsung.</p>
    </div>

    <div class="mt-6">
        @include('chat._panel', ['heightClass' => 'h-[calc(100dvh-13rem)] min-h-[28rem]'])
    </div>
@endsection
