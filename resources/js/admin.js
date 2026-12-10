import Alpine from 'alpinejs';

// Kerangka halaman admin: laci menu (mobile) dan jumlah pembayaran menunggu verifikasi
Alpine.data('adminShell', (initialPending = 0, countUrl = '') => ({
    sidebarOpen: false,
    pending: Number(initialPending) || 0,
    baseTitle: document.title,
    collapsed: document.documentElement.classList.contains('sidebar-collapsed'),

    toggleCollapse() {
        this.collapsed = ! this.collapsed;
        document.documentElement.classList.toggle('sidebar-collapsed', this.collapsed);
        try {
            localStorage.setItem('adminSidebarCollapsed', this.collapsed ? '1' : '0');
        } catch (e) {
            // abaikan
        }
    },

    init() {
        this.renderTitle();
        this.$watch('pending', () => this.renderTitle());

        if (countUrl) {
            setInterval(() => this.refreshPending(), 30000);
        }
    },

    renderTitle() {
        document.title = this.pending > 0 ? `(${this.pending}) ${this.baseTitle}` : this.baseTitle;
    },

    async refreshPending() {
        try {
            const res = await fetch(countUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (res.ok) this.pending = Number((await res.json()).pending) || 0;
        } catch (e) {
            // abaikan, coba lagi 30 detik berikutnya
        }
    },
}));

// Toast: pesan singkat yang hilang sendiri
Alpine.data('toasts', (initial = []) => ({
    items: [],

    init() {
        initial.forEach((t) => this.push(t.type, t.message));
        window.addEventListener('toast', (e) => this.push(e.detail.type, e.detail.message));
    },

    push(type, message) {
        const id = Date.now() + Math.random();
        this.items.push({ id, type, message });
        setTimeout(() => this.remove(id), type === 'error' ? 8000 : 4500);
    },

    remove(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
}));

window.Alpine = Alpine;
Alpine.start();

// Grafik hanya dimuat di halaman yang memilikinya (dasbor), halaman admin lain tidak mengunduhnya
if (document.querySelector('canvas[data-chart]')) {
    import('./admin-charts').then(({ initCharts }) => initCharts());
}
