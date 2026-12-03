<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Siswa - Jagoan IT')</title>

    <!-- Google Fonts: Figma Design System (Bricolage Grotesque, Plus Jakarta Sans, Manrope, Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-[#F0F7FF] text-[#001623] min-h-screen font-sans font-medium antialiased selection:bg-[#007CB1] selection:text-white">
    <!-- CSS-Only Mobile Sidebar Toggle -->
    <input type="checkbox" id="student-sidebar-toggle" class="hidden peer/sidebar">

    <!-- Mobile Backdrop Overlay -->
    <label for="student-sidebar-toggle" class="fixed inset-0 bg-[#001623]/40 backdrop-blur-xs z-40 hidden peer-checked/sidebar:block lg:peer-checked/sidebar:hidden cursor-pointer transition-opacity"></label>

    <div class="flex min-h-screen">
        <!-- Sidebar Container -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-[#FDFDFD] border-r border-[#D6EAFF] transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 peer-checked/sidebar:translate-x-0 flex flex-col flex-shrink-0 shadow-sm">
            @include('components.sidebar-student')
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-[#D6EAFF] px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <label for="student-sidebar-toggle" class="lg:hidden p-2 rounded-lg text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] cursor-pointer focus:outline-hidden" aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <div>
                        <h1 class="text-lg font-bold text-[#001623] font-heading truncate">
                            @yield('header_title', 'Area Siswa')
                        </h1>
                    </div>
                </div>

                <!-- Top Bar Right: XP, Level, User Profile -->
                <div class="flex items-center gap-3 sm:gap-5">
                    @auth
                        <!-- XP & Level Display -->
                        <div class="flex items-center gap-2 bg-[#F0F7FF] border border-[#D6EAFF] rounded-full py-1 px-3 sm:px-4">
                            <span class="flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#ED7634]">
                                <svg class="w-4 h-4 text-[#FFCD0F] fill-[#FFCD0F]" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span>{{ number_format(auth()->user()->getTotalXp()) }} XP</span>
                            </span>
                            <span class="text-[#C2C3C7]">|</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]">
                                Lv. {{ auth()->user()->getLevel() }}
                            </span>
                        </div>

                        <!-- User Profile Info -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#007CB1] flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-semibold text-[#001623] truncate max-w-[120px] lg:max-w-[180px]">
                                    {{ auth()->user()->name ?? 'Siswa' }}
                                </div>
                                <div class="text-xs text-[#333438] font-medium">Pelajar</div>
                            </div>
                        </div>
                    @else
                        <!-- Guest fallback if accessed without auth -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-sm text-[#007CB1] hover:text-[#00577E] font-semibold">Masuk</a>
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
