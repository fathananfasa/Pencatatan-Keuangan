import { ArcElement, Chart, DoughnutController, Legend, Tooltip } from 'chart.js';

Chart.register(DoughnutController, ArcElement, Tooltip, Legend);

export function renderCharts() {
    document.querySelectorAll('canvas[data-chart="doughnut"]').forEach((canvas) => {
        const element = document.getElementById(canvas.dataset.target);
        if (!element) return;
        const data = JSON.parse(element.textContent);
        new Chart(canvas, {
            type: 'doughnut',
            data: { labels: data.labels, datasets: [{ data: data.values, backgroundColor: data.colors, borderWidth: 0 }] },
            options: { cutout: '62%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } }, tooltip: { callbacks: { label: (ctx) => `${ctx.label}: Rp${new Intl.NumberFormat('id-ID').format(ctx.parsed)}` } } } },
        });
    });
}
