import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
Alpine.start();

function parseJsonAttribute(value, fallback = []) {
    if (!value) {
        return fallback;
    }

    try {
        return JSON.parse(value);
    } catch {
        return fallback;
    }
}

function initDashboardCharts() {
    const chartElements = document.querySelectorAll('canvas[data-chart="dashboard"]');

    chartElements.forEach((element) => {
        const labels = parseJsonAttribute(element.dataset.chartLabels);
        const values = parseJsonAttribute(element.dataset.chartValues).map((value) => Number(value) || 0);

        if (!labels.length || labels.length !== values.length) {
            return;
        }

        if (element._chartInstance) {
            element._chartInstance.destroy();
        }

        const rgbColor = element.dataset.chartColor || '99, 102, 241';
        const datasetLabel = element.dataset.chartLabel || 'Data';
        const singularLabel = element.dataset.chartSingular || 'item';
        const pluralLabel = element.dataset.chartPlural || `${singularLabel}s`;

        element._chartInstance = new Chart(element, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: datasetLabel,
                        data: values,
                        backgroundColor: `rgba(${rgbColor}, 0.8)`,
                        borderColor: `rgba(${rgbColor}, 1)`,
                        borderWidth: 1,
                        borderRadius: 6,
                        borderSkipped: false,
                        barThickness: 28,
                        maxBarThickness: 36,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        displayColors: false,
                        callbacks: {
                            label(context) {
                                const value = Number(context.raw) || 0;
                                const unit = value === 1 ? singularLabel : pluralLabel;

                                return `${value} ${unit}`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#64748b',
                        },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1,
                            color: '#64748b',
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.15)',
                        },
                    },
                },
            },
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDashboardCharts);
} else {
    initDashboardCharts();
}
