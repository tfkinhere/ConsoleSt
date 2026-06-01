document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('aktivitasChart').getContext('2d');
    
    // Memberikan gradasi warna hijau pada chart
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Penggunaan Ruangan',
                data: [12, 7, 17, 14, 20, 11, 14],
                backgroundColor: [
                    'rgba(0, 223, 137, 1)',   // Hijau solid
                    'rgba(0, 223, 137, 0.6)', 
                    'rgba(0, 223, 137, 0.4)',
                    'rgba(0, 223, 137, 0.8)',
                    'rgba(0, 223, 137, 1)',
                    'rgba(0, 223, 137, 0.5)',
                    'rgba(0, 223, 137, 0.7)'
                ],
                borderRadius: 4, // Membuat ujung bar chart agak membulat
                borderWidth: 0,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 20,
                    ticks: {
                        stepSize: 2,
                        color: '#9ca3af' // Warna teks abu-abu terang
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)', // Garis grid sangat redup
                        borderDash: [5, 5]
                    },
                    border: {
                        display: false
                    }
                },
                x: {
                    ticks: {
                        color: '#9ca3af'
                    },
                    grid: {
                        display: false // Hilangkan garis vertikal
                    },
                    border: {
                        display: false
                    }
                }
            }
        }
    });
});