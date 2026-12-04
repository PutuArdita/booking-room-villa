import { initGallery } from './gallery';
import { initBookingModal } from './booking-modal';

document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('site-header');
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    // Header: transparan di atas hero, solid setelah di-scroll
    const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menu mobile
    const closeMenu = () => {
        menu?.classList.add('hidden');
        toggle?.setAttribute('aria-expanded', 'false');
        header?.classList.remove('menu-open');
    };

    if (toggle && menu && header) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', String(open));
            header.classList.toggle('menu-open', open);
        });
        menu.querySelectorAll('a:not([data-dropdown-toggle])').forEach((a) => a.addEventListener('click', closeMenu));
    }

    // Animasi saat scroll
    // const items = document.querySelectorAll('[data-reveal]');
    // if ('IntersectionObserver' in window) {
    //     const observer = new IntersectionObserver((entries) => {
    //         entries.forEach((entry) => {
    //             if (entry.isIntersecting) {
    //                 entry.target.classList.add('is-visible');
    //                 observer.unobserve(entry.target);
    //             }
    //         });
    //     }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    //     items.forEach((el) => observer.observe(el));
    // } else {
    //     items.forEach((el) => el.classList.add('is-visible'));
    // }
        // Animasi saat scroll: berulang setiap elemen masuk ke layar
    const items = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const el = entry.target;
                const once = el.hasAttribute('data-reveal-once');

                if (entry.isIntersecting && entry.intersectionRatio >= 0.15) {
                    el.classList.add('is-visible');
                    if (once) observer.unobserve(el);
                } else if (!once && entry.intersectionRatio === 0) {
                    el.classList.remove('is-visible'); // siap beranimasi lagi saat terlihat berikutnya
                }
            });
        }, { threshold: [0, 0.15], rootMargin: '0px 0px -40px 0px' });

        items.forEach((el) => observer.observe(el));
    } else {
        items.forEach((el) => el.classList.add('is-visible'));
    }

    // Galeri hero: ganti foto tiap 6 detik
    const slides = document.querySelectorAll('[data-hero-slide]');
    if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        let current = 0;
        setInterval(() => {
            slides[current].classList.replace('opacity-100', 'opacity-0');
            current = (current + 1) % slides.length;
            slides[current].classList.replace('opacity-0', 'opacity-100');
        }, 6000);
    }
        // Galeri foto di halaman detail kamar: klik thumbnail untuk mengganti foto utama
    document.querySelectorAll('[data-room-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbs = [...gallery.querySelectorAll('[data-gallery-thumb]')];

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                main.src = thumb.dataset.src;
                thumbs.forEach((t) => {
                    t.classList.toggle('ring-brand-600', t === thumb);
                    t.classList.toggle('ring-transparent', t !== thumb);
                });
            });
        });
    });

        // Form tanggal: check-out otomatis menyesuaikan check-in
    {
        const pad = (n) => String(n).padStart(2, '0');
        const nextDay = (s) => {
            const [y, m, d] = s.split('-').map(Number);
            const n = new Date(y, m - 1, d + 1);
            return `${n.getFullYear()}-${pad(n.getMonth() + 1)}-${pad(n.getDate())}`;
        };

        document.querySelectorAll('form').forEach((form) => {
            const checkIn = form.querySelector('input[name="check_in"]');
            const checkOut = form.querySelector('input[name="check_out"]');
            if (!checkIn || !checkOut) return;

            checkIn.addEventListener('change', () => {
                if (!checkIn.value) return;
                const min = nextDay(checkIn.value);
                checkOut.min = min;
                if (!checkOut.value || checkOut.value < min) checkOut.value = min;
            });
        });
    }
        initGallery();
        initBookingModal();

        // Admin: lencana jumlah pembayaran menunggu verifikasi, diperbarui tiap 30 detik
    const pendingBadge = document.querySelector('[data-pending-badge]');
    if (pendingBadge) {
        const baseTitle = document.title;

        const render = (count) => {
            pendingBadge.textContent = String(count);
            pendingBadge.classList.toggle('hidden', count === 0);
            document.title = count > 0 ? `(${count}) ${baseTitle}` : baseTitle;
        };

        render(Number(pendingBadge.textContent) || 0);

        setInterval(async () => {
            try {
                const res = await fetch(pendingBadge.dataset.url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (res.ok) render((await res.json()).pending);
            } catch (e) {
                // abaikan, coba lagi 30 detik berikutnya
            }
        }, 30000);
    }
});

    // Dropdown "Kamar": hover (mouse) / ketuk (layar sentuh dan menu mobile)
    const canHover = window.matchMedia('(hover: hover)').matches;

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const panel = dropdown.querySelector('[data-dropdown-panel]');
        const tapMode = !canHover || Boolean(dropdown.closest('#mobile-menu'));
        let timer;

        const setOpen = (open) => {
            panel.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };

        if (tapMode) {
            // Ketuk label membuka daftar. Yang membuka halaman adalah entri "Semua kamar".
            toggle.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                e.preventDefault();
                setOpen(panel.classList.contains('hidden'));
            });
        } else {
            // Mouse: hover membuka daftar, klik label tetap membuka halaman semua kamar
            dropdown.addEventListener('mouseenter', () => {
                clearTimeout(timer);
                setOpen(true);
            });
            dropdown.addEventListener('mouseleave', () => {
                timer = setTimeout(() => setOpen(false), 150);
            });
            dropdown.addEventListener('focusin', () => setOpen(true));
            dropdown.addEventListener('focusout', (e) => {
                if (!dropdown.contains(e.relatedTarget)) setOpen(false);
            });
        }

        dropdown.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggle.focus();
                setOpen(false);
            }
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) setOpen(false);
        });
    });
