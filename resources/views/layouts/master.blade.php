<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            transition: width 0.3s;
            overflow-x: hidden;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar .nav-link {
            color: #6b7280;
            font-weight: 500;
            padding: 12px 20px;
            white-space: nowrap;
            overflow: hidden;
            transition: padding 0.3s, font-size 0.3s;
        }
        .sidebar.collapsed .nav-link span {
            display: none;
        }
        .sidebar.collapsed .nav-link {
            text-align: center;
            padding: 12px 0;
        }
        .content {
            margin-left: 260px;
            padding: 0;
            transition: margin-left 0.3s;
        }
        .content.expanded {
            margin-left: 80px;
        }
        .topbar {
            background-color: #667eea;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .footer {
            padding: 15px;
            text-align: center;
            color: #9ca3af;
            font-size: 14px;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column" id="sidebar">
        <h5 class="text-center py-3 border-bottom">
            <span class="logo-text">HMS</span>
        </h5>
        <nav class="nav flex-column">
            <a class="nav-link" href="#"><i class="bi bi-speedometer2 me-2"></i> <span>DashBoard</span></a>
            <a class="nav-link" href="room-types/list"><i class="bi bi-door-open me-2"></i> <span>Room Management</span></a>
            <a class="nav-link" href="#"><i class="bi bi-calendar-check me-2"></i> <span>Booking Management</span></a>
            <a class="nav-link" href="#"><i class="bi bi-tags me-2"></i> <span>Discount & Offers</span></a>
            <a class="nav-link" href="#"><i class="bi bi-receipt me-2"></i> <span>Payments & Reports</span></a>
            <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> <span>User Management</span></a>
            <a class="nav-link" href="#"><i class="bi bi-chat-dots me-2"></i> <span>Feedback & Reviews</span></a>
            <a class="nav-link" href="#"><i class="bi bi-stars me-2"></i> <span>Loyalty Points</span></a>
        </nav>

    </div>

    <!-- Main Content -->
    <div class="content" id="content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <button class="btn btn-light btn-sm me-3" id="toggleSidebar"><i class="bi bi-list"></i></button>
            </div>
            <div>
                <i class="bi bi-person-circle me-2"></i> admin
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('content').classList.toggle('expanded');
        });
    </script>
    @stack('scripts')
</body>
</html>
