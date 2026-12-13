@php
    $isPartner = $role === 'partner';
    $otherLabel = $isPartner ? 'Pembeli' : 'Toko';
    $emptyList = $isPartner
        ? 'Pembeli yang menghubungi toko Anda akan muncul di sini.'
        : 'Buka halaman toko lalu tekan “Chat Toko” untuk memulai percakapan.';
@endphp

<style>
    #chat-app #chat-list,
    #chat-app #chat-thread {
        display: flex;
    }

    /* HP: tampilkan daftar ATAU isi chat */
    @media (max-width: 767px) {
        #chat-app[data-view="list"] #chat-thread {
            display: none;
        }

        #chat-app[data-view="thread"] #chat-list {
            display: none;
        }
    }

    #msg-scroll {
        overscroll-behavior: contain;
    }

    @keyframes chat-pop {
        from {
            opacity: 0;
            transform: translateY(6px) scale(.98);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .chat-pop {
        animation: chat-pop .18s ease-out;
    }
</style>

<div id="chat-app" data-view="list" data-me="{{ auth()->id() }}" data-active="{{ $activeId }}"
    data-csrf="{{ csrf_token() }}" data-url-list="{{ route('chat.list') }}"
    data-url-messages="{{ route('chat.messages', ['conversation' => '__ID__']) }}"
    data-url-send="{{ route('chat.send', ['conversation' => '__ID__']) }}"
    class="flex {{ $heightClass }} overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">

    {{-- DAFTAR PERCAKAPAN --}}
    <section id="chat-list"
        class="min-h-0 w-full flex-col md:w-80 md:shrink-0 md:border-r md:border-slate-200/70 lg:w-96">
        <div class="border-b border-slate-100 p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Percakapan</h2>
                <span id="total-unread"
                    class="hidden rounded-full bg-blue-600 px-2 py-0.5 text-xs font-semibold text-white"></span>
            </div>

            <label class="relative mt-3 block">
                <svg viewBox="0 0 24 24"
                    class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input id="conv-search" type="search" placeholder="Cari percakapan…" autocomplete="off"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-base outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 sm:text-sm">
            </label>
        </div>

        <ul id="conv-list" class="min-h-0 flex-1 divide-y divide-slate-100 overflow-y-auto"></ul>
    </section>

    {{-- ISI CHAT --}}
    <section id="chat-thread" class="min-h-0 min-w-0 flex-1 flex-col bg-white">

        {{-- Belum ada yang dipilih --}}
        <div id="thread-empty" class="flex flex-1 items-center justify-center px-6 text-center">
            <div>
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </span>
                <p class="mt-4 font-semibold text-slate-800">Pilih percakapan</p>
                <p class="mt-1 text-sm text-slate-500">Pesan akan tampil di sini.</p>
            </div>
        </div>

        {{-- Percakapan aktif --}}
        <div id="thread-body" class="hidden min-h-0 flex-1 flex-col">
            <header class="flex items-center gap-3 border-b border-slate-100 px-4 py-3 sm:px-5">
                <button id="btn-back" type="button" aria-label="Kembali ke daftar percakapan"
                    class="grid size-9 shrink-0 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 md:hidden">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5" />
                        <path d="m12 19-7-7 7-7" />
                    </svg>
                </button>
                <span id="th-avatar"
                    class="grid size-10 shrink-0 place-items-center rounded-full bg-blue-50 text-sm font-bold text-blue-700"></span>
                <div class="min-w-0">
                    <p id="th-name" class="truncate text-sm font-semibold text-slate-900"></p>
                    <p class="text-xs text-slate-500">{{ $otherLabel }}</p>
                </div>
            </header>

            <div class="relative min-h-0 flex-1 bg-slate-50/70">
                <div id="msg-scroll" class="h-full overflow-y-auto px-4 py-5 sm:px-6">
                    <div id="msg-list" class="flex flex-col gap-1.5"></div>
                </div>

                <button id="btn-new" type="button"
                    class="chat-pop absolute bottom-3 left-1/2 hidden -translate-x-1/2 rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-blue-600/30 transition hover:bg-blue-700">
                    Pesan baru ↓
                </button>
            </div>

            <form id="composer" class="flex items-end gap-2 border-t border-slate-100 bg-white p-3 sm:p-4">
                <textarea id="msg-input" rows="1" maxlength="2000" placeholder="Ketik pesan…"
                    class="max-h-32 min-h-[2.75rem] flex-1 resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-base outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 sm:text-sm"></textarea>
                <button id="btn-send" type="submit" disabled aria-label="Kirim"
                    class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4 20-7Z" />
                    </svg>
                </button>
            </form>
        </div>
    </section>
</div>

<script>
    (function() {
        const app = document.getElementById('chat-app');
        if (!app) return;

        const CSRF = app.dataset.csrf;
        const URL_LIST = app.dataset.urlList;
        const URL_MSG = app.dataset.urlMessages;
        const URL_SEND = app.dataset.urlSend;
        const EMPTY_TEXT = @json($emptyList);
        const BASE_TITLE = document.title;

        const $ = (id) => document.getElementById(id);
        const listEl = $('conv-list'),
            searchEl = $('conv-search'),
            totalEl = $('total-unread');
        const emptyEl = $('thread-empty'),
            bodyEl = $('thread-body');
        const nameEl = $('th-name'),
            avatarEl = $('th-avatar');
        const scrollEl = $('msg-scroll'),
            msgList = $('msg-list'),
            newBtn = $('btn-new');
        const form = $('composer'),
            input = $('msg-input'),
            sendBtn = $('btn-send');

        const state = {
            convs: @json($conversations),
            activeId: null,
            lastId: 0,
            fetching: 0,
            reqSeq: 0,
            lastDay: null,
            tempSeq: 0
        };

        const isDesktop = () => window.matchMedia('(min-width: 768px)').matches;
        const hasKeyboard = () => window.matchMedia('(pointer: fine)').matches;
        const url = (tpl, id) => tpl.replace('__ID__', id);

        const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));

        /* ---------- Ikon status ---------- */
        const SVG =
            'viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
        const CHECK1 = '<svg ' + SVG + '><path d="m5 12 5 5 9-10"/></svg>';
        const CHECK2 = '<svg ' + SVG + '><path d="M2 12.5 6.5 17 15 7"/><path d="m11.5 14 2.5 3L22 7"/></svg>';
        const CLOCK = '<svg ' + SVG + '><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';

        /* ---------- Format waktu ---------- */
        const fmtTime = (d) => d.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).replace(':', '.');

        const dayLabel = (d) => {
            const t = new Date();
            const y = new Date();
            y.setDate(t.getDate() - 1);
            if (d.toDateString() === t.toDateString()) return 'Hari ini';
            if (d.toDateString() === y.toDateString()) return 'Kemarin';
            return d.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        };

        /* ---------- Daftar percakapan ---------- */
        function itemHtml(c) {
            const active = c.id === state.activeId;
            return '<li><button type="button" data-id="' + c.id +
                '" class="flex w-full items-center gap-3 px-4 py-3.5 text-left transition ' +
                (active ? 'bg-blue-50' : 'hover:bg-slate-50') + '">' +
                '<span class="grid size-11 shrink-0 place-items-center rounded-full bg-blue-50 text-sm font-bold text-blue-700 ' +
                (active ? 'ring-2 ring-blue-200' : '') + '">' + esc(c.initial) + '</span>' +
                '<span class="min-w-0 flex-1">' +
                '<span class="flex items-baseline justify-between gap-2">' +
                '<span class="truncate text-sm ' + (c.unread ? 'font-bold text-slate-900' :
                    'font-semibold text-slate-800') + '">' + esc(c.name) + '</span>' +
                '<span class="shrink-0 text-[11px] ' + (c.unread ? 'font-semibold text-blue-600' :
                'text-slate-400') + '">' + esc(c.time) + '</span>' +
                '</span>' +
                '<span class="mt-0.5 flex items-center justify-between gap-2">' +
                '<span class="truncate text-xs ' + (c.unread ? 'font-medium text-slate-700' : 'text-slate-500') +
                '">' + esc(c.preview) + '</span>' +
                (c.unread ?
                    '<span class="grid min-w-5 shrink-0 place-items-center rounded-full bg-blue-600 px-1.5 py-0.5 text-[11px] font-bold leading-none text-white">' +
                    c.unread + '</span>' : '') +
                '</span>' +
                '</span></button></li>';
        }

        function renderList() {
            const q = searchEl.value.trim().toLowerCase();
            const items = state.convs.filter((c) => c.name.toLowerCase().includes(q));

            listEl.innerHTML = items.length ?
                items.map(itemHtml).join('') :
                '<li class="px-6 py-12 text-center text-sm text-slate-500">' +
                esc(q ? 'Tidak ada hasil untuk pencarian ini.' : EMPTY_TEXT) + '</li>';

            const total = state.convs.reduce((n, c) => n + c.unread, 0);
            totalEl.textContent = total;
            totalEl.classList.toggle('hidden', total === 0);

            // Badge di sidebar mitra (kalau ada)
            document.querySelectorAll('[data-chat-badge]').forEach((el) => {
                el.textContent = total;
                el.classList.toggle('hidden', total === 0);
            });

            document.title = (total ? '(' + total + ') ' : '') + BASE_TITLE;
        }

        async function fetchList() {
            try {
                const res = await fetch(URL_LIST, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) return;
                const data = await res.json();
                state.convs = data.conversations;

                if (state.activeId) {
                    const c = state.convs.find((x) => x.id === state.activeId);
                    if (c) c.unread = 0;
                }
                renderList();
            } catch (e) {}
        }

        /* ---------- Gelembung pesan ---------- */
        function setStatus(el, s) {
            const st = el.querySelector('[data-status]');
            if (!st) return;
            el.classList.toggle('opacity-70', s === 'sending');

            if (s === 'sending') {
                st.innerHTML = CLOCK;
            } else if (s === 'failed') {
                st.innerHTML =
                    '<button type="button" data-retry class="rounded bg-red-500 px-1.5 py-0.5 font-semibold text-white">Gagal · Kirim ulang</button>';
            } else {
                st.innerHTML = el.dataset.read === '1' ? CHECK2 : CHECK1;
            }
        }

        function bubble(m) {
            const d = new Date(m.at);
            const key = d.toDateString();

            if (state.lastDay !== key) {
                state.lastDay = key;
                const sep = document.createElement('div');
                sep.className = 'my-3 flex justify-center';
                sep.innerHTML =
                    '<span class="rounded-full bg-white px-3 py-1 text-[11px] font-medium text-slate-500 ring-1 ring-slate-200">' +
                    esc(dayLabel(d)) + '</span>';
                msgList.appendChild(sep);
            }

            const wrap = document.createElement('div');
            wrap.id = 'm-' + m.id;
            wrap.dataset.id = m.id;
            wrap.dataset.mine = m.mine ? '1' : '0';
            wrap.dataset.read = m.read ? '1' : '0';
            wrap.className = 'chat-pop flex ' + (m.mine ? 'justify-end' : 'justify-start');

            const box = document.createElement('div');
            box.className = 'max-w-[82%] rounded-2xl px-3.5 py-2 text-sm shadow-sm sm:max-w-[70%] ' +
                (m.mine ? 'rounded-br-md bg-blue-600 text-white' :
                    'rounded-bl-md bg-white text-slate-800 ring-1 ring-slate-200');

            const text = document.createElement('p');
            text.className = 'whitespace-pre-wrap [overflow-wrap:anywhere]';
            text.textContent = m.body;

            const meta = document.createElement('div');
            meta.className = 'mt-0.5 flex items-center justify-end gap-1 text-[10px] ' + (m.mine ? 'text-blue-100' :
                'text-slate-400');
            meta.innerHTML = '<span>' + fmtTime(d) + '</span>' + (m.mine ?
                '<span data-status class="inline-flex"></span>' : '');

            box.append(text, meta);
            wrap.appendChild(box);
            msgList.appendChild(wrap);

            if (m.mine) setStatus(wrap, 'sent');
            return wrap;
        }

        function updateReceipts(upTo) {
            if (!upTo) return;
            msgList.querySelectorAll('[data-mine="1"][data-read="0"]').forEach((el) => {
                const id = Number(el.dataset.id);
                if (id && id <= upTo) {
                    el.dataset.read = '1';
                    setStatus(el, 'sent');
                }
            });
        }

        /* ---------- Scroll ---------- */
        const nearBottom = () => scrollEl.scrollHeight - scrollEl.scrollTop - scrollEl.clientHeight < 120;

        function hideNew() {
            newBtn.classList.add('hidden');
            newBtn.classList.remove('inline-flex');
        }

        function showNew() {
            newBtn.classList.remove('hidden');
            newBtn.classList.add('inline-flex');
        }

        function scrollBottom(smooth) {
            scrollEl.scrollTo({
                top: scrollEl.scrollHeight,
                behavior: smooth ? 'smooth' : 'auto'
            });
            hideNew();
        }

        scrollEl.addEventListener('scroll', () => {
            if (nearBottom()) hideNew();
        });
        newBtn.addEventListener('click', () => scrollBottom(true));

        /* ---------- Ambil pesan ---------- */
        async function fetchMessages(initial) {
            if (!state.activeId) return;
            if (state.fetching && !initial) return;

            const id = state.activeId;
            const token = ++state.reqSeq;
            state.fetching = token;

            try {
                const res = await fetch(url(URL_MSG, id) + '?after=' + state.lastId, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (id !== state.activeId) return;

                const wasNearBottom = nearBottom();
                let added = 0,
                    incoming = false;

                for (const m of data.messages) {
                    state.lastId = Math.max(state.lastId, m.id);
                    if ($('m-' + m.id)) continue;
                    bubble(m);
                    added++;
                    if (!m.mine) incoming = true;
                }

                updateReceipts(data.read_up_to);

                if (added) {
                    if (initial) scrollBottom(false);
                    else if (wasNearBottom) scrollBottom(true);
                    else if (incoming) showNew();
                }
            } catch (e) {
                /* koneksi putus: coba lagi di putaran berikutnya */
            } finally {
                if (state.fetching === token) state.fetching = 0;
            }
        }

        /* ---------- Kirim pesan ---------- */
        async function send(body, retryEl) {
            const temp = retryEl || bubble({
                id: 't' + (++state.tempSeq),
                mine: true,
                body: body,
                at: new Date().toISOString(),
                read: false
            });
            temp.dataset.body = body;
            setStatus(temp, 'sending');
            if (!retryEl) scrollBottom(true);

            try {
                const res = await fetch(url(URL_SEND, state.activeId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        body: body
                    })
                });
                if (!res.ok) throw new Error(res.status);

                const data = await res.json();
                const existing = $('m-' + data.message.id);

                if (existing && existing !== temp) {
                    temp.remove(); // polling sudah lebih dulu menampilkan pesan aslinya
                } else {
                    temp.id = 'm-' + data.message.id;
                    temp.dataset.id = data.message.id;
                    setStatus(temp, 'sent');
                }

                fetchMessages();
                fetchList();
            } catch (e) {
                setStatus(temp, 'failed');
            }
        }

        msgList.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-retry]');
            if (!btn) return;
            const el = btn.closest('[id^="m-"]');
            if (el) send(el.dataset.body, el);
        });

        /* ---------- Buka percakapan ---------- */
        async function openConversation(id) {
            const conv = state.convs.find((c) => c.id === id);
            if (!conv) return;

            if (id === state.activeId) {
                app.dataset.view = 'thread';
                return;
            }

            state.activeId = id;
            state.lastId = 0;
            state.lastDay = null;
            msgList.innerHTML = '';
            hideNew();
            conv.unread = 0;

            nameEl.textContent = conv.name;
            avatarEl.textContent = conv.initial;
            emptyEl.classList.add('hidden');
            bodyEl.classList.remove('hidden');
            bodyEl.classList.add('flex');
            app.dataset.view = 'thread';

            history.replaceState(null, '', location.pathname + '?c=' + id);
            renderList();

            await fetchMessages(true);
            if (isDesktop()) input.focus();
        }

        $('btn-back').addEventListener('click', () => {
            state.activeId = null;
            app.dataset.view = 'list';
            history.replaceState(null, '', location.pathname);
            renderList();
            fetchList();
        });

        listEl.addEventListener('click', (e) => {
            const b = e.target.closest('[data-id]');
            if (b) openConversation(Number(b.dataset.id));
        });

        searchEl.addEventListener('input', renderList);

        /* ---------- Kotak pesan ---------- */
        function autosize() {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 128) + 'px';
        }

        input.addEventListener('input', () => {
            autosize();
            sendBtn.disabled = !input.value.trim();
        });

        input.addEventListener('keydown', (e) => {
            // Desktop: Enter kirim, Shift+Enter baris baru. HP: Enter = baris baru.
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing && hasKeyboard()) {
                e.preventDefault();
                form.requestSubmit();
            }
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const body = input.value.trim();
            if (!body || !state.activeId) return;

            input.value = '';
            autosize();
            sendBtn.disabled = true;
            send(body);
            input.focus();
        });

        /* ---------- Polling ---------- */
        let tick = 0;
        setInterval(() => {
            if (document.hidden) return;
            fetchMessages();
            if (++tick % 3 === 0) fetchList();
        }, 3000);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                fetchMessages();
                fetchList();
            }
        });

        // Kalau layar dilebarkan ke desktop saat belum ada yang dibuka
        window.matchMedia('(min-width: 768px)').addEventListener('change', (e) => {
            if (e.matches && !state.activeId && state.convs.length) {
                openConversation(state.convs[0].id);
            }
        });

        /* ---------- Mulai ---------- */
        renderList();

        const wanted = Number(app.dataset.active) || 0;
        if (wanted && state.convs.some((c) => c.id === wanted)) {
            openConversation(wanted);
        } else if (isDesktop() && state.convs.length) {
            openConversation(state.convs[0].id);
        }
    })();
</script>
