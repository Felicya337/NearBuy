<form method="POST" action="{{ route('login') }}" class="space-y-4" data-login-form data-redirect="{{ url('/') }}">
    @csrf

    <div data-form-errors hidden role="alert"
        class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

    <div>
        <label for="identifier" class="label">Email / nomor telepon</label>
        <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" class="input" required
            autocomplete="username">
    </div>

    <div>
        <label for="login_password" class="label">Password</label>
        <input id="login_password" name="password" type="password" data-password class="input" required
            autocomplete="current-password">
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="remember" class="size-4 accent-brand-600"> Ingat saya
        </label>
        <label class="inline-flex items-center gap-2 text-brand-800/80">
            <input type="checkbox" data-toggle-password class="size-4 rounded border-brand-200"> Tampilkan
        </label>
    </div>

    <button type="submit" class="btn btn-blue btn-block" data-submit>
        <span data-submit-label>Masuk</span>
        <span data-submit-spinner hidden class="spinner" aria-hidden="true"></span>
    </button>

    <a href="{{ route('password.request') }}"
        class="block text-center text-sm font-semibold text-brand-600 hover:text-brand-800">Lupa kata sandi?</a>
</form>
