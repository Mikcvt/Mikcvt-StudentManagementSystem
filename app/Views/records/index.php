<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="dash-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0 fw-bold" style="color: var(--text-dark);">Students List</h4>
        <a href="/records/create" class="btn btn-primary" style="background-color: var(--primary-color); border: none;">
            <i class="fa-solid fa-plus me-1"></i> Add Student
        </a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 bg-success text-white">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table align-middle" style="color: var(--text-dark);">
            <thead style="background-color: var(--bg-color); color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">
                <tr>
                    <th class="border-0 py-3 ps-3 rounded-start">ID</th>
                    <th class="border-0 py-3">Name</th>
                    <th class="border-0 py-3">Gender</th>
                    <th class="border-0 py-3 text-end pe-3 rounded-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($records as $row): ?>
                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                    <td class="ps-3 py-3 fw-bold text-muted">#<?= $row['id'] ?></td>
                    <td class="py-3">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['first_name'] . ' ' . $row['last_name']) ?>&background=random" alt="User" style="width: 32px; height: 32px; border-radius: 50%; margin-right: 12px;">
                            <span class="fw-semibold"><?= esc($row['first_name']) ?> <?= esc($row['last_name']) ?></span>
                        </div>
                    </td>
                    <td class="py-3">
                        <?php if($row['gender'] == 'Male'): ?>
                            <span class="badge" style="background-color: #e0f2fe; color: #0284c7;">Male</span>
                        <?php else: ?>
                            <span class="badge" style="background-color: #fce7f3; color: #db2777;">Female</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-end pe-3">
                        <a href="/records/edit/<?= $row['id'] ?>" class="btn btn-sm btn-light text-primary me-2" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="/records/delete/<?= $row['id'] ?>" class="btn btn-sm btn-light text-danger" title="Delete" onclick="return confirm('Delete this student?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <?= $pager->links() ?>
    </div>

</div>

<!-- Style pager links to look modern -->
<style>
    .pagination { margin-bottom: 0; }
    .pagination li a, .pagination li span {
        color: var(--text-dark);
        border-radius: 8px !important;
        margin: 0 4px;
        border: none;
        background: #f0f2f5;
        font-weight: 500;
    }
    .pagination li.active a, .pagination li.active span {
        background-color: var(--primary-color) !important;
        color: #fff !important;
    }
</style>

<?= $this->endSection() ?>