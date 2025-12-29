// GRAFICA CHART.JS
const ctx = document.getElementById('chartRecaudacion').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: meses.length > 0 ? meses : ["Sin datos"],
        datasets: [{
            label: 'Recaudación (S/)',
            data: montos.length > 0 ? montos : [0],
            borderColor: '#D4AF37',
            backgroundColor: 'rgba(212, 175, 55, 0.15)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'S/ ' + value
                },
                grid: { color: '#eee' }
            },
            x: {
                grid: { color: '#f9f9f9' }
            }
        }
    }
});

