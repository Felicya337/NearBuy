<div id="register-modal" class="modal fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-4"
    role="dialog" aria-modal="true" aria-labelledby="register-title" aria-hidden="true">

    {{-- Overlay: ini yang bikin halaman di belakang blur --}}
    <div class="absolute inset-0 bg-brand-900/50 backdrop-blur-sm" data-modal-close></div>

    <div
        class="modal-panel relative flex max-h-[92dvh] w-full max-w-xl flex-col rounded-t-2xl bg-white shadow-2xl sm:rounded-md">
        <div class="flex items-center justify-between border-b border-brand-100 px-5 py-4 sm:px-8">
            <h2 id="register-title" class="text-xl font-extrabold sm:text-2xl">Buat akun NearBuy</h2>
            <button type="button" data-modal-close aria-label="Tutup"
                class="grid size-9 place-items-center rounded-full text-brand-800 transition hover:bg-brand-50">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto overscroll-contain px-5 py-5 sm:px-8 sm:py-6">
            @include('auth._register-form')
            <p class="mt-4 text-sm">Sudah punya akun?
                <a href="{{ route('login') }}"
                    class="font-semibold text-brand-600 underline hover:text-brand-800">Masuk</a>
            </p>
        </div>
    </div>
</div>
