<nav class="sticky top-0 z-50 bg-dark-950 border-b border-dark-800 transition-all duration-200">
    <!-- Checkbox toggle for CSS-only mobile menu -->
    <input type="checkbox" id="navbar-menu-toggle" class="hidden peer">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            <!-- Brand Logo -->
            <div class="flex items-center gap-8">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-primary-600 flex items-center justify-center shadow-lg shadow-primary-600/25 group-hover:bg-primary-500 group-hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xl sm:text-2xl font-bold font-heading tracking-tight text-white">
                        Learn<span class="text-primary-500">Hub</span>
                    </span>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center gap-1 lg:gap-2">
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ (request()->is('/') || request()->routeIs('home')) ? 'text-primary-400 bg-primary-950/40 font-semibold' : 'text-dark-300 hover:text-white hover:bg-dark-900/60' }}">
                        Beranda
                    </a>
                    <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ (request()->is('courses*') || request()->routeIs('courses.*')) ? 'text-primary-400 bg-primary-950/40 font-semibold' : 'text-dark-300 hover:text-white hover:bg-dark-900/60' }}">
                        Jelajahi Kursus
                    </a>
                </div>
            </div>

            <!-- Desktop Auth / User Action -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <!-- User Dropdown (Pure HTML details/summary) -->
                    <details class="relative">
                        <summary class="list-none cursor-pointer flex items-center gap-3 py-1.5 px-3 rounded-xl bg-dark-900/80 hover:bg-dark-800 border border-dark-800 hover:border-dark-700 transition-all select-none">
                            <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white font-semibold text-xs shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="text-left text-xs">
                                <div class="font-medium text-white truncate max-w-[120px]">{{ auth()->user()->name }}</div>
                                <div class="text-accent-400 font-semibold flex items-center gap-1">
                                    <span>{{ auth()->user()->getTotalXp() }} XP</span>
                                    <span class="text-dark-500">•</span>
                                    <span>Lv. {{ auth()->user()->getLevel() }}</span>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-dark-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>

                        <div class="absolute right-0 mt-2 w-56 rounded-xl bg-dark-900 border border-dark-800 shadow-2xl py-2 z-50">
                            <div class="px-4 py-2 border-b border-dark-800">
                                <p class="text-xs text-dark-400">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->email }}</p>
                            </div>

                            @if(auth()->user()->role === 'admin')
                                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-dark-200 hover:text-white hover:bg-dark-800 transition-colors">
                                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Dashboard Admin
                                </a>
                            @else
                                <a href="{{ Route::has('student.dashboard') ? route('student.dashboard') : url('/student/dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-dark-200 hover:text-white hover:bg-dark-800 transition-colors">
                                    <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Dashboard Siswa
                                </a>
                                <a href="{{ Route::has('student.courses') ? route('student.courses') : url('/student/courses') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-dark-200 hover:text-white hover:bg-dark-800 transition-colors">
                                    <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Kursus Saya
                                </a>
                                <a href="{{ Route::has('student.profile') ? route('student.profile') : url('/student/profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-dark-200 hover:text-white hover:bg-dark-800 transition-colors">
                                    <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profil Saya
                                </a>
                            @endif

                            <div class="border-t border-dark-800 my-1"></div>

                            <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-danger hover:bg-dark-800 transition-colors text-left">
                                    <svg class="w-4 h-4 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="text-sm font-medium text-dark-200 hover:text-white px-4 py-2 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="btn-primary text-sm">
                        Daftar Gratis
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button (CSS Toggle) -->
            <div class="flex md:hidden items-center">
                <label for="navbar-menu-toggle" class="p-2 rounded-lg text-dark-300 hover:text-white hover:bg-dark-900 cursor-pointer focus:outline-hidden" aria-label="Buka menu navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>
            </div>
        </div>
    </div>

    <!-- Mobile Menu (Controlled by hidden checkbox peer) -->
    <div class="hidden peer-checked:block md:hidden border-t border-dark-800 bg-dark-950/95 backdrop-blur-xl px-4 pt-3 pb-6 space-y-3">
        <div class="space-y-1">
            <a href="{{ Route::has('home') ? route('home') : url('/') }}"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ (request()->is('/') || request()->routeIs('home')) ? 'text-primary-400 bg-primary-950/50' : 'text-dark-200 hover:text-white hover:bg-dark-900' }}">
                Beranda
            </a>
            <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ (request()->is('courses*') || request()->routeIs('courses.*')) ? 'text-primary-400 bg-primary-950/50' : 'text-dark-200 hover:text-white hover:bg-dark-900' }}">
                Jelajahi Kursus
            </a>
        </div>

        <div class="pt-4 border-t border-dark-800">
            @auth
                <div class="px-3 py-2 mb-2 flex items-center justify-between bg-dark-900/60 rounded-lg">
                    <div>
                        <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-dark-400">{{ auth()->user()->email }}</div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-accent-500/20 text-accent-400 border border-accent-500/30">
                        {{ auth()->user()->xp ?? 0 }} XP
                    </span>
                </div>

                <div class="space-y-1">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" class="block px-3 py-2 rounded-lg text-sm text-dark-200 hover:text-white hover:bg-dark-900">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ Route::has('student.dashboard') ? route('student.dashboard') : url('/student/dashboard') }}" class="block px-3 py-2 rounded-lg text-sm text-dark-200 hover:text-white hover:bg-dark-900">
                            Dashboard Siswa
                        </a>
                        <a href="{{ Route::has('student.courses') ? route('student.courses') : url('/student/courses') }}" class="block px-3 py-2 rounded-lg text-sm text-dark-200 hover:text-white hover:bg-dark-900">
                            Kursus Saya
                        </a>
                        <a href="{{ Route::has('student.profile') ? route('student.profile') : url('/student/profile') }}" class="block px-3 py-2 rounded-lg text-sm text-dark-200 hover:text-white hover:bg-dark-900">
                            Profil Saya
                        </a>
                    @endif

                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-danger hover:bg-dark-900">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn-secondary text-center text-sm py-2.5">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="btn-primary text-center text-sm py-2.5">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
