const NOMINATIM = 'https://nominatim.openstreetmap.org';

const params = (extra) =>
    new URLSearchParams({ format: 'jsonv2', addressdetails: '1', 'accept-language': 'id', ...extra });

/* ---------- Form ---------- */
function initForm(form) {
    const roleInput = form.querySelector('input[name="role"]');

    function setRole(role) {
        roleInput.value = role;
        form.querySelectorAll('[data-role-tab]').forEach((tab) => {
            const active = tab.dataset.roleTab === role;
            tab.classList.toggle('tab-active', active);
            tab.setAttribute('aria-selected', active);
        });
        form.querySelectorAll('[data-role]').forEach((block) => {
            const show = block.dataset.role === role;
            block.hidden = !show;
            // field tersembunyi tidak boleh memblokir submit / ikut terkirim
            block.querySelectorAll('input, textarea, select').forEach((el) => (el.disabled = !show));
        });
    }
    form._setRole = setRole;
    setRole(roleInput.value || 'buyer');

    form.addEventListener('click', (e) => {
        const tab = e.target.closest('[data-role-tab]');
        if (tab) setRole(tab.dataset.roleTab);
    });

    // tampilkan / sembunyikan password
    form.querySelector('[data-toggle-password]')?.addEventListener('change', (e) => {
        form.querySelectorAll('[data-password]').forEach((i) => (i.type = e.target.checked ? 'text' : 'password'));
    });

    initAddress(form);
    initSubmit(form);
}

/* ---------- Submit via AJAX ---------- */
function initSubmit(form) {
    const btn = form.querySelector('[data-submit]');
    const label = form.querySelector('[data-submit-label]');
    const spinner = form.querySelector('[data-submit-spinner]');
    const box = form.querySelector('[data-form-errors]');

    const loading = (on) => {
        btn.disabled = on;
        spinner.hidden = !on;
        label.textContent = on ? 'Memproses…' : 'Daftar';
        btn.classList.toggle('opacity-70', on);
    };

    const showErrors = (messages) => {
        box.replaceChildren();
        const ul = document.createElement('ul');
        ul.className = 'list-disc space-y-1 pl-5';
        messages.forEach((m) => {
            const li = document.createElement('li');
            li.textContent = m;
            ul.appendChild(li);
        });
        box.appendChild(ul);
        box.hidden = false;
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        box.hidden = true;
        loading(true);

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (res.status === 422) {
                const data = await res.json();
                showErrors(Object.values(data.errors).flat());
                return loading(false);
            }
            if (res.ok) {
                // sukses: ikuti redirect Laravel, atau ke halaman default
                window.location.href = res.redirected ? res.url : form.dataset.redirect || '/';
                return;
            }
            throw new Error(res.status);
        } catch {
            showErrors(['Terjadi kesalahan. Periksa koneksi lalu coba lagi.']);
            loading(false);
        }
    });
}

/* ---------- Alamat otomatis (OpenStreetMap Nominatim, gratis) ---------- */
function initAddress(form) {
    const search = form.querySelector('#address_search');
    if (!search) return;

    const searchBtn = form.querySelector('[data-address-search]');
    const locBtn = form.querySelector('[data-use-location]');
    const list = form.querySelector('[data-address-results]');
    const status = form.querySelector('[data-address-status]');
    const address = form.querySelector('#store_address');
    const lat = form.querySelector('[name="latitude"]');
    const lng = form.querySelector('[name="longitude"]');

    const say = (msg) => (status.textContent = msg);

    function fill(item) {
        address.value = item.display_name;
        lat.value = Number(item.lat).toFixed(7);
        lng.value = Number(item.lon).toFixed(7);
        list.hidden = true;
        say('Alamat terisi. Periksa lagi dan tambahkan patokan bila perlu.');
    }

    async function doSearch() {
        const text = search.value.trim();
        if (text.length < 3) return say('Ketik minimal 3 huruf.');
        searchBtn.disabled = true;
        say('Mencari alamat…');
        try {
            const res = await fetch(`${NOMINATIM}/search?${params({ q: text, countrycodes: 'id', limit: '5' })}`);
            const items = await res.json();
            list.replaceChildren();
            if (!items.length) {
                list.hidden = true;
                return say('Alamat tidak ditemukan. Coba kata kunci lain atau isi manual.');
            }
            items.forEach((item) => {
                const li = document.createElement('li');
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'block w-full px-3 py-2.5 text-left hover:bg-brand-50';
                b.textContent = item.display_name;
                b.addEventListener('click', () => fill(item));
                li.appendChild(b);
                list.appendChild(li);
            });
            list.hidden = false;
            say('Pilih salah satu hasil di bawah.');
        } catch {
            say('Gagal mencari alamat. Silakan isi manual.');
        } finally {
            searchBtn.disabled = false;
        }
    }

    searchBtn.addEventListener('click', doSearch);
    search.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            doSearch();
        }
    });

    locBtn.addEventListener('click', () => {
        if (!navigator.geolocation) return say('Browser tidak mendukung lokasi. Isi manual ya.');
        say('Mengambil lokasi…');
        navigator.geolocation.getCurrentPosition(
            async ({ coords }) => {
                try {
                    const res = await fetch(
                        `${NOMINATIM}/reverse?${params({ lat: coords.latitude, lon: coords.longitude, zoom: '18' })}`,
                    );
                    const data = await res.json();
                    if (!data.display_name) throw new Error();
                    fill(data);
                } catch {
                    say('Gagal membaca alamat dari lokasi. Silakan isi manual.');
                }
            },
            () => say('Izin lokasi ditolak / tidak tersedia. Gunakan pencarian atau isi manual.'),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    });
}

/* ---------- Modal ---------- */
function initModal() {
    const modal = document.getElementById('register-modal');
    if (!modal) return;
    const form = modal.querySelector('[data-register-form]');
    let lastFocus = null;

    const open = (role = 'buyer') => {
        lastFocus = document.activeElement;
        form._setRole(role);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        setTimeout(() => modal.querySelector('#name')?.focus(), 200);
    };

    const close = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        lastFocus?.focus?.();
    };

    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-open-register]');
        if (opener) {
            e.preventDefault();
            document.getElementById('mobile-menu')?.setAttribute('hidden', '');
            return open(opener.dataset.openRegister || 'buyer');
        }
        if (e.target.closest('[data-modal-close]')) close();
    });

    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('is-open')) return;
        if (e.key === 'Escape') return close();
        if (e.key === 'Tab') {
            const f = [...modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled])')]
                .filter((el) => el.offsetParent !== null);
            if (!f.length) return;
            const first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
}

/* ---------- Menu mobile ---------- */
function initMenu() {
    const btn = document.querySelector('[data-menu-toggle]');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;
    btn.addEventListener('click', () => {
        const open = menu.hidden;
        menu.hidden = !open;
        btn.setAttribute('aria-expanded', open);
    });
    menu.addEventListener('click', (e) => e.target.closest('a') && (menu.hidden = true));
}

document.querySelectorAll('[data-register-form]').forEach(initForm);
initModal();
initMenu();
