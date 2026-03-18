<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="dash-card">
            <h3 class="fw-bold m-0"><i class="fa-solid fa-graduation-cap text-primary me-2"></i> Student Portal</h3>
            <p class="text-muted mt-2">Welcome to your personal student dashboard.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="dash-card h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-bullhorn text-warning me-2"></i> Announcements</h5>
            <div class="alert bg-light border-0 text-muted">
                <strong>Reminder:</strong> Mid-term exams begin next week.
            </div>
        </div>
    </div>
    <div class="col-md-6">
         <div class="dash-card h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-line text-primary me-2"></i> My Attendance</h5>
            <p class="text-muted">You have 0 absences recorded this week. Keep it up!</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
