<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0"><i class="fa-solid fa-users-gear text-success me-2"></i> Role Management</h4>
    <a href="/admin/roles/create" class="btn btn-dark" style="background-color: var(--dark-header);">
        <i class="fa-solid fa-plus me-1"></i> Add New Role
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success border-0 bg-success text-white">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 bg-danger text-white">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>



<div class="dash-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="color: var(--text-dark);">
            <thead class="table-light text-muted small text-uppercase" style="border-bottom: 2px solid #f0f2f5;">
                <tr>
                    <th class="border-0 py-3 ps-4 rounded-start">User ID</th>
                    <th class="border-0 py-3">Name</th>
                    <th class="border-0 py-3">Email</th>
                    <th class="border-0 py-3">Current Role</th>
                    <th class="border-0 py-3 text-end pe-4 rounded-end">Assign Role</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td class="py-3 ps-4 text-muted fw-semibold">#<?= $user['id'] ?></td>
                    <td class="py-3 fw-bold">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=random&size=32" class="rounded-circle me-2" alt="Avatar">
                            <?= esc($user['name']) ?>
                        </div>
                    </td>
                    <td class="py-3 text-muted"><?= esc($user['email']) ?></td>
                    <td class="py-3">
                        <?php if($user['role_name']): ?>
                            <span class="badge bg-light text-primary border border-primary"><?= esc($user['role_label']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-light text-danger border border-danger">Unassigned</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 pe-4 text-end">
                        <?php if($user['id'] == session('user')['id']): ?>
                            <span class="text-muted small fst-italic">Signed In (Locked)</span>
                        <?php else: ?>
                            <form action="/admin/users/assign-role/<?= $user['id'] ?>" method="post" class="d-inline-flex align-items-center justify-content-end">
                                <select name="role_id" class="form-select form-select-sm border-0 bg-light shadow-none me-2" style="width: auto;">
                                    <option value="" <?= !$user['role_id'] ? 'selected' : '' ?>>None</option>
                                    <?php foreach($roles as $roleLookup): ?>
                                        <option value="<?= $roleLookup['id'] ?>" <?= ($user['role_id'] == $roleLookup['id']) ? 'selected' : '' ?>>
                                            <?= esc($roleLookup['label']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-dark" style="background-color: var(--dark-header);">
                                    Assign
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 bg-light text-muted small border-top">
        <i class="fa-solid fa-circle-info me-1"></i> Changing a user's role will take effect on their next login session.
    </div>
</div>

<?= $this->endSection() ?>
