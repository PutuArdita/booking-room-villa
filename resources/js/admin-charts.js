import {
    Chart, BarController, BarElement, LineController, LineElement, PointElement,
    CategoryScale, LinearScale, Tooltip, Filler,
} from 'chart.js';

// Hanya komponen yang dipakai yang didaftarkan (ukuran file lebih kecil)
Chart.register(BarController, BarElement, LineController, LineElement, PointElement, CategoryScale, LinearScale, Tooltip, Filler);

export function initCharts() {
    const green = '#1f7f58';
    const compact = new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 });
    const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    const monthLabel = (ym) => {
        const [y, m] = ym.split('-').map(Number);
        return new Date(y, m - 1, 1).toLocaleDateString('id-ID', { month: 'short', year: '2-digit' });
    };

    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#6b7280';

    const common = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
    };
    const xAxis = { grid: { display: false }, border: { display: false } };
    const yAxis = { beginAtZero: true, border: { display: false }, grid: { color: '#e5e7eb' } };

    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const labels = JSON.parse(canvas.dataset.months).map(monthLabel);
        const values = JSON.parse(canvas.dataset.values);

        const config = canvas.dataset.chart === 'revenue'
            ? {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{ label: 'Pendapatan', data: values, backgroundColor: green, borderRadius: 4, maxBarThickness: 28 }],
                },
                options: {
                    ...common,
                    scales: { x: xAxis, y: { ...yAxis, ticks: { callback: (v) => compact.format(v) } } },
                    plugins: { tooltip: { callbacks: { label: (c) => rp(c.parsed.y) } } },
                },
            }
            : {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Okupansi',
                        data: values,
                        borderColor: green,
                        backgroundColor: 'rgba(31, 127, 88, 0.15)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                        pointBackgroundColor: green,
                    }],
                },
                options: {
                    ...common,
                    scales: { x: xAxis, y: { ...yAxis, suggestedMax: 100, ticks: { callback: (v) => `${v}%` } } },
                    plugins: { tooltip: { callbacks: { label: (c) => `${c.parsed.y}%` } } },
                },
            };

        new Chart(canvas, config);
    });
}
