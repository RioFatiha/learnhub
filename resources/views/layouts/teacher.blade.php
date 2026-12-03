<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Teacher Panel - Jagoan IT')</title>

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
    <input type="checkbox" id="teacher-sidebar-toggle" class="hidden peer/sidebar">

    <!-- Mobile Backdrop Overlay -->
    <label for="teacher-sidebar-toggle" class="fixed inset-0 bg-[#001623]/40 backdrop-blur-xs z-40 hidden peer-checked/sidebar:block lg:peer-checked/sidebar:hidden cursor-pointer transition-opacity"></label>

    <div class="flex min-h-screen">
        <!-- Sidebar Container -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-[#FDFDFD] border-r border-[#D6EAFF] transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 peer-checked/sidebar:translate-x-0 flex flex-col flex-shrink-0 shadow-sm">
            @include('components.sidebar-teacher')
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-[#D6EAFF] px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <label for="teacher-sidebar-toggle" class="lg:hidden p-2 rounded-lg text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] cursor-pointer focus:outline-hidden" aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <div>
                        <h1 class="text-lg font-bold text-[#001623] font-heading truncate">
                            @yield('header_title', 'Panel Pengajar')
                        </h1>
                    </div>
                </div>

                <!-- Top Bar Right: Teacher Profile & Badge -->
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Pengajar (Teacher)
                    </span>

                    @auth
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#007CB1] flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-semibold text-[#001623] truncate max-w-[140px]">
                                    {{ auth()->user()->name ?? 'Teacher' }}
                                </div>
                                <div class="text-xs text-[#333438]">Instruktur Resmi</div>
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

            @if(session('error'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <x-alert type="error" :message="session('error')" />
                </div>
            @endif

            @if($errors->any())
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <p class="font-semibold mb-1">Terjadi kesalahan pada input data:</p>
                        <ul class="list-disc list-inside text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Main Page Content -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-[#D6EAFF] px-4 sm:px-6 lg:px-8 py-4 text-center sm:flex sm:justify-between sm:items-center text-xs text-[#333438]">
                <p>&copy; {{ date('Y') }} Jagoan IT. Platform Belajar Coding Online.</p>
                <p class="mt-1 sm:mt-0">Panel Pengajar Terintegrasi</p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
