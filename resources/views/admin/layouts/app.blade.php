<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --dark-bg: #121212;
            --dark-card: #1e1e1e;
            --dark-border: #333333;
            --text-main: #e0e0e0;
            --text-muted: #F7F1DE;
            --accent-green: #B0BA99;
            --accent-brown: #9D6638;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background-color: var(--dark-card);
            border-right: 1px solid var(--dark-border);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            padding-top: 20px;
            z-index: 100;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            text-align: center;
            margin-bottom: 30px;
            display: block;
            text-decoration: none;
        }

        .sidebar-brand span {
            color: var(--accent-green);
        }

        .nav-item-cms {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-item-cms i {
            width: 25px;
            font-size: 1.1rem;
        }

        .nav-item-cms:hover, .nav-item-cms.active {
            color: var(--dark-bg);
            background-color: var(--accent-green);
            border-radius: 0 25px 25px 0;
            margin-right: 15px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: var(--dark-card);
            padding: 15px 30px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border: 1px solid var(--dark-border);
        }

        /* Card & Input CMS Custom */
        .card-cms {
            background-color: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 12px;
        }
        
        .form-control, .form-select {
            background-color: var(--dark-bg);
            border: 1px solid var(--dark-border);
            color: var(--text-main);
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #1a1a1a;
            border-color: var(--accent-green);
            color: var(--text-main);
            box-shadow: none;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            Radja<span>CMS.</span>
        </a>
        <div class="d-flex flex-column gap-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="nav-item-cms active">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="{{ route('admin.profile.index') }}" class="nav-item-cms {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"> 
                <i class="fa-solid fa-user-pen"></i> Profile & About
            </a>
            <a href="{{ route('admin.education.index') }}" class="nav-item-cms {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
                <i class="fa-solid fa-graduation-cap"></i> Education
            </a>
            <a href="{{ route('admin.counters.index') }}" class="nav-item-cms {{ request()->routeIs('admin.counters.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Activity Counters
            </a>
            <a href="{{ route('admin.experiences.index') }}" class="nav-item-cms {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
                <i class="fa-solid fa-briefcase"></i> Experiences
            </a>
            <a href="{{ route('admin.achievements.index') }}" class="nav-item-cms {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-award"></i> Achievements
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <h5 class="mb-0 fw-semibold">@yield('title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-light" style="border-color: var(--dark-border);">
                    <i class="fa-solid fa-eye me-1"></i> View Portfolio
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>