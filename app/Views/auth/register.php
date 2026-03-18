<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('content') ?>

<div class="dash-card">
    <div class="brand-logo">
        <div class="brand-icon-box">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h2 class="brand-text">Create Account</h2>
        <p class="text-muted small mt-2">Join the CI4 Student Management System</p>
    </div>

    <?php if(isset($validation)): ?>
        <div class="alert alert-danger border-0 bg-danger text-white rounded-3 small p-2 mb-4">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/register">
        <div class="mb-3">
            <label class="form-label fw-semibold text-muted small text-uppercase">Full Name</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-regular fa-user"></i></span>
                <input type="text" name="name" class="form-control border-start-0 ps-0 bg-light" placeholder="Admin Name" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-muted small text-uppercase">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" class="form-control border-start-0 ps-0 bg-light" placeholder="admin@example.com" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-muted small text-uppercase">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" class="form-control border-start-0 ps-0 bg-light" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn-brand mb-4">
            Register
        </button>

        <p class="text-center text-muted small m-0">
            Already have an account? <a href="/login" class="auth-link">Sign In</a>
        </p>
    </form>
</div>

<!-- Extra styles to override default input group behaviors -->
<style>
    .input-group-text {
        border-radius: 8px 0 0 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    input.form-control.bg-light {
        border-radius: 0 8px 8px 0;
        border: 1px solid rgba(0,0,0,0.1);
    }
    input.form-control.bg-light:focus {
        background-color: #fff !important;
        box-shadow: none;
    }
    .input-group:focus-within .input-group-text, 
    .input-group:focus-within input.form-control {
        border-color: var(--green-brand);
        background-color: #fff !important;
    }
</style>

<?= $this->endSection() ?>