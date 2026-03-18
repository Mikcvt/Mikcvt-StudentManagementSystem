<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CI4 Student Management System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg-color: #f4f9fd; /* slight blue-tint off-white */
            --dark-header: #03045e;
            --primary-color: #0077b6; /* brand main */
            --primary-light: #00b4d8;
            --primary-lighter: #90e0ef;
            --primary-lightest: #caf0f8;
            --text-dark: #1b263b;
            --text-muted: #778da9;
            --card-radius: 16px;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Top Navigation Header */
        .top-nav {
            background-color: var(--dark-header);
            padding: 1rem 2rem;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        
        .brand-icon-box {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            color: #fff;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 12px;
        }

        .nav-links a {
            color: var(--primary-lighter);
            text-decoration: none;
            margin-right: 1.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            padding-bottom: 5px;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #fff;
        }

        .nav-links a.active {
            color: #fff;
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -15px; /* adjust based on padding */
            width: 100%;
            height: 3px;
            background-color: var(--primary-light);
            border-radius: 3px 3px 0 0;
        }

        /* Search input */
        .search-container {
            position: relative;
        }

        .search-container input {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 0.4rem 1rem 0.4rem 2.5rem;
            color: #fff;
            font-size: 0.9rem;
            width: 250px;
        }
        .search-container input::placeholder {
            color: var(--primary-lightest);
            opacity: 0.7;
        }
        .search-container i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-lightest);
            opacity: 0.8;
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-icons i {
            color: var(--primary-lighter);
            font-size: 1.2rem;
            cursor: pointer;
        }
        .header-icons i:hover {
            color: #fff;
        }

        /* Banner section */
        .banner-section {
            background-color: var(--dark-header);
            padding: 2.5rem 2rem 8rem 2rem; /* padded bottom for overlap */
            color: #fff;
        }

        .profile-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .welcome-text h2 {
            font-size: 1.35rem;
            font-weight: 600;
            margin: 0;
            text-transform: capitalize;
        }
        .welcome-text p {
            color: var(--primary-lightest);
            margin: 0;
            font-size: 0.95rem;
        }

        .banner-controls select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            cursor: pointer;
        }
        .banner-controls select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Main Content container */
        .main-container {
            padding: 0 2rem;
            margin-top: -4rem; /* overlaps the banner */
            position: relative;
            z-index: 10;
        }

        /* Custom Cards */
        .dash-card {
            background: #fff;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border: none;
            padding: 1.5rem;
            height: 100%;
        }

        /* Icon circle */
        .icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        /* Primary card specifically */
        .dash-card.card-primary {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            color: #fff;
            box-shadow: 0 10px 20px rgba(0, 119, 182, 0.25);
        }
        .dash-card.card-primary .icon-circle {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        .dash-card.card-primary h3, .dash-card.card-primary p {
            color: #fff;
        }

        .dash-card h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }
        .dash-card p {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .card-menu {
            color: #ccc;
            cursor: pointer;
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* List Items */
        .list-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        .list-item img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 12px;
        }
        .list-item-info {
            flex-grow: 1;
        }
        .list-item-info h6 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
        }
        .list-item-info small {
            color: var(--text-muted);
            font-size: 0.8rem;
        }
        .progress-bar-custom {
            height: 6px;
            background-color: #f0f2f5;
            border-radius: 10px;
            margin-top: 5px;
        }
        .progress-bar-custom .fill {
            height: 100%;
            border-radius: 10px;
            background-color: var(--text-dark);
        }
        
        .badge-view {
            background-color: var(--primary-lighter);
            color: var(--dark-header);
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
        }
        .badge-view:hover {
            color: #fff;
            background-color: var(--primary-color);
        }

        /* Mobile specific adjustments */
        @media(max-width: 991px) {
            .nav-links {
                display: none;
            }
            .search-container {
                display: none;
            }
            .main-container {
                margin-top: -6rem;
            }
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <div class="top-nav d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a href="/" class="brand-logo me-5" style="font-size: 1.1rem;">
                <div class="brand-icon-box">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                CI4 Student System
            </a>
            <div class="nav-links d-none d-lg-flex">
                <?php $role = session('user')['role'] ?? 'guest'; ?>

                <?php if ($role === 'student'): ?>
                    <a href="/student/dashboard" class="<?= strpos(current_url(), 'dashboard') !== false ? 'active' : '' ?>">My Dashboard</a>
                <?php endif; ?>

                <?php if ($role === 'admin' || $role === 'teacher'): ?>
                    <a href="/dashboard" class="<?= strpos(current_url(), 'dashboard') !== false && strpos(current_url(), 'student') === false ? 'active' : '' ?>">Overview</a>
                    <a href="/attendance" class="<?= strpos(current_url(), 'attendance') !== false ? 'active' : '' ?>">Manage Attendance</a>
                    <a href="/records" class="<?= strpos(current_url(), 'records') !== false ? 'active' : '' ?>">Student's List</a>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <a href="/admin/roles" class="<?= strpos(current_url(), 'admin') !== false ? 'active' : '' ?> text-warning"><i class="fa-solid fa-shield-halved me-1"></i> Access Control Panel</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex align-items-center">
            <div class="search-container me-4 d-none d-lg-block">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
            <div class="header-icons me-3">
                <i class="fa-regular fa-bell"></i>
                <a href="/profile/edit" title="Edit Profile"><i class="fa-solid fa-user-circle ms-3 fs-5" style="color: #9ba6c1; transition: 0.2s;"></i></a>
                <a href="/logout" title="Logout" style="text-decoration:none;"><i class="fa-solid fa-right-from-bracket ms-3 text-danger"></i></a>
            </div>
            <div class="d-lg-none ms-2 header-icons">
               <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </div>

    <!-- Banner Selection -->
    <div class="banner-section d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center">
        <div class="d-flex align-items-center mb-3 mb-lg-0">
            <?php 
                $sessionUser = session('user') ?? [];
                $name = $sessionUser['name'] ?? 'Friend';
                $avatarUrl = !empty($sessionUser['profile_image']) ? '/uploads/profiles/'.esc($sessionUser['profile_image']) : 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=random';
            ?>
            <a href="/profile/edit" title="Edit Profile">
                <img src="<?= $avatarUrl ?>" alt="Profile" class="profile-img me-3 transition" style="cursor: pointer;">
            </a>
            <div class="welcome-text">
                <h2>Hello <?= esc($name) ?>! 👋</h2>
                <p>We hope you're having a great day.</p>
            </div>
        </div>
        
    </div>

    <!-- Main Dashboard Content -->
    <div class="main-container mb-5">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Additional scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
