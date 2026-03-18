<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card shadow">

<div class="card-body text-center">

<?php if(!empty($user['profile_image'])): ?>

<img src="<?= base_url('uploads/profiles/'.$user['profile_image']) ?>"
width="150"
height="150"
style="object-fit:cover;"
class="rounded mb-3">

<?php else: ?>

<img src="https://via.placeholder.com/150"
width="150"
height="150"
style="object-fit:cover;"
class="rounded mb-3">

<?php endif; ?>

<h3><?= esc($user['name']) ?></h3>

<p><?= esc($user['email']) ?></p>

</div>

<hr>

<div class="row p-4">

<div class="col-md-6">

<p><strong>Student ID:</strong> <?= esc($user['student_id']) ?></p>

<p><strong>Course:</strong> <?= esc($user['course']) ?></p>

<p><strong>Year Level:</strong> <?= esc($user['year_level']) ?></p>

<p><strong>Section:</strong> <?= esc($user['section']) ?></p>

</div>

<div class="col-md-6">

<p><strong>Phone:</strong> <?= esc($user['phone']) ?></p>

<p><strong>Address:</strong> <?= esc($user['address']) ?></p>

</div>

</div>

<div class="text-center mb-4">

<a href="/profile/edit" class="btn btn-primary">
Edit Profile
</a>

</div>

</div>

<?= $this->endSection() ?>