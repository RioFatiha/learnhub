<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Siswa - LearnHub')</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-dark-950 text-white min-h-screen font-sans antialiased selection:bg-primary-600 selection:text-white">
    <!-- CSS-Only Mobile Sidebar Toggle -->
    <input type="checkbox" id="student-sidebar-toggle" class="hidden peer/sidebar">

    <!-- Mobile Backdrop Overlay -->
    <label for="student-sidebar-toggle" class="fixed inset-0 bg-dark-950/80 backdrop-blur-xs z-40 hidden peer-checked/sidebar:block lg:peer-checked/sidebar:hidden cursor-pointer transition-opacity"></label>

    <div class="flex min-h-screen">
        <!-- Sidebar Container -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-dark-900 border-r border-dark-800 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 peer-checked/sidebar:translate-x-0 flex flex-col flex-shrink-0">
            @include('components.sidebar-student')
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-dark-900 border-b border-dark-800 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <label for="student-sidebar-toggle" class="lg:hidden p-2 rounded-lg text-dark-300 hover:text-white hover:bg-dark-800 cursor-pointer focus:outline-hidden" aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <div>
                        <h1 class="text-lg font-semibold text-white font-heading truncate">
                            @yield('header_title', 'Area Siswa')
                        </h1>
                    </div>
                </div>

                <!-- Top Bar Right: XP, Level, User Profile -->
                <div class="flex items-center gap-3 sm:gap-5">
                    @auth
                        <!-- XP & Level Display -->
                        <div class="flex items-center gap-2 bg-dark-800 border border-dark-700 rounded-full py-1 px-3 sm:px-4">
                            <span class="flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-accent-400">
                                <svg class="w-4 h-4 text-accent-400 fill-accent-400" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span>{{ number_format(auth()->user()->getTotalXp()) }} XP</span>
                            </span>
                            <span class="text-dark-600">|</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-purple-900 text-purple-200 border border-purple-700">
                                Lv. {{ auth()->user()->getLevel() }}
                            </span>
                        </div>

                        <!-- User Profile Info -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-primary-600 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-white truncate max-w-[120px] lg:max-w-[180px]">
                                    {{ auth()->user()->name ?? 'Siswa' }}
                                </div>
                                <div class="text-xs text-dark-400">Pelajar</div>
                            </div>
                        </div>
                    @else
                        <!-- Guest fallback if accessed without auth -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-sm text-primary-400 hover:text-primary-300 font-medium">Masuk</a>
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
