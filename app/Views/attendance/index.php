<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="dash-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0 fw-bold" style="color: var(--text-dark);">Manage Attendance</h4>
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

    <!-- Filter Form -->
    <form method="get" action="/attendance" class="row g-3 mb-4 rounded-3 p-3" style="background-color: var(--bg-color);">
        <div class="col-md-6">
            <label class="form-label fw-semibold text-muted small text-uppercase">Select Date</label>
            <input type="date" name="date" class="form-control list-filter" value="<?= esc($date) ?>" required>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-dark w-100" style="background-color: var(--dark-header);">
                <i class="fa-solid fa-filter me-2"></i> Fetch Roster
            </button>
        </div>
    </form>

    <!-- Attendance Form -->
    <?php if(!empty($students)): ?>
    <form method="post" action="/attendance/save">
        <input type="hidden" name="date" value="<?= esc($date) ?>">
        
        <div class="d-flex justify-content-between align-items-center mb-3">
             <h6 class="text-muted fw-bold m-0"><i class="fa-regular fa-calendar-check me-2"></i> Marking for: <?= date('F j, Y', strtotime($date)) ?></h6>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" style="color: var(--text-dark);">
                <thead style="background-color: var(--bg-color); color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">
                    <tr>
                        <th class="border-0 py-3 ps-3 rounded-start">Student Name</th>
                        <th class="border-0 py-3 text-center">Present</th>
                        <th class="border-0 py-3 text-center">Absent</th>
                        <th class="border-0 py-3 text-center rounded-end">Late</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): 
                        // If record doesn't exist, default to Present
                        $status = isset($attendanceMap[$student['id']]) ? $attendanceMap[$student['id']] : 'Present';
                    ?>
                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                        <td class="py-3 ps-3">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['first_name'] . ' ' . $student['last_name']) ?>&background=random" alt="User" style="width: 36px; height: 36px; border-radius: 50%; margin-right: 12px;">
                                <div>
                                    <div class="fw-bold"><?= esc($student['first_name']) ?> <?= esc($student['last_name']) ?></div>
                                    <div class="small text-muted"># <?= $student['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-3 text-center">
                            <input type="radio" class="btn-check submit-radio" name="attendance[<?= $student['id'] ?>]" id="present_<?= $student['id'] ?>" value="Present" <?= $status == 'Present' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-success rounded-pill px-4 fs-6" for="present_<?= $student['id'] ?>"><i class="fa-regular fa-circle-check"></i></label>
                        </td>
                        
                         <td class="py-3 text-center">
                            <input type="radio" class="btn-check submit-radio" name="attendance[<?= $student['id'] ?>]" id="absent_<?= $student['id'] ?>" value="Absent"  <?= $status == 'Absent' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-danger rounded-pill px-4 fs-6" for="absent_<?= $student['id'] ?>"><i class="fa-regular fa-circle-xmark"></i></label>
                        </td>
                        
                        <td class="py-3 text-center pe-3">
                            <input type="radio" class="btn-check submit-radio" name="attendance[<?= $student['id'] ?>]" id="late_<?= $student['id'] ?>" value="Late" <?= $status == 'Late' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-warning rounded-pill px-4 fs-6" for="late_<?= $student['id'] ?>"><i class="fa-regular fa-clock"></i></label>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary px-5 py-2 fs-6" style="background-color: var(--primary-color); border: none; font-weight: 500;">
                 <i class="fa-solid fa-save me-2"></i> Save Attendance
            </button>
        </div>
    </form>
    <?php else: ?>
        <div class="text-center py-5">
             <i class="fa-regular fa-folder-open text-muted mb-3" style="font-size: 3rem;"></i>
             <h5 class="text-muted">No students found for this class.</h5>
        </div>
    <?php endif; ?>
</div>

<style>
    .list-filter {
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
        padding: 0.6rem 1rem;
    }
    .list-filter:focus {
        border-color: var(--dark-header);
    }
    /* Subtle animation on radio buttons */
    .btn-check:checked + .btn {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .btn-outline-success, .btn-outline-danger, .btn-outline-warning {
        transition: all 0.2s ease-in-out;
    }
</style>

<?= $this->endSection() ?>
