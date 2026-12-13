
const NOMINATIM = 'https://nominatim.openstreetmap.org';

const params = (extra) =>
    new URLSearchParams({
        format: 'jsonv2',
        addressdetails: '1',
        'accept-language': 'id',
        ...extra,
    });

/* ---------- Form (daftar & masuk) ---------- */
function initForm(form) {
    const roleInput = form.querySelector('input[name="role"]');

    // Hanya form daftar yang punya role
    if (roleInput) {
        const setRole = (role) => {
            roleInput.value = role;

            form.querySelectorAll('[data-role-tab]').forEach((tab) => {
                const active = tab.dataset.roleTab === role;
                tab.classList.toggle('tab-active', active);
                tab.setAttribute('aria-selected', active);
            });

            form.querySelectorAll('[data-role]').forEach((block) => {
                const show = block.dataset.role === role;
                block.hidden = !show;

                block.querySelectorAll('input, textarea, select').forEach((el) => {
                    el.disabled = !show;
                });
            });
        };

        form._setRole = setRole;
        setRole(roleInput.value || 'buyer');

        form.addEventListener('click', (e) => {
            const tab = e.target.closest('[data-role-tab]');
            if (tab) setRole(tab.dataset.roleTab);
        });

        initAddress(form);
    }

    form.querySelector('[data-toggle-password]')?.addEventListener('change', (e) => {
        form.querySelectorAll('[data-password]').forEach((i) => {
            i.type = e.target.checked ? 'text' : 'password';
        });
    });

    initSubmit(form);
}

/* ---------- Submit via AJAX ---------- */
function initSubmit(form) {
    const btn = form.querySelector('[data-submit]');
    const label = form.querySelector('[data-submit-label]');
    const spinner = form.querySelector('[data-submit-spinner]');
    const box = form.querySelector('[data-form-errors]');
    const original = label.textContent.trim();

    const loading = (on) => {
        btn.disabled = on;
        spinner.hidden = !on;
        label.textContent = on ? 'Memproses…' : original;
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
        box.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest',
        });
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
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (res.status === 422) {
                const data = await res.json();
                showErrors(Object.values(data.errors).flat());
                return loading(false);
            }

            if (res.status === 429) {
                showErrors([
                    'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.',
                ]);
                return loading(false);
            }

            if (res.status === 419) {
                showErrors([
                    'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                ]);
                return loading(false);
            }

            if (res.ok) {
                window.location.href = res.redirected
                    ? res.url
                    : form.dataset.redirect || '/';
                return;
            }

            throw new Error(res.status);
        } catch {
            showErrors([
                'Terjadi kesalahan. Periksa koneksi lalu coba lagi.',
            ]);
            loading(false);
        }
    });
}

/* ---------- Alamat otomatis (OpenStreetMap Nominatim) ---------- */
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

    const say = (msg) => {
        status.textContent = msg;
    };

    function fill(item) {
        address.value = item.display_name;
        lat.value = Number(item.lat).toFixed(7);
        lng.value = Number(item.lon).toFixed(7);

        list.hidden = true;

        say('Alamat terisi. Periksa lagi dan tambahkan patokan bila perlu.');
    }

    async function doSearch() {
        const text = search.value.trim();

        if (text.length < 3) {
            return say('Ketik minimal 3 huruf.');
        }

        searchBtn.disabled = true;
        say('Mencari alamat…');

        try {
            const res = await fetch(
                `${NOMINATIM}/search?${params({
                    q: text,
                    countrycodes: 'id',
                    limit: '5',
                })}`
            );

            if (!res.ok) throw new Error('Gagal mencari alamat');

            const items = await res.json();

            list.replaceChildren();

            if (!items.length) {
                list.hidden = true;
                return say(
                    'Alamat tidak ditemukan. Coba kata kunci lain atau isi manual.'
                );
            }

            items.forEach((item) => {
                const li = document.createElement('li');
                const b = document.createElement('button');

                b.type = 'button';
                b.className =
                    'block w-full px-3 py-2.5 text-left hover:bg-brand-50';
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
        if (!navigator.geolocation) {
            return say('Browser tidak mendukung lokasi. Isi manual ya.');
        }

        say('Mengambil lokasi…');

        navigator.geolocation.getCurrentPosition(
            async ({ coords }) => {
                try {
                    const res = await fetch(
                        `${NOMINATIM}/reverse?${params({
                            lat: coords.latitude,
                            lon: coords.longitude,
                            zoom: '18',
                        })}`
                    );

                    if (!res.ok) throw new Error();

                    const data = await res.json();

                    if (!data.display_name) throw new Error();

                    fill(data);
                } catch {
                    say(
                        'Gagal membaca alamat dari lokasi. Silakan isi manual.'
                    );
                }
            },
            () =>
                say(
                    'Izin lokasi ditolak / tidak tersedia. Gunakan pencarian atau isi manual.'
                ),
            {
                enableHighAccuracy: true,
                timeout: 10000,
            }
        );
    });
}

/* ---------- Modal (daftar & masuk) ---------- */
const authModals = [];
let returnFocus = null;

function createModal(id) {
    const el = document.getElementById(id);
    if (!el) return null;

    const m = {
        el,

        isOpen: () => el.classList.contains('is-open'),

        open() {
            // Tutup modal lain tanpa melepas kunci scroll
            const other = authModals.find(
                (x) => x !== m && x.isOpen()
            );

            if (other) {
                other.close(false);
            } else {
                returnFocus = document.activeElement;
            }

            document.getElementById('mobile-menu')?.setAttribute('hidden', '');

            el.classList.add('is-open');
            el.setAttribute('aria-hidden', 'false');

            document.body.classList.add('modal-open');

            setTimeout(() => {
                el.querySelector(
                    'input:not([type=hidden]):not([type=checkbox]):not(:disabled)'
                )?.focus();
            }, 200);
        },

        close(final = true) {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');

            if (final) {
                document.body.classList.remove('modal-open');
                returnFocus?.focus?.();
            }
        },
    };

    authModals.push(m);

    return m;
}

function initModals() {
    const registerModal = createModal('register-modal');
    const loginModal = createModal('login-modal');

    document.addEventListener('click', (e) => {
        const reg = e.target.closest('[data-open-register]');

        if (reg && registerModal) {
            e.preventDefault();

            registerModal.el
                .querySelector('[data-register-form]')
                ?._setRole(reg.dataset.openRegister || 'buyer');

            return registerModal.open();
        }

        const log = e.target.closest('[data-open-login]');

        if (log && loginModal) {
            e.preventDefault();
            return loginModal.open();
        }

        if (e.target.closest('[data-modal-close]')) {
            authModals.find((m) => m.isOpen())?.close();
        }
    });

    document.addEventListener('keydown', (e) => {
        const current = authModals.find((m) => m.isOpen());

        if (!current) return;

        if (e.key === 'Escape') {
            return current.close();
        }

        if (e.key === 'Tab') {
            const f = [
                ...current.el.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled])'
                ),
            ].filter((el) => el.offsetParent !== null);

            if (!f.length) return;

            const first = f[0];
            const last = f[f.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (
                !e.shiftKey &&
                document.activeElement === last
            ) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    // /#masuk atau /#daftar langsung membuka modalnya
    if (location.hash === '#masuk') {
        loginModal?.open();
    } else if (location.hash === '#daftar') {
        registerModal?.open();
    }
}

/* ---------- Modal informasi (Tentang Kami & Cara Kerja) ---------- */
function initInfo() {
    const el = document.getElementById('info-modal');
    if (!el) return;

    const panels = el.querySelectorAll('[data-info-panel]');
    let lastFocus = null;

    const isOpen = () => el.classList.contains('is-open');

    function open(key) {
        // Tutup modal daftar/masuk jika sedang terbuka
        authModals.find((m) => m.isOpen())?.close();

        // Tampilkan panel yang sesuai
        panels.forEach((p) => {
            p.hidden = p.dataset.infoPanel !== key;
        });

        // Ulangi animasi setiap kali modal dibuka
        el.classList.remove('is-open');
        void el.offsetWidth;

        lastFocus = document.activeElement;

        document.getElementById('mobile-menu')?.setAttribute('hidden', '');

        el.classList.add('is-open');
        el.setAttribute('aria-hidden', 'false');

        document.body.classList.add('info-open');

        setTimeout(() => {
            el.querySelector(
                '[data-info-panel]:not([hidden]) [data-info-focus]'
            )?.focus();
        }, 200);
    }

    function close() {
        el.classList.remove('is-open');
        el.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('info-open');

        lastFocus?.focus?.();
    }

    // Event klik untuk membuka dan menutup modal informasi
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-open-info]');

        if (trigger) {
            e.preventDefault();
            return open(trigger.dataset.openInfo);
        }

        if (e.target.closest('[data-info-close]') && isOpen()) {
            close();
        }
    });

    // Tutup modal informasi ketika tombol Daftar Sekarang diklik
    // Handler initModals akan membuka modal daftar setelahnya
    el.querySelectorAll('[data-open-register]').forEach((a) => {
        a.addEventListener('click', () => {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');

            document.body.classList.remove('info-open');
        });
    });

    // Tutup modal menggunakan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (isOpen() && e.key === 'Escape') {
            close();
        }
    });

    // /#tentang atau /#cara-kerja langsung membuka modalnya
    const key = location.hash.slice(1);

    if (el.querySelector(`[data-info-panel="${key}"]`)) {
        open(key);
    }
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

    menu.addEventListener('click', (e) => {
        if (e.target.closest('a')) {
            menu.hidden = true;
        }
    });
}

/* ---------- Inisialisasi seluruh fitur ---------- */
document.querySelectorAll(
    '[data-register-form], [data-login-form]'
).forEach(initForm);

initModals();
initInfo();
initMenu();
