@extends('layouts.buyer')
@section('title', 'Notifikasi | NearBuy')

@section('content')
    <div class="mx-auto w-full max-w-2xl px-4 py-8">
        <a href="{{ route('buyer.dashboard') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        <h1 class="text-2xl font-extrabold text-slate-900">Notifikasi</h1>

        <div class="mt-6 space-y-3">
            @forelse ($notifications as $n)
                <a href="{{ route('buyer.products.show', $n->data['product_id']) }}"
                    class="block rounded-xl border border-slate-200/70 bg-white p-4 shadow-sm hover:border-blue-200">
                    <p class="font-semibold text-slate-800">{{ $n->data['message'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <p class="text-slate-500">Belum ada notifikasi.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $notifications->links() }}</div>
    </div>
@endsection
