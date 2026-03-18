<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Unauthorized Access - CI4 Student System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f7f9; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .error-card { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 3rem; text-align: center; max-width: 500px; width: 100%; }
        .icon-circle { width: 80px; height: 80px; background-color: #fef2f2; color: #ef4444; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 1.5rem; }
        .brand-green { background-color: #34c759; border-color: #34c759; }
        .brand-green:hover { background-color: #2db34c; border-color: #2db34c; }
    </style>
</head>
<body>

    <div class="error-card">
        <div class="icon-circle">
            <i class="fa-solid fa-lock"></i>
        </div>
        
        <h2 class="fw-bold text-dark mb-2">Access Denied</h2>
        
        <p class="text-muted mb-4">
            You are currently signed in as a <strong><span class="text-uppercase text-dark"><?= esc(session('user')['role'] ?? 'Guest') ?></span></strong>. You do not have the required permissions to access this page.
        </p>

        <?php
            $role = session('user')['role'] ?? null;
            $dashUrl = '/login';
            if ($role === 'admin' || $role === 'teacher') $dashUrl = '/dashboard';
            if ($role === 'student') $dashUrl = '/student/dashboard';
        ?>

        <a href="<?= $dashUrl ?>" class="btn btn-primary brand-green px-4 py-2 rounded-3 fw-semibold">
            <i class="fa-solid fa-arrow-left me-2"></i> Return to My Dashboard
        </a>
    </div>

</body>
</html>
