@extends('layouts.partner')

@section('title', 'Profil Toko | NearBuy')

@php
    $input =
        'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-base text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 sm:text-sm';
    $initial = strtoupper(mb_substr($user->store_name ?: $user->name, 0, 1));
@endphp

@section('content')
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Profil Toko</h1>
        <p class="mt-2 text-slate-500">Perbarui foto, nama, dan alamat toko Anda.</p>
    </div>

    <form method="POST" action="{{ route('partner.profile.update') }}" enctype="multipart/form-data"
        class="mt-8 max-w-3xl space-y-6 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        {{-- Foto profil --}}
        <div class="flex items-center gap-5">
            <span id="avatar-preview"
                class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-full bg-blue-500 text-3xl font-bold text-white">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="" class="size-full object-cover">
                @else
                    {{ $initial }}
                @endif
            </span>
            <div>
                <label for="avatar"
                    class="inline-flex cursor-pointer rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Ganti
                    foto</label>
                <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp"
                    class="sr-only">
                <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @if ($user->avatar)
                    <label class="mt-1 flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="remove_avatar" value="1"
                            class="rounded border-slate-300 text-red-600"> Hapus foto saat ini
                    </label>
                @endif
                @error('avatar')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="text-sm font-semibold text-slate-700">Nama Pemilik</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $user->name) }}"
                    class="{{ $input }}" required>
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="store_name" class="text-sm font-semibold text-slate-700">Nama Toko</label>
                <input id="store_name" name="store_name" type="text" maxlength="100"
                    value="{{ old('store_name', $user->store_name) }}" class="{{ $input }}" required>
                @error('store_name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Alamat --}}
        <div>
            <label for="address_search" class="text-sm font-semibold text-slate-700">Cari Alamat Baru</label>
            <div class="flex gap-2">
                <input id="address_search" type="search" autocomplete="off" class="{{ $input }}"
                    placeholder="Cari nama jalan / tempat, lalu tekan Cari">
                <button type="button" id="address-search-btn"
                    class="mt-1.5 shrink-0 rounded-xl border border-blue-200 px-5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Cari</button>
            </div>
            <ul id="address-results" hidden
                class="mt-2 max-h-48 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200 bg-white text-sm shadow-lg">
            </ul>

            <button type="button" id="use-location" class="mt-2 text-sm font-semibold text-blue-700 hover:text-blue-900">📍
                Gunakan lokasi saya sekarang</button>

            <label for="store_address" class="mt-4 block text-sm font-semibold text-slate-700">Alamat Lengkap Toko</label>
            <textarea id="store_address" name="store_address" rows="3" maxlength="500"
                class="{{ $input }} resize-none" required>{{ old('store_address', $user->store_address) }}</textarea>
            <p id="address-status" class="mt-1 min-h-4 text-xs text-slate-500" aria-live="polite"></p>
            @error('store_address')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude) }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude) }}">
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('partner.dashboard') }}"
                class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</a>
            <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Simpan
                Perubahan</button>
        </div>
    </form>

    <script>
        (function() {
            const $ = (id) => document.getElementById(id);
            const status = (t) => ($('address-status').textContent = t);
            const NOMINATIM = 'https://nominatim.openstreetmap.org';

            // Pratinjau foto
            $('avatar').addEventListener('change', (e) => {
                const f = e.target.files[0];
                if (!f) return;
                if (f.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2 MB.');
                    e.target.value = '';
                    return;
                }
                $('avatar-preview').innerHTML = '<img src="' + URL.createObjectURL(f) +
                    '" class="size-full object-cover" alt="">';
            });

            function pick(address, lat, lon) {
                $('store_address').value = address;
                $('latitude').value = lat;
                $('longitude').value = lon;
                $('address-results').hidden = true;
                status('Lokasi dipilih.');
            }

            async function search() {
                const q = $('address_search').value.trim();
                if (!q) return;
                status('Mencari…');
                try {
                    const res = await fetch(NOMINATIM + '/search?format=json&limit=5&countrycodes=id&q=' +
                        encodeURIComponent(q), {
                            headers: {
                                'Accept-Language': 'id'
                            }
                        });
                    const rows = await res.json();
                    const list = $('address-results');
                    list.innerHTML = '';
                    if (!rows.length) {
                        status('Alamat tidak ditemukan. Anda bisa mengetik manual.');
                        list.hidden = true;
                        return;
                    }
                    rows.forEach((r) => {
                        const li = document.createElement('li');
                        li.className = 'cursor-pointer px-4 py-2.5 hover:bg-blue-50';
                        li.textContent = r.display_name;
                        li.onclick = () => pick(r.display_name, r.lat, r.lon);
                        list.appendChild(li);
                    });
                    list.hidden = false;
                    status('');
                } catch (e) {
                    status('Gagal mencari alamat. Coba lagi.');
                }
            }

            $('address-search-btn').addEventListener('click', search);
            $('address_search').addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    search();
                }
            });

            $('use-location').addEventListener('click', () => {
                if (!navigator.geolocation) return status('Browser tidak mendukung lokasi.');
                status('Mengambil lokasi…');
                navigator.geolocation.getCurrentPosition(async (pos) => {
                    const {
                        latitude: lat,
                        longitude: lon
                    } = pos.coords;
                    try {
                        const res = await fetch(NOMINATIM + '/reverse?format=json&lat=' + lat +
                            '&lon=' + lon, {
                                headers: {
                                    'Accept-Language': 'id'
                                }
                            });
                        const r = await res.json();
                        pick(r.display_name || (lat + ', ' + lon), lat, lon);
                    } catch (e) {
                        pick($('store_address').value, lat, lon);
                    }
                }, () => status('Izin lokasi ditolak.'));
            });
        })();
    </script>
@endsection
