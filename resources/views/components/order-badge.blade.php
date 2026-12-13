@props(['status'])
@php
    $map = [
        'diproses' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'dikemas' => 'bg-violet-50 text-violet-700 ring-violet-100',
        'siap_diambil' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'dibatalkan' => 'bg-slate-100 text-slate-500 ring-slate-200',
    ];
@endphp
<span
    {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ' . ($map[$status] ?? $map['dibatalkan'])]) }}>
    {{ \App\Models\Order::STATUS[$status] ?? $status }}
</span>
