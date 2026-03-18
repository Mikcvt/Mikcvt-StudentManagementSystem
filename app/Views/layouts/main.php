<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CI4 Student System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background: linear-gradient(135deg,#eef2f7,#f8f9fa);
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar{
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.navbar-brand{
font-size:20px;
letter-spacing:1px;
}

.main-card{
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.08);
border:none;
}

.page-title{
font-weight:600;
margin-bottom:20px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">

<div class="container">

<a class="navbar-brand fw-bold" href="/dashboard">
<i class="fa-solid fa-graduation-cap me-2"></i>
CI4 Student System
</a>

<div>

<a class="btn btn-outline-light me-2" href="/dashboard">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<a class="btn btn-outline-light me-2" href="/records">
<i class="fa-solid fa-database"></i> Records
</a>

<a class="btn btn-outline-light me-2" href="/profile">
<i class="fa-solid fa-user"></i> Profile
</a>

<a class="btn btn-danger" href="/logout">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card main-card p-4">

<?= $this->renderSection('content') ?>

</div>

</div>

</body>

</html>