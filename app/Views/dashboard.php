<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="dash-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <i class="fa-solid fa-graduation-cap" style="color: var(--primary-light); font-size: 1.8rem; margin-bottom: 2rem;"></i>
                    <h3 class="mt-2"><?= $totalStudents ?></h3>
                    <p>TOTAL STUDENTS</p>
                </div>
                <i class="fa-solid fa-ellipsis card-menu"></i>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3">
        <div class="dash-card card-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="icon-circle mb-3 border bg-white text-primary border-0 px-2 rounded-2" style="width: 48px; height: 48px; display: inline-flex; align-items:center; justify-content:center;">
                       <i class="fa-solid fa-arrow-right-to-bracket fs-4"></i>
                    </div>
                    <!-- The h3 and p are defined to be white in the layout CSS -->
                    <h3 class="mt-2"><?= $presentToday ?></h3>
                    <p>PRESENT TODAY</p>
                </div>
                <i class="fa-solid fa-ellipsis card-menu text-white"></i>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3">
        <div class="dash-card position-relative">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <i class="fa-regular fa-face-frown text-primary" style="font-size: 1.8rem; margin-bottom: 2rem;"></i>
                    <h3 class="mt-2"><?= sprintf('%02d', $absentToday) ?></h3>
                    <p>ABSENT TODAY</p>
                </div>
                <div class="d-flex align-items-center">
                    <a href="/records" class="badge-view me-2">View Details</a>
                    <i class="fa-solid fa-ellipsis card-menu"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3">
        <div class="dash-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <i class="fa-regular fa-clock text-primary" style="font-size: 1.8rem; margin-bottom: 2rem;"></i>
                    <h3 class="mt-2"><?= sprintf('%02d', $lateToday) ?></h3>
                    <p>LATE STUDENTS</p>
                </div>
                <i class="fa-solid fa-ellipsis card-menu"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="dash-card h-100">
            <div class="section-title">
                Students by Gender
                <i class="fa-solid fa-ellipsis card-menu"></i>
            </div>
            <div class="chart-container mb-3" style="height: 180px;">
                <canvas id="genderChart"></canvas>
            </div>
            <div class="d-flex justify-content-center mt-4">
                 <div class="d-flex align-items-center me-4">
                     <span style="width:12px; height:4px; display:inline-block; border-radius:4px; background-color: var(--primary-color); margin-right:8px;"></span>
                     <span class="text-muted fw-bold" style="font-size: 13px;">Male <span class="text-dark"><?= $males ?></span></span>
                 </div>
                 <div class="d-flex align-items-center">
                     <span style="width:12px; height:4px; display:inline-block; border-radius:4px; background-color: var(--dark-header); margin-right:8px;"></span>
                     <span class="text-muted fw-bold" style="font-size: 13px;">Female <span class="text-dark"><?= $females ?></span></span>
                 </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-6">
        <div class="dash-card h-100">
            <div class="section-title">
                Weekly Absent
                <i class="fa-solid fa-ellipsis card-menu"></i>
            </div>
            <div class="chart-container" style="height: 250px;">
                <canvas id="radarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Common Chart.js options
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#7c8bac';
    Chart.defaults.scale.grid.color = 'rgba(0, 0, 0, 0.04)';
    Chart.defaults.scale.grid.drawBorder = false;



    // Students by Gender (Doughnut Chart)
    const ctxGender = document.getElementById('genderChart').getContext('2d');
    new Chart(ctxGender, {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [<?= $males ?>, <?= $females ?>],
                backgroundColor: ['#0077b6', '#03045e'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '0%', // make it look like pie overlapping
            layout: {
                padding: {
                    left: 20,
                    right: 20,
                    top: 10,
                    bottom: 10
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                     callbacks: {
                        label: function(context) { return context.parsed + '%'; }
                    }
                }
            }
        }
    });

    // Weekly Absent (Radar Chart)
    const ctxRadar = document.getElementById('radarChart').getContext('2d');
    new Chart(ctxRadar, {
        type: 'radar',
        data: {
            labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            datasets: [{
                label: 'Absents',
                data: <?= $weeklyAbsents ?>,
                backgroundColor: 'rgba(0, 119, 182, 0.2)',
                borderColor: '#0077b6',
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0077b6',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                r: {
                    angleLines: { color: 'rgba(0,0,0,0.05)' },
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    pointLabels: {
                        color: '#7c8bac',
                        font: { size: 11 }
                    },
                    ticks: {
                        display: false,
                        max: 8,
                        min: 0,
                        stepSize: 2
                    }
                }
            }
        }
    });

    // Embellish the charts - add point to specific value in attendanceChart for visual
</script>
<?= $this->endSection() ?>