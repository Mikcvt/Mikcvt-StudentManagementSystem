<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="dash-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0 fw-bold" style="color: var(--text-dark);">Edit Student: <?= esc($record['first_name']) ?></h4>
        <a href="/records" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <form method="post" action="/records/update/<?= $record['id'] ?>">
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">First Name</label>
                <input type="text" name="first_name" value="<?= esc($record['first_name']) ?>" class="form-control" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Last Name</label>
                <input type="text" name="last_name" value="<?= esc($record['last_name']) ?>" class="form-control" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Gender</label>
                <select name="gender" class="form-select form-control" required>
                    <option value="Male" <?= $record['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $record['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary px-4" style="background-color: var(--green-brand); border: none;">
                    Update Student
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Add some quick form styling to match dashboard UI -->
<style>
    .form-control {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .form-control:focus {
        border-color: var(--green-brand);
        box-shadow: 0 0 0 0.25rem rgba(59, 223, 138, 0.25);
    }
</style>

<?= $this->endSection() ?>