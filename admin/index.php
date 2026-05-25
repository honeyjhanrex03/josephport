<?php require_once 'includes/header.php'; ?>

<div class="page-title">
    <span>DASHBOARD</span>
    <small class="fs-6 text-muted" style="letter-spacing: 0;">Overview & Analytics</small>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="admin-card stat-card">
            <div class="stat-title">Total Visitors</div>
            <div class="stat-value">217</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card stat-card">
            <div class="stat-title">Today's Visits</div>
            <div class="stat-value">59</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card stat-card">
            <div class="stat-title">Total Messages</div>
            <div class="stat-value">0</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card stat-card">
            <div class="stat-title">Portfolio Projects</div>
            <div class="stat-value">0</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart -->
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <h5 class="mb-4">Visitor Analytics (Last 7 Days)</h5>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Messages -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <h5 class="mb-4">Recent Messages</h5>
            <div class="text-muted text-center mt-5">
                <i class="fa-solid fa-inbox fs-1 mb-3 opacity-25"></i>
                <p>No messages received yet.</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('visitorChart').getContext('2d');
    
    // Exact style replication of the screenshot's chart
    Chart.defaults.color = '#B3B3B3';
    Chart.defaults.font.family = "'Inter', sans-serif";

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['May 18', 'May 19', 'May 20', 'May 21', 'May 22', 'May 23', 'May 24'],
            datasets: [{
                label: 'Visitors',
                data: [0, 0, 0, 0, 0, 0, 57],
                borderColor: '#FFFFFF',
                backgroundColor: 'rgba(255, 255, 255, 0.05)',
                borderWidth: 2,
                pointBackgroundColor: '#1A1A1A',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
