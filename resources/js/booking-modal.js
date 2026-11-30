export function initBookingModal() {
    const modal = document.querySelector('[data-booking-modal]');
    if (!modal) return;

    const cfg = {
        url: modal.dataset.url,
        bookUrl: modal.dataset.bookUrl,
        slug: modal.dataset.slug,
        capacity: Number(modal.dataset.capacity),
        today: modal.dataset.today,
        minMonth: modal.dataset.minMonth,
        maxMonth: modal.dataset.maxMonth,
        locale: modal.dataset.locale === 'en' ? 'en-US' : 'id-ID',
    };
    const t = JSON.parse(modal.dataset.i18n);

    const el = {
        title: modal.querySelector('[data-cal-title]'),
        weekdays: modal.querySelector('[data-cal-weekdays]'),
        grid: modal.querySelector('[data-cal-grid]'),
        message: modal.querySelector('[data-cal-message]'),
        prev: modal.querySelector('[data-cal-prev]'),
        next: modal.querySelector('[data-cal-next]'),
        guests: modal.querySelector('[data-guests]'),
        checkin: modal.querySelector('[data-out-checkin]'),
        checkout: modal.querySelector('[data-out-checkout]'),
        nights: modal.querySelectorAll('[data-out-nights]'),
        total: modal.querySelectorAll('[data-out-total]'),
        book: modal.querySelectorAll('[data-book]'),
    };

    // ---------- Helper tanggal ----------
    const pad = (n) => String(n).padStart(2, '0');
    const key = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const parse = (s) => {
        const [y, m, d] = s.split('-').map(Number);
        return new Date(y, m - 1, d);
    };
    const addDays = (s, n) => {
        const d = parse(s);
        d.setDate(d.getDate() + n);
        return key(d);
    };
    const addMonths = (ym, n) => {
        const [y, m] = ym.split('-').map(Number);
        const d = new Date(y, m - 1 + n, 1);
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}`;
    };
    const monthOf = (s) => s.slice(0, 7);

    const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    const compact = new Intl.NumberFormat(cfg.locale, { notation: 'compact', maximumFractionDigits: 1 });
    const fullDate = new Intl.DateTimeFormat(cfg.locale, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    const shortDate = new Intl.DateTimeFormat(cfg.locale, { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
    const monthTitle = new Intl.DateTimeFormat(cfg.locale, { month: 'long', year: 'numeric' });
    const weekday = new Intl.DateTimeFormat(cfg.locale, { weekday: 'short' });

    // ---------- Data dan state ----------
    const cache = new Map(); // 'YYYY-MM' => { 'YYYY-MM-DD': { available, price } }
    const meta = { total: 0 };
    const state = { month: cfg.minMonth, checkIn: null, checkOut: null };
    let navToken = 0;

    async function loadMonth(ym) {
        if (cache.has(ym)) return cache.get(ym);

        const res = await fetch(`${cfg.url}?month=${ym}`, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const json = await res.json();
        meta.total = json.total_rooms;
        cache.set(ym, json.days);

        return json.days;
    }

    const dayInfo = (s) => cache.get(monthOf(s))?.[s];
    const nightFree = (s) => {
        const info = dayInfo(s);
        return Boolean(info) && s >= cfg.today && info.available > 0;
    };

    // Check-out terjauh yang valid: malam pertama yang penuh, atau batas data yang sudah dimuat.
    // Hari check-out sendiri tidak perlu kosong, karena tamu sudah pulang.
    function lastCheckout() {
        let d = state.checkIn;
        for (let i = 0; i < 400 && nightFree(d); i++) d = addDays(d, 1);
        return d;
    }

    // ---------- Render ----------
    function renderWeekdays() {
        el.weekdays.replaceChildren();
        for (let i = 0; i < 7; i++) {
            const span = document.createElement('span');
            span.textContent = weekday.format(new Date(2024, 0, 1 + i)); // 1 Jan 2024 = Senin
            el.weekdays.append(span);
        }
    }

    function renderCalendar() {
        const [y, m] = state.month.split('-').map(Number);

        el.title.textContent = monthTitle.format(new Date(y, m - 1, 1));
        el.prev.disabled = state.month <= cfg.minMonth;
        el.next.disabled = state.month >= cfg.maxMonth;
        el.grid.replaceChildren();

        const offset = (new Date(y, m - 1, 1).getDay() + 6) % 7; // minggu dimulai Senin
        for (let i = 0; i < offset; i++) el.grid.append(document.createElement('div'));

        const last = state.checkIn && !state.checkOut ? lastCheckout() : null;
        const daysInMonth = new Date(y, m, 0).getDate();

        for (let day = 1; day <= daysInMonth; day++) {
            const s = `${state.month}-${pad(day)}`;
            const info = dayInfo(s);
            const free = nightFree(s);
            const isStart = s === state.checkIn;
            const isEnd = s === state.checkOut;
            const inRange = Boolean(state.checkIn && state.checkOut) && s > state.checkIn && s < state.checkOut;
            const isCheckout = last !== null && s > state.checkIn && s <= last;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cal-day';
            btn.dataset.date = s;
            btn.disabled = !(isStart || isEnd || inRange || isCheckout || free);

            const num = document.createElement('span');
            num.textContent = String(day);
            btn.append(num);

            if (isStart || isEnd) btn.classList.add('is-selected');
            else if (inRange) btn.classList.add('is-range');
            else if (isCheckout) btn.classList.add('is-checkout');
            else if (free) btn.classList.add('is-free');

            if (free) {
                const price = document.createElement('span');
                price.className = 'cal-price';
                price.textContent = compact.format(info.price);
                btn.append(price);

                // Titik merah: sisa 1 kamar (hanya untuk tipe yang punya 2 kamar atau lebih)
                if (info.available === 1 && meta.total >= 2) {
                    const dot = document.createElement('span');
                    dot.className = 'cal-dot';
                    btn.append(dot);
                }
            }

            let status = free ? `${t.available}, ${rp(info.price)}` : t.unavailableShort;
            if (isStart) status = 'Check-in';
            else if (isEnd || (isCheckout && !free)) status = 'Check-out';
            btn.setAttribute('aria-label', `${fullDate.format(parse(s))}. ${status}`);
            if (isStart || isEnd) btn.setAttribute('aria-pressed', 'true');

            el.grid.append(btn);
        }
    }

    function renderSummary() {
        const ready = Boolean(state.checkIn && state.checkOut);

        el.checkin.textContent = state.checkIn ? shortDate.format(parse(state.checkIn)) : t.pickDate;
        el.checkout.textContent = state.checkOut ? shortDate.format(parse(state.checkOut)) : t.pickDate;

        let nights = 0;
        let total = 0;
        if (ready) {
            for (let d = state.checkIn; d < state.checkOut; d = addDays(d, 1)) {
                nights++;
                total += dayInfo(d)?.price ?? 0;
            }
        }

        el.nights.forEach((n) => (n.textContent = ready ? t.nightsFormat.replace(':n', nights) : '–'));
        el.total.forEach((n) => (n.textContent = ready ? rp(total) : '–'));
        el.book.forEach((b) => (b.disabled = !ready));
    }

    const renderAll = () => {
        renderCalendar();
        renderSummary();
    };

    const setMessage = (text) => {
        el.message.textContent = text;
    };

    function showError() {
        el.message.textContent = `${t.error} `;
        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'font-medium text-brand-700 underline';
        retry.textContent = t.retry;
        retry.addEventListener('click', show);
        el.message.append(retry);
    }

    // ---------- Muat bulan dan tampilkan ----------
    async function show() {
        const token = ++navToken;

        el.grid.setAttribute('aria-busy', 'true');
        el.grid.classList.add('pointer-events-none', 'opacity-60');
        setMessage(t.loading);

        let failed = false;
        try {
            await loadMonth(state.month);
        } catch (e) {
            failed = true;
        }

        if (token !== navToken) return; // pengguna sudah pindah bulan lagi

        el.grid.setAttribute('aria-busy', 'false');
        el.grid.classList.remove('pointer-events-none', 'opacity-60');
        renderAll();

        if (failed) {
            showError();
            return;
        }

        setMessage(state.checkIn && !state.checkOut ? t.pickCheckout : t.pickCheckin);

        const upcoming = addMonths(state.month, 1);
        if (upcoming <= cfg.maxMonth) loadMonth(upcoming).catch(() => {});
    }

    function go(delta) {
        const target = addMonths(state.month, delta);
        if (target < cfg.minMonth || target > cfg.maxMonth) return;
        state.month = target;
        show();
    }

    // ---------- Memilih tanggal ----------
    function pick(s) {
        const { checkIn, checkOut } = state;

        if (!checkIn || checkOut) {
            // mulai pilihan baru
            if (nightFree(s)) {
                state.checkIn = s;
                state.checkOut = null;
                setMessage(t.pickCheckout);
            } else {
                setMessage(t.unavailable);
            }
        } else if (s === checkIn) {
            state.checkIn = null; // klik lagi untuk membatalkan
            setMessage(t.pickCheckin);
        } else if (s > checkIn && s <= lastCheckout()) {
            state.checkOut = s;
            setMessage('');
        } else if (nightFree(s)) {
            state.checkIn = s; // pilih ulang tanggal check-in
            setMessage(t.pickCheckout);
        } else {
            setMessage(t.unavailable);
        }

        renderAll();
    }

    el.grid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-date]');
        if (btn && !btn.disabled) pick(btn.dataset.date);
    });
    el.prev.addEventListener('click', () => go(-1));
    el.next.addEventListener('click', () => go(1));

    el.book.forEach((btn) => btn.addEventListener('click', () => {
        if (!state.checkIn || !state.checkOut) return;

        const params = new URLSearchParams({
            tipe: cfg.slug,
            check_in: state.checkIn,
            check_out: state.checkOut,
            guests: el.guests.value,
        });

        window.location.href = `${cfg.bookUrl}?${params}`;
    }));

    // ---------- Buka dan tutup ----------
    function open() {
        cache.clear(); // data selalu segar setiap kali pop-up dibuka
        state.month = cfg.minMonth;
        state.checkIn = null;
        state.checkOut = null;
        el.guests.value = String(Math.min(2, cfg.capacity));

        document.body.classList.add('overflow-hidden');
        modal.showModal();
        show();
    }

    modal.addEventListener('close', () => document.body.classList.remove('overflow-hidden'));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.close(); // klik latar gelap
    });
    modal.querySelectorAll('[data-modal-close]').forEach((btn) => btn.addEventListener('click', () => modal.close()));

    document.querySelectorAll('[data-booking-open]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
            e.preventDefault();
            open();
        });
    });

    renderWeekdays();
}
