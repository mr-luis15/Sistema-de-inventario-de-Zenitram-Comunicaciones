

// Dashboard script
// Toggle sidebar on mobile
document.querySelector('.sidebar-toggle').addEventListener('click', function () {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('topbar').classList.toggle('active');
    document.getElementById('main-content').classList.toggle('active');
});

// Initialize charts
document.addEventListener('DOMContentLoaded', function () {

    // Users Chart
    const usersCtx = document.getElementById('usersChart').getContext('2d');
    const usersChart = new Chart(usersCtx, {
        type: 'doughnut',
        data: {
            labels: ['Nuevos', 'Activos', 'Inactivos', 'Premium'],
            datasets: [{
                data: [35, 25, 15, 25],
                backgroundColor: [
                    '#4361ee',
                    '#4cc9f0',
                    '#ffc107',
                    '#e74c3c'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
});
