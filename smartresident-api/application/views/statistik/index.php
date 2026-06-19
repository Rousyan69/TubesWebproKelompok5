<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row g-4">
    <!-- Bar Chart -->
    <div class="col-lg-7">
        <div class="chart-card">
            <h5 style="font-weight: 700; color: #1a1a2e; margin-bottom: 20px;">
                <i class="bi bi-bar-chart-fill" style="margin-right: 8px; color: #00d4aa;"></i>
                Grafik Status Laporan
            </h5>
            <canvas id="chartBar" height="140"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart -->
    <div class="col-lg-5">
        <div class="chart-card">
            <h5 style="font-weight: 700; color: #1a1a2e; margin-bottom: 20px;">
                <i class="bi bi-pie-chart-fill" style="margin-right: 8px; color: #00d4aa;"></i>
                Distribusi Status
            </h5>
            <canvas id="chartDoughnut" height="180"></canvas>
        </div>
    </div>
</div>

<!-- Stat Summary -->
<div class="row g-4 mt-2">
    <div class="col-md-4">
        <div class="stat-card stat-menunggu">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-number"><?php echo $data_menunggu; ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-diproses">
            <div class="stat-icon"><i class="bi bi-gear-wide-connected"></i></div>
            <div class="stat-number"><?php echo $data_diproses; ?></div>
            <div class="stat-label">Diproses</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-selesai">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-number"><?php echo $data_selesai; ?></div>
            <div class="stat-label">Selesai</div>
        </div>
    </div>
</div>

<script>
    // Data dari PHP
    var dataMenunggu = <?php echo $data_menunggu; ?>;
    var dataProses   = <?php echo $data_diproses; ?>;
    var dataSelesai  = <?php echo $data_selesai; ?>;

    // ========== BAR CHART ==========
    var ctxBar = document.getElementById('chartBar').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            datasets: [{
                label: 'Jumlah Laporan',
                data: [dataMenunggu, dataProses, dataSelesai],
                backgroundColor: [
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)'
                ],
                borderColor: [
                    '#f59e0b',
                    '#3b82f6',
                    '#10b981'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false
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
                        stepSize: 1,
                        font: { family: 'Inter', weight: '500' }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: {
                        font: { family: 'Inter', weight: '600' }
                    },
                    grid: { display: false }
                }
            }
        }
    });

    // ========== DOUGHNUT CHART ==========
    var ctxDoughnut = document.getElementById('chartDoughnut').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            datasets: [{
                data: [dataMenunggu, dataProses, dataSelesai],
                backgroundColor: [
                    '#f59e0b',
                    '#3b82f6',
                    '#10b981'
                ],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { family: 'Inter', size: 13, weight: '500' }
                    }
                }
            }
        }
    });
</script>
