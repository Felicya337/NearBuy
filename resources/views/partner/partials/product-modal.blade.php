{{-- ============ POP-UP TAMBAH / EDIT ============ --}}
@php
    $input =
        'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-base text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 sm:text-sm';
@endphp

<div id="pm-form-modal"
    class="fixed inset-0 z-50 hidden items-end justify-center bg-slate-900/50 p-0 backdrop-blur-[2px] sm:items-center sm:p-4"
    role="dialog" aria-modal="true" aria-labelledby="pm-title">
    <div class="max-h-[92dvh] w-full max-w-xl overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
            <h2 id="pm-title" class="text-lg font-bold text-slate-900">Tambah Produk Baru</h2>
            <button type="button" data-close aria-label="Tutup"
                class="grid size-9 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">✕</button>
        </div>

        <form id="pm-form" method="POST" action="{{ route('partner.products.store') }}" enctype="multipart/form-data"
            class="space-y-5 p-6">
            @csrf
            <input type="hidden" name="_method" id="pm-method" value="PUT" disabled>
            <input type="hidden" name="_mode" id="pm-mode" value="create">
            <input type="hidden" name="_id" id="pm-id" value="">

            {{-- Gambar --}}
            <div>
                <span class="text-sm font-semibold text-slate-700">Gambar Produk</span>
                <div class="mt-1.5 flex items-center gap-4">
                    <span id="pm-preview"
                        class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-2xl border border-dashed border-blue-200 bg-blue-50/60 text-3xl">📦</span>
                    <div class="min-w-0">
                        <label for="pm-image"
                            class="inline-flex cursor-pointer items-center rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                            Pilih gambar
                        </label>
                        <input id="pm-image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                            class="sr-only">
                        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        <label id="pm-remove-wrap" class="mt-1 hidden items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="remove_image" value="1" id="pm-remove"
                                class="rounded border-slate-300 text-red-600">
                            Hapus gambar saat ini
                        </label>
                    </div>
                </div>
                @error('image')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pm-name" class="text-sm font-semibold text-slate-700">Nama Produk</label>
                <input id="pm-name" name="name" type="text" maxlength="100" value="{{ old('name') }}"
                    placeholder="Contoh: Beras 5 kg" class="{{ $input }}" required>
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pm-desc" class="text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="pm-desc" name="description" rows="3" maxlength="1000"
                    placeholder="Ceritakan produk Anda (ukuran, merek, kondisi, dll.)" class="{{ $input }} resize-none">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="pm-price" class="text-sm font-semibold text-slate-700">Harga</label>
                    <div class="relative">
                        <span
                            class="pointer-events-none absolute left-4 top-1/2 mt-0.5 -translate-y-1/2 text-sm text-slate-400">Rp</span>
                        <input id="pm-price" name="price" type="number" min="0" inputmode="numeric"
                            value="{{ old('price') }}" placeholder="72000" class="{{ $input }} pl-11" required>
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pm-stock" class="text-sm font-semibold text-slate-700">Jumlah Stok</label>
                    <input id="pm-stock" name="stock" type="number" min="0" inputmode="numeric"
                        value="{{ old('stock', 0) }}" class="{{ $input }}" required>
                    @error('stock')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-3 rounded-xl bg-blue-50/60 px-4 py-3">
                <input type="checkbox" name="is_available" id="pm-available" value="1" @checked(old('is_available', true))
                    class="size-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm text-slate-700">
                    <span class="font-semibold">Produk tersedia</span>
                    <span class="block text-xs text-slate-500">Jika stok 0, status otomatis menjadi Habis.</span>
                </span>
            </label>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <button type="button" data-close
                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</button>
                <button type="submit" id="pm-submit"
                    class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Tambah
                    Produk</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ POP-UP LIHAT ============ --}}
<div id="pm-view-modal"
    class="fixed inset-0 z-50 hidden items-end justify-center bg-slate-900/50 p-0 backdrop-blur-[2px] sm:items-center sm:p-4"
    role="dialog" aria-modal="true">
    <div class="max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-lg font-bold text-slate-900">Detail Produk</h2>
            <button type="button" data-close aria-label="Tutup"
                class="grid size-9 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">✕</button>
        </div>

        <div class="p-6">
            <div id="v-image"
                class="grid aspect-[4/3] place-items-center overflow-hidden rounded-2xl bg-blue-50/70 text-5xl">📦
            </div>
            <h3 id="v-name" class="mt-4 text-xl font-extrabold text-slate-900"></h3>
            <p id="v-price" class="mt-1 text-2xl font-extrabold text-blue-700"></p>

            <div class="mt-3 flex flex-wrap gap-2">
                <span id="v-stock"
                    class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200"></span>
                <span id="v-status" class="rounded-full px-3 py-1 text-xs font-semibold ring-1"></span>
            </div>

            <p class="mt-5 text-sm font-semibold text-slate-700">Deskripsi</p>
            <p id="v-desc" class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600"></p>

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                <button type="button" data-close
                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tutup</button>
                <button type="button" id="v-edit"
                    class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Edit</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const $ = (id) => document.getElementById(id);
        const formModal = $('pm-form-modal'),
            viewModal = $('pm-view-modal');
        const form = $('pm-form');
        const STORE_URL = @json(route('partner.products.store'));
        const BASE_URL = @json(url('/mitra/produk'));
        const rp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        const show = (m) => {
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };
        const hide = (m) => {
            m.classList.add('hidden');
            m.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        function setPreview(url) {
            const box = $('pm-preview');
            box.innerHTML = '';
            if (url) {
                const img = document.createElement('img');
                img.src = url;
                img.className = 'size-full object-cover';
                box.appendChild(img);
            } else {
                box.textContent = '📦';
            }
        }

        function setMode(mode, id) {
            const edit = mode === 'edit';
            form.action = edit ? BASE_URL + '/' + id : STORE_URL;
            $('pm-method').disabled = !edit;
            $('pm-mode').value = mode;
            $('pm-id').value = edit ? id : '';
            $('pm-title').textContent = edit ? 'Edit Produk' : 'Tambah Produk Baru';
            $('pm-submit').textContent = edit ? 'Simpan Perubahan' : 'Tambah Produk';
        }

        function openCreate() {
            form.reset();
            setMode('create');
            $('pm-stock').value = 0;
            $('pm-available').checked = true;
            $('pm-remove-wrap').classList.add('hidden');
            $('pm-remove-wrap').classList.remove('flex');
            setPreview(null);
            hide(viewModal);
            show(formModal);
            $('pm-name').focus();
        }

        function openEdit(p) {
            form.reset();
            setMode('edit', p.id);
            $('pm-name').value = p.name || '';
            $('pm-desc').value = p.description || '';
            $('pm-price').value = p.price;
            $('pm-stock').value = p.stock;
            $('pm-available').checked = !!p.available;
            setPreview(p.image);
            const hasImg = !!p.image;
            $('pm-remove-wrap').classList.toggle('hidden', !hasImg);
            $('pm-remove-wrap').classList.toggle('flex', hasImg);
            hide(viewModal);
            show(formModal);
        }

        function openView(p) {
            $('v-name').textContent = p.name;
            $('v-price').textContent = rp(p.price);
            $('v-stock').textContent = 'Stok ' + p.stock;
            $('v-desc').textContent = p.description || 'Belum ada deskripsi.';

            const st = $('v-status');
            st.textContent = p.available ? 'Tersedia' : 'Habis';
            st.className = 'rounded-full px-3 py-1 text-xs font-semibold ring-1 ' + (p.available ?
                'bg-emerald-50 text-emerald-700 ring-emerald-100' :
                'bg-slate-100 text-slate-500 ring-slate-200');

            const box = $('v-image');
            box.innerHTML = '';
            if (p.image) {
                const img = document.createElement('img');
                img.src = p.image;
                img.className = 'size-full object-cover';
                box.appendChild(img);
            } else {
                box.textContent = '📦';
            }

            $('v-edit').onclick = () => openEdit(p);
            show(viewModal);
        }

        const rowData = (el) => JSON.parse(el.closest('tr').dataset.product);

        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-open-create]')) return openCreate();
            const v = e.target.closest('[data-view]');
            if (v) return openView(rowData(v));
            const ed = e.target.closest('[data-edit]');
            if (ed) return openEdit(rowData(ed));
            if (e.target.closest('[data-close]') || e.target === formModal || e.target === viewModal) {
                hide(formModal);
                hide(viewModal);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                hide(formModal);
                hide(viewModal);
            }
        });

        // Pratinjau gambar yang dipilih
        $('pm-image').addEventListener('change', (e) => {
            const f = e.target.files[0];
            if (!f) return;
            if (f.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                e.target.value = '';
                return;
            }
            setPreview(URL.createObjectURL(f));
            $('pm-remove').checked = false;
        });

        // Stok 0 = otomatis habis
        $('pm-stock').addEventListener('input', () => {
            if ((parseInt($('pm-stock').value, 10) || 0) === 0) $('pm-available').checked = false;
        });

        // Cegah klik ganda saat mengirim
        form.addEventListener('submit', () => {
            $('pm-submit').disabled = true;
            $('pm-submit').textContent = 'Menyimpan…';
        });

        // Jika validasi gagal, buka lagi pop-up dengan isian sebelumnya
        @if ($errors->any() && old('_mode'))
            setMode(@json(old('_mode')), @json(old('_id')));
            $('pm-available').checked = @json((bool) old('is_available'));
            show(formModal);
        @endif
    })();
</script>
