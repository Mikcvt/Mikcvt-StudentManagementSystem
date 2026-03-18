<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square text-primary me-2"></i> Edit Role: <?= esc($role['label']) ?></h4>
    <a href="/admin/roles" class="btn btn-light shadow-sm text-dark border">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 bg-danger text-white">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="dash-card">
    <form action="/admin/roles/update/<?= $role['id'] ?>" method="post">
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted text-uppercase small">Role Label (Display Name)</label>
                <input type="text" name="label" class="form-control bg-light border-0" value="<?= esc($role['label']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted text-uppercase small">Role Slug (System ID)</label>
                <?php $isSystemRole = in_array($role['name'], ['admin', 'teacher', 'student']); ?>
                <input type="text" name="name" class="form-control bg-light border-0" value="<?= esc($role['name']) ?>" required <?= $isSystemRole ? 'readonly' : '' ?>>
                <?php if($isSystemRole): ?>
                    <div class="form-text small text-warning"><i class="fa-solid fa-lock me-1"></i> Core system roles cannot have their slugs changed.</div>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold text-muted text-uppercase small">Description</label>
                <textarea name="description" class="form-control bg-light border-0" rows="3"><?= esc($role['description']) ?></textarea>
            </div>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-primary" style="background-color: var(--dark-header); border: none;">
                <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
