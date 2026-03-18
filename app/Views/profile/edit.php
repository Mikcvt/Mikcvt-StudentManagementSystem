<?= $this->extend('layouts/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="fa-solid fa-user-pen text-primary me-2"></i> Update Profile</h4>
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

        <div class="dash-card">
            <form method="post" action="/profile/update" enctype="multipart/form-data">
                <div class="row mb-4 pb-4 border-bottom">
                    <div class="col-md-3 text-center">
                        <div class="mb-3 position-relative d-inline-block">
                            <img id="preview" src="<?= $user['profile_image'] ? '/uploads/profiles/'.esc($user['profile_image']) : 'https://ui-avatars.com/api/?name='.urlencode($user['name']).'&background=random&size=120' ?>" 
                                 class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid white;">
                            <label for="profile_image" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 shadow" style="width: 32px; height: 32px; padding: 5px;">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                        </div>
                        <p class="text-muted small">Allowed JPG, GIF or PNG. Max size of 2MB.</p>
                        <input type="file" id="profile_image" name="profile_image" class="d-none" accept="image/*" onchange="previewImage(event)">
                    </div>
                    
                    <div class="col-md-9 pt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Full Name</label>
                                <input type="text" name="name" value="<?= old('name', esc($user['name'])) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                <input type="email" name="email" value="<?= old('email', esc($user['email'])) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                <input type="text" name="phone" value="<?= old('phone', esc($user['phone'])) ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="" <?= empty($user['gender']) ? 'selected' : '' ?>>Select Gender</option>
                                    <option value="Male" <?= ($user['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($user['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= ($user['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?= old('address', esc($user['address'])) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if(session('user')['role'] === 'student'): ?>
                <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-graduation-cap me-2"></i> Academic Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Student ID</label>
                        <input type="text" name="student_id" value="<?= old('student_id', esc($user['student_id'])) ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Course</label>
                        <input type="text" name="course" value="<?= old('course', esc($user['course'])) ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Year Level</label>
                        <input type="number" name="year_level" value="<?= old('year_level', esc($user['year_level'])) ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Section</label>
                        <input type="text" name="section" value="<?= old('section', esc($user['section'])) ?>" class="form-control">
                    </div>
                </div>
                <?php endif; ?>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('preview').src = e.target.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?= $this->endSection() ?>