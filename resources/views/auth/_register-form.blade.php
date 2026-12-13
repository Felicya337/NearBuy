@php $role = old('role', request('role')) === 'partner' ? 'partner' : 'buyer'; @endphp

<form method="POST" action="{{ route('register') }}" class="space-y-4" data-register-form
    data-redirect="{{ url('/') }}">
    @csrf
    <input type="hidden" name="role" value="{{ $role }}">

    <div data-form-errors hidden role="alert"
        class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

    <div class="flex" role="tablist">
        <button type="button" role="tab" class="tab {{ $role === 'buyer' ? 'tab-active' : '' }}"
            data-role-tab="buyer">Sebagai Pembeli</button>
        <button type="button" role="tab" class="tab {{ $role === 'partner' ? 'tab-active' : '' }}"
            data-role-tab="partner">Sebagai Mitra</button>
    </div>

    <div>
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" required
            autocomplete="name">
    </div>

    <div>
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required
            autocomplete="email">
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" data-password class="input" required minlength="8"
                autocomplete="new-password">
        </div>
        <div>
            <label for="password_confirmation" class="label">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" data-password class="input"
                required autocomplete="new-password">
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm text-brand-800/80">
        <input type="checkbox" data-toggle-password class="size-4 rounded border-brand-200"> Tampilkan password
    </label>

    <div>
        <label for="phone" class="label">Nomor telepon</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input"
            placeholder="081234567890" required autocomplete="tel" inputmode="tel">
    </div>

    {{-- Khusus mitra --}}
    <div data-role="partner" class="space-y-4">
        <div>
            <label for="store_name" class="label">Nama toko</label>
            <input id="store_name" name="store_name" type="text" value="{{ old('store_name') }}" class="input"
                required>
        </div>

        <div>
            <label for="address_search" class="label">Alamat toko</label>
            <div class="flex gap-2">
                <input id="address_search" type="search" class="input" autocomplete="off"
                    placeholder="Cari nama jalan / tempat, lalu tekan Cari">
                <button type="button" data-address-search class="btn btn-blue-outline shrink-0 !px-4 !py-2 !text-sm">
                    Cari
                </button>
            </div>

            <ul data-address-results hidden
                class="mt-2 max-h-48 divide-y divide-brand-100 overflow-y-auto rounded-md border border-brand-100 bg-white text-sm shadow-lg">
            </ul>

            <button type="button" data-use-location
                class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 hover:text-brand-800">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z" />
                    <circle cx="12" cy="9" r="2.5" />
                </svg>
                Gunakan lokasi saya sekarang
            </button>

            <textarea id="store_address" name="store_address" rows="3" class="input mt-3" required
                placeholder="Alamat lengkap toko (bisa diedit manual)">{{ old('store_address') }}</textarea>
            <p data-address-status class="mt-1 min-h-4 text-xs text-brand-800/70" aria-live="polite"></p>

            <input type="hidden" name="latitude" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" value="{{ old('longitude') }}">
        </div>
    </div>

    <button type="submit" class="btn btn-blue btn-block" data-submit>
        <span data-submit-label>Daftar</span>
        <span data-submit-spinner hidden class="spinner" aria-hidden="true"></span>
    </button>
</form>
