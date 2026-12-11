export function initBookingPages() {
    initSummary();
    initCopy();
    initCountdown();
    initProofUpload();
    initSubmitLock();
}

// Ringkasan pesanan: terbuka di desktop, terlipat di HP
function initSummary() {
    const items = document.querySelectorAll('[data-summary]');
    if (!items.length) return;

    const mq = window.matchMedia('(min-width: 1024px)');
    const sync = () => items.forEach((d) => { d.open = mq.matches; });

    sync();
    mq.addEventListener('change', sync);
}

// Tombol salin (nominal, nomor rekening, kode booking)
function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        const label = btn.querySelector('[data-copy-label]');
        const original = label ? label.textContent : '';

        btn.addEventListener('click', async () => {
            const text = btn.dataset.copy;

            try {
                await navigator.clipboard.writeText(text);
            } catch (e) {
                // Cadangan untuk browser tanpa izin clipboard
                const area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.append(area);
                area.select();
                try { document.execCommand('copy'); } catch (err) { /* abaikan */ }
                area.remove();
            }

            if (label) {
                label.textContent = btn.dataset.copied;
                setTimeout(() => { label.textContent = original; }, 1800);
            }
        });
    });
}

// Hitung mundur batas pembayaran (memakai jam server, bukan jam perangkat tamu)
function initCountdown() {
    document.querySelectorAll('[data-countdown]').forEach((box) => {
        const expires = Date.parse(box.dataset.expires);
        const offset = Date.parse(box.dataset.now) - Date.now();
        const text = box.querySelector('[data-countdown-text]');
        const pad = (n) => String(n).padStart(2, '0');
        let timer = null;

        const tick = () => {
            const left = Math.max(0, expires - (Date.now() + offset));
            const s = Math.floor(left / 1000);
            const urgent = left < 3600000; // kurang dari 1 jam

            text.textContent = `${pad(Math.floor(s / 3600))}:${pad(Math.floor((s % 3600) / 60))}:${pad(s % 60)}`;
            text.classList.toggle('text-red-600', urgent);
            text.classList.toggle('text-gray-900', !urgent);

            if (left === 0) {
                clearInterval(timer);
                setTimeout(() => window.location.reload(), 1500);
            }
        };

        timer = setInterval(tick, 1000);
        tick();
    });
}

// Unggah bukti: seret-lepas, pratinjau, dan pemeriksaan ukuran dan jenis file
function initProofUpload() {
    document.querySelectorAll('[data-dropzone]').forEach((zone) => {
        const form = zone.closest('form');
        const input = zone.querySelector('[data-proof-input]');
        const preview = form.querySelector('[data-proof-preview]');
        const image = form.querySelector('[data-proof-image]');
        const fileIcon = form.querySelector('[data-proof-icon]');
        const nameEl = form.querySelector('[data-proof-name]');
        const sizeEl = form.querySelector('[data-proof-size]');
        const clearBtn = form.querySelector('[data-proof-clear]');
        const errorEl = form.querySelector('[data-proof-error]');
        const maxBytes = 3 * 1024 * 1024;
        const allowed = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
        let objectUrl = null;

        const showError = (message) => {
            errorEl.textContent = message;
            errorEl.classList.toggle('hidden', !message);
        };

        const reset = () => {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
            input.value = '';
            preview.classList.add('hidden');
            preview.classList.remove('flex');
            image.classList.add('hidden');
            fileIcon.classList.remove('hidden');
        };

        const render = () => {
            const file = input.files[0];
            showError('');

            if (!file) return reset();
            if (!allowed.includes(file.type)) { reset(); return showError(zone.dataset.errType); }
            if (file.size > maxBytes) { reset(); return showError(zone.dataset.errSize); }

            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;

            nameEl.textContent = file.name;
            sizeEl.textContent = file.size >= 1048576
                ? `${(file.size / 1048576).toFixed(1)} MB`
                : `${Math.max(1, Math.round(file.size / 1024))} KB`;

            if (file.type.startsWith('image/')) {
                objectUrl = URL.createObjectURL(file);
                image.src = objectUrl;
                image.classList.remove('hidden');
                fileIcon.classList.add('hidden');
            } else {
                image.classList.add('hidden');
                fileIcon.classList.remove('hidden');
            }

            preview.classList.remove('hidden');
            preview.classList.add('flex');
        };

        input.addEventListener('change', render);
        clearBtn.addEventListener('click', () => { reset(); showError(''); });

        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, (e) => {
            e.preventDefault();
            zone.dataset.dragover = 'true';
        }));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, (e) => {
            e.preventDefault();
            zone.dataset.dragover = 'false';
        }));
        zone.addEventListener('drop', (e) => {
            if (e.dataTransfer && e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                render();
            }
        });
    });
}

// Kunci tombol kirim setelah diklik supaya tidak terkirim dua kali
function initSubmitLock() {
    document.querySelectorAll('form[data-lock-submit]').forEach((form) => {
        const buttons = form.querySelectorAll('button[type="submit"], button:not([type])');

        form.addEventListener('submit', () => {
            setTimeout(() => buttons.forEach((b) => {
                b.dataset.originalHtml = b.innerHTML;
                b.disabled = true;
                b.textContent = form.dataset.loadingText || '...';
            }), 0);
        });
    });

    // Tombol Kembali di browser: aktifkan lagi tombol yang sempat terkunci
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;

        document.querySelectorAll('form[data-lock-submit] button[disabled]').forEach((b) => {
            b.disabled = false;
            if (b.dataset.originalHtml) b.innerHTML = b.dataset.originalHtml;
        });
    });
}
