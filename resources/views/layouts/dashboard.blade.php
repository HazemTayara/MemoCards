<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Dashboard | Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333333;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar - 10% purple - Fixed position */
        .sidebar {
            width: 200px;
            background: #6a4cff;
            padding: 20px;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            /* Allow scrolling if content is too long */
            z-index: 1000;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid white;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            color: white;
            text-decoration: none;
            margin: 2px 0;
            border-radius: 5px;
            transition: all 0.2s ease;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-nav a.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: bold;
            border-left: 3px solid white;
        }

        /* Dropdown Styles */
        .sidebar-dropdown-container {
            position: relative;

        }

        .sidebar-dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            color: white;
            text-decoration: none;
            margin: 2px 0px;
            border-radius: 5px;
            cursor: pointer;
        }

        .sidebar-dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-dropdown-toggle.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: bold;
            border-left: 3px solid white;
        }

        .dropdown-arrow {
            font-size: 12px;
            transition: transform 0.3s;
        }

        .show .dropdown-arrow {
            transform: rotate(180deg);
        }

        .sidebar-dropdown {
            background: #7d5fff;
            border-radius: 5px 5px 5px 5px;
            padding: 0;
            margin: 0;
            width: 100%;
            display: none;
            justify-self: end;
        }

        .sidebar-dropdown.show {
            display: block;
        }

        .sidebar-dropdown a {
            padding: 8px 15px 8px 35px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-dropdown a.active {
            font-weight: bold;
            background: rgba(255, 255, 255, 0.3);
            border-left: 3px solid white;
            padding-left: 32px;
        }

        /* Main Content - Offset for fixed sidebar */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 200px;
            /* Same as sidebar width */
            width: calc(100% - 200px);
            /* Calculate remaining width */
        }

        /* Top Bar - 20% light purple */
        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 15px 25px;
            background: #f0ebff;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Content Area - Scrollable */
        .content-area {
            padding: 25px;
            flex: 1;
            background: white;
            overflow-y: auto;
            /* Enable scrolling for content */
            min-height: calc(100vh - 60px);
            /* Viewport height minus topbar */
        }

        /* Rest of your existing styles... */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #6a4cff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0ebff;
        }

        .logout-btn {
            background: #6a4cff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #5a3ce0;
        }

        /* Dashboard Widgets */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #6a4cff;
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }

        .stat-card p {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .stat-card .change {
            font-size: 12px;
            margin-top: 5px;
            color: #4CAF50;
        }

        .change.negative {
            color: #F44336;
        }

        /* Recent Activity */
        .activity-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .activity-container h2 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .activity-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 30px;
            height: 30px;
            background: #f0ebff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #6a4cff;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .action-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            transition: transform 0.2s;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .action-card i {
            font-size: 24px;
            color: #6a4cff;
            margin-bottom: 10px;
            display: block;
        }

        /* Responsive */
        @media (max-width: 1024px) {

            .stats-container,
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {

            .stats-container,
            .quick-actions {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 160px;
                padding: 10px;
            }

            .main-content {
                margin-left: 160px;
                width: calc(100% - 160px);
            }

            .sidebar-nav a {
                padding: 8px;
                font-size: 14px;
            }

            .sidebar-dropdown a {
                padding: 6px 10px 6px 30px;
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            /* You might want to add a hamburger menu toggle for mobile */
        }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar - Fixed position -->
        <div class="sidebar">
            <div class="sidebar-title">MemoCards</div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Home
                </a>
                @if (Auth::user()->role === 'super-admin')
                    <a href="{{ route('admins') }}" class="{{ request()->routeIs('admin*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i> Admins
                    </a>
                @endif
                <a href="{{ route('users') }}" class="{{ request()->routeIs('user*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="{{ route('languages') }}" class="{{ request()->routeIs('language*') ? 'active' : '' }}">
                    <i class="fas fa-globe"></i> Languages
                </a>

                <!-- Resources Dropdown -->
                <div
                    class="sidebar-dropdown-container {{ request()->routeIs('video*', 'deck*', 'article*') ? 'active' : '' }}">
                    <a href="#"
                        class="sidebar-dropdown-toggle {{ request()->routeIs('video*', 'deck*', 'article*') ? 'active' : '' }}"
                        onclick="toggleDropdown(event, this)">
                        <span style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-box-open"></i> Materials
                        </span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="sidebar-dropdown {{ request()->routeIs('video*', 'deck*', 'article*') ? 'show' : '' }}"
                        id="resourcesDropdown">
                        <a href="{{ route('videos') }}" class="{{ request()->routeIs('video*') ? 'active' : '' }}">
                            <i class="fas fa-video"></i> Videos
                        </a>
                        <a href="{{ route('decks') }}" class="{{ request()->routeIs('deck*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i> Decks
                        </a>
                        <a href="{{ route('articles') }}" class="{{ request()->routeIs('article*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper"></i> Articles
                        </a>
                    </div>
                </div>

                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> Profile
                </a>
                
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar - Sticky position -->
            <div class="top-bar">
                <div class="user-info">
                    @if (is_null(Auth::user()->photo))
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @else
                        <img src="{{asset('storage/' . Auth::user()->photo)}}" alt="Profile Photo" class="profile-avatar"
                            id="profilePhotoPreview">
                    @endif
                    <div>
                        <div>{{ Auth::user()->name }}</div>
                        <div style="font-size: 12px; color: #666;">{{ Auth::user()->role }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>

            <!-- Content Area - Scrollable -->
            <div class="content-area">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle dropdown manually
        function toggleDropdown(event, element) {
            event.preventDefault();
            const dropdown = element.nextElementSibling;
            const container = element.closest('.sidebar-dropdown-container');

            // Close all other dropdowns first
            document.querySelectorAll('.sidebar-dropdown').forEach(d => {
                if (d !== dropdown) d.classList.remove('show');
            });

            // Toggle current dropdown
            dropdown.classList.toggle('show');

            // Update active state
            if (dropdown.classList.contains('show')) {
                container.classList.add('active');
            } else {
                container.classList.remove('active');
            }
        }

        // Modified click handler for dropdown items
        document.querySelectorAll('.sidebar-dropdown a').forEach(item => {
            item.addEventListener('click', function (e) {
                if (!this.classList.contains('sidebar-dropdown-toggle')) {
                    // Prevent default only if it's not the main toggle
                    e.preventDefault();

                    // Get the dropdown container
                    const dropdown = this.closest('.sidebar-dropdown');
                    const container = this.closest('.sidebar-dropdown-container');

                    // Remove active class from all items in this dropdown
                    dropdown.querySelectorAll('a').forEach(a => {
                        a.classList.remove('active');
                    });

                    // Add active class to clicked item
                    this.classList.add('active');

                    // Keep dropdown open
                    dropdown.classList.add('show');
                    container.classList.add('active');

                    // Navigate to the link (after UI updates)
                    setTimeout(() => {
                        window.location.href = this.getAttribute('href');
                    }, 100);
                }
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.sidebar-dropdown-container')) {
                document.querySelectorAll('.sidebar-dropdown').forEach(d => {
                    d.classList.remove('show');
                });
            }
        });

        // Mobile menu toggle (optional)
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
    @yield('scripts')
</body>

</html>