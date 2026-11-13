<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - LearnHub')</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-dark-950 text-white min-h-screen font-sans antialiased selection:bg-purple-600 selection:text-white">
    <!-- CSS-Only Mobile Sidebar Toggle -->
    <input type="checkbox" id="admin-sidebar-toggle" class="hidden peer/sidebar">

    <!-- Mobile Backdrop Overlay -->
    <label for="admin-sidebar-toggle" class="fixed inset-0 bg-dark-950/80 backdrop-blur-xs z-40 hidden peer-checked/sidebar:block lg:peer-checked/sidebar:hidden cursor-pointer transition-opacity"></label>

    <div class="flex min-h-screen">
        <!-- Sidebar Container -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-dark-900 border-r border-dark-800 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 peer-checked/sidebar:translate-x-0 flex flex-col flex-shrink-0">
            @include('components.sidebar-admin')
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-dark-900 border-b border-dark-800 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <label for="admin-sidebar-toggle" class="lg:hidden p-2 rounded-lg text-dark-300 hover:text-white hover:bg-dark-800 cursor-pointer focus:outline-hidden" aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <div>
                        <h1 class="text-lg font-semibold text-white font-heading truncate">
                            @yield('header_title', 'Admin Dashboard')
                        </h1>
                    </div>
                </div>

                <!-- Top Bar Right: Admin Profile & Badge -->
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-900 text-purple-200 border border-purple-700">
                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-purple-400 animate-pulse"></span>
                        Administrator
                    </span>

                    @auth
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-purple-600 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-white truncate max-w-[140px]">
                                    {{ auth()->user()->name ?? 'Administrator' }}
                                </div>
                                <div class="text-xs text-dark-400">Super Admin</div>
                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <x-alert type="success" :message="session('success')" />
                </div>
            @endif
            @if(session('error') || session('danger'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <x-alert type="danger" :message="session('error') ?? session('danger')" />
                </div>
            @endif
            @if(session('warning'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <x-alert type="warning" :message="session('warning')" />
                </div>
            @endif
            @if(session('info'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <x-alert type="info" :message="session('info')" />
                </div>
            @endif

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
