import { ArcElement, Chart, DoughnutController, Legend, Tooltip } from 'chart.js';

Chart.register(DoughnutController, ArcElement, Tooltip, Legend);

Chart.defaults.font.family = "'Nunito Sans', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.font.size = 12;
Chart.defaults.color = '#898392';

export function renderCharts() {
    document.querySelectorAll('canvas[data-chart="doughnut"]').forEach((canvas) => {
        const element = document.getElementById(canvas.dataset.target);
        if (!element) return;
        const data = JSON.parse(element.textContent);
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{ data: data.values, backgroundColor: data.colors, borderColor: '#FFFDF9', borderWidth: 3, hoverOffset: 4 }],
            },
            options: {
                cutout: '64%',
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', padding: 14, color: '#484451' },
                    },
                    tooltip: {
                        backgroundColor: '#484451',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: { label: (ctx) => ` ${ctx.label}: Rp${new Intl.NumberFormat('id-ID').format(ctx.parsed)}` },
                    },
                },
            },
        });
    });
}
