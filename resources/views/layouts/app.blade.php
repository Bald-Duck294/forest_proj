<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ForestGuard Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        /* This CSS is essential for the responsive sidebar */
        #side-menu {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-text {
            transition: opacity 0.2s ease-in-out;
            white-space: nowrap;
        }

        .menu-collapsed .menu-text {
            opacity: 0;
            pointer-events: none;
        }

        .menu-collapsed #side-menu {
            width: 5rem;
            /* 80px */
        }

        /* Active link style */
        .nav-link.active {
            background-color: #1e462d;
            /* A darker green for active state */
            color: #ffffff;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div id="main-app" class="flex min-h-screen">
        <aside id="side-menu" class="bg-green-900 text-white w-64 shadow-lg z-20 flex-shrink-0 flex flex-col">
            <div class="p-4 flex items-center justify-center space-x-4 h-20 border-b border-green-800">
                <i class="fas fa-tree text-3xl"></i>
                <span class="text-2xl font-bold menu-text">ForestGuard</span>
            </div>

            {{-- Main Navigation Links --}}
            <nav class="mt-4 flex-grow">
                <a href="{{ route('dashboard') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('dashboard*') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-8 text-center text-xl"></i><span
                        class="menu-text">Dashboard</span>
                </a>
                <a href="{{ route('patrolling') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('patrolling*') ? 'active' : '' }}">
                    <i class="fas fa-route w-8 text-center text-xl"></i><span class="menu-text">Patrolling</span>
                </a>
                <a href="{{ route('incidents.index') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('incidents*') ? 'active' : '' }}">
                    <i class="fas fa-triangle-exclamation w-8 text-center text-xl"></i><span
                        class="menu-text">Incidents</span>
                </a>
                <a href="{{ route('assets.index') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('assets*') ? 'active' : '' }}">
                    <i class="fas fa-tree w-8 text-center text-xl"></i><span class="menu-text">Asset Mgmt</span>
                </a>

                <a href="{{ route('projects.index') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('projects*') ? 'active' : '' }}">
                    <i class="fas fa-tasks w-8 text-center text-xl"></i><span class="menu-text">Projects</span>
                </a>
                <a href="{{ route('reports') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 {{ request()->is('reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-8 text-center text-xl"></i><span class="menu-text">Reports</span>
                </a>
            </nav>

            {{-- Bottom Section for Settings & Logout --}}
            <div class="p-4 border-t border-green-800">
                <a href="{{ route('settings') }}"
                    class="nav-link flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-green-800 transition duration-200 mb-2 {{ request()->is('settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog w-8 text-center text-xl"></i><span class="menu-text">Settings</span>
                </a>
                <a href="{{ route('logout') }}"
                    class="flex items-center space-x-4 px-6 py-3 text-gray-300 hover:bg-red-700 rounded-lg transition duration-200">
                    <i class="fas fa-sign-out-alt w-8 text-center text-xl"></i><span class="menu-text">Logout</span>
                </a>
            </div>
        </aside>

        <div id="main-content" class="flex-grow flex flex-col">
            <header class="bg-white shadow-md h-20 flex items-center justify-between px-8 flex-shrink-0">
                <button id="menu-toggle" class="text-gray-600 hover:text-green-700 text-2xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700 font-medium">Welcome, {{ session('user')['name'] ?? 'User' }}</span>
                    <img src="https://placehold.co/40x40/4c956c/FFFFFF?text={{ session('user')['avatar_initial'] ?? 'U' }}"
                        alt="User" class="w-10 h-10 rounded-full">
                </div>
            </header>

            <main class="p-8 flex-grow overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('menu-toggle');
            const body = document.body;

            // This script handles the sidebar toggle.
            menuToggle.addEventListener('click', () => {
                body.classList.toggle('menu-collapsed');
            });
        });
    </script>
    @stack('scripts')

</body>

</html>