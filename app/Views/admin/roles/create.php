<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0"><i class="fa-solid fa-shield-halved text-primary me-2"></i> Add Role</h4>
    <a href="/admin/roles" class="btn btn-light shadow-sm text-dark border">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<div class="dash-card">
    <form action="/admin/roles/store" method="post">
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted text-uppercase small">Role Label (Display Name)</label>
                <input type="text" name="label" class="form-control bg-light border-0" placeholder="e.g. Content Writer" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted text-uppercase small">Role Slug (System ID)</label>
                <input type="text" name="name" class="form-control bg-light border-0" placeholder="e.g. editor" required pattern="^[a-zA-Z0-9_\-]+$">
                <div class="form-text small">No spaces. Use lowercase letters.</div>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold text-muted text-uppercase small">Description</label>
                <textarea name="description" class="form-control bg-light border-0" rows="3" placeholder="Describe the role's permissions..."></textarea>
            </div>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-primary px-4" style="background-color: var(--primary-color); border: none;">
                <i class="fa-solid fa-check me-1"></i> Create Role
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
