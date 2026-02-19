<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VPA Executive Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Top Bar -->
    <header class="top-bar">
        <div class="top-bar-left">
            <div class="logo">
                <img src="{{ asset('icons/logo.png') }}" alt="Holy Cross of Davao College" class="logo-img">
                <span>Holy Cross of Davao College</span>
            </div>
            <div class="semester-selector">
                <select id="academic-year" onchange="updateDashboardFilters()">
                    <option value="2025-2026" {{ request('academic_year', '2025-2026') == '2025-2026' ? 'selected' : '' }}>2025-2026</option>
                    <option value="2024-2025" {{ request('academic_year') == '2024-2025' ? 'selected' : '' }}>2024-2025</option>
                    <option value="2023-2024" {{ request('academic_year') == '2023-2024' ? 'selected' : '' }}>2023-2024</option>
                    <option value="2022-2023" {{ request('academic_year') == '2022-2023' ? 'selected' : '' }}>2022-2023</option>
                </select>
                <select id="grading-phase" onchange="updateDashboardFilters()">
                    <option value="midterm" {{ request('grading_phase', 'midterm') == 'midterm' ? 'selected' : '' }}>MIDTERM</option>
                    <option value="final" {{ request('grading_phase') == 'final' ? 'selected' : '' }}>FINAL</option>
                </select>
            </div>
        </div>
        <div class="top-bar-right">
            <div class="user-profile">
                <img src="{{ asset('icons/logo.png') }}" alt="{{ Auth::user()->name }}" class="logo-img">
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 10px;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0.5rem; border-radius: 4px; transition: background-color 0.3s ease;" title="Logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::routeIs('performance') ? 'active' : '' }}">
                        <a href="{{ route('performance') }}" class="nav-link">
                            <i class="fas fa-chart-line"></i>
                            <span>Performance Overview</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::routeIs('course-analysis') ? 'active' : '' }}">
                        <a href="{{ route('course-analysis') }}" class="nav-link">
                            <i class="fas fa-table"></i>
                            <span>Course Analysis</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::routeIs('faculty-analysis') ? 'active' : '' }}">
                        <a href="{{ route('faculty-analysis') }}" class="nav-link">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Faculty Analysis</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::routeIs('reports') ? 'active' : '' }}">
                        <a href="{{ route('reports') }}" class="nav-link">
                            <i class="fas fa-file-alt"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::routeIs('administration') ? 'active' : '' }}">
                        <a href="{{ route('administration') }}" class="nav-link">
                            <i class="fas fa-cog"></i>
                            <span>Administration</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success" style="padding: 1rem; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <p>&copy; 2024 VPA Executive Dashboard. All rights reserved.</p>
            </div>
            <div class="footer-right">
                <a href="#privacy">Privacy Policy</a>
                <a href="#terms">Terms of Service</a>
                <a href="#support">Support</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        function updateDashboardFilters() {
            const academicYear = document.getElementById('academic-year').value;
            const gradingPhase = document.getElementById('grading-phase').value;
            window.location.href = `{{ route('dashboard') }}?academic_year=${academicYear}&grading_phase=${gradingPhase}`;
        }
    </script>
    @yield('scripts')
</body>
</html>
