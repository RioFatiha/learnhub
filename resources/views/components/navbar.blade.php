<header class="sticky top-0 z-50 pt-4 px-4 sm:px-6 lg:px-8 pointer-events-none">
    <nav class="pointer-events-auto max-w-6xl mx-auto bg-[rgba(217,217,217,0.55)] backdrop-blur-md border border-white/60 rounded-[50px] shadow-[0_4px_20px_rgba(0,53,79,0.08)] transition-all duration-200">
        <!-- Checkbox toggle for CSS-only mobile menu -->
        <input type="checkbox" id="navbar-menu-toggle" class="hidden peer">

        <div class="px-5 sm:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[74px]">
                <!-- Brand Logo -->
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                    <img src="{{ asset('images/figma/navbar-logo.png') }}" alt="Jagoan IT Logo" class="h-10 w-10 sm:h-11 sm:w-11 object-contain group-hover:scale-105 transition-transform duration-200">
                    <span class="text-xl sm:text-2xl font-bold font-heading tracking-tight text-[#00354F]">
                        Jagoan<span class="text-[#007CB1]">IT</span>
                    </span>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center gap-6 lg:gap-8 font-sans font-semibold text-base lg:text-lg text-[#00354F]">
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}#fitur"
                       class="hover:text-[#007CB1] transition-colors duration-200">
                        Fitur
                    </a>
                    <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}"
                       class="hover:text-[#007CB1] transition-colors duration-200 {{ (request()->is('courses*') || request()->routeIs('courses.*')) ? 'text-[#007CB1] underline decoration-2 underline-offset-4' : '' }}">
                        Kursus
                    </a>
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}#faq"
                       class="hover:text-[#007CB1] transition-colors duration-200">
                        FAQ
                    </a>
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}#tentang"
                       class="hover:text-[#007CB1] transition-colors duration-200">
                        Tentang
                    </a>
                </div>

                <!-- Desktop Auth / User Action -->
                <div class="hidden md:flex items-center gap-3 shrink-0">
                    @auth
                        <details class="relative">
                            <summary class="list-none cursor-pointer flex items-center gap-2.5 py-1.5 px-3 rounded-2xl bg-white/85 hover:bg-white border border-[#D6EAFF] shadow-xs transition-all select-none">
                                <div class="w-8 h-8 rounded-xl {{ auth()->user()->isTeacher() ? 'bg-emerald-600' : (auth()->user()->isAdmin() ? 'bg-purple-600' : 'bg-[#00577E]') }} flex items-center justify-center text-white font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="text-left text-xs">
                                    <div class="font-semibold text-[#00354F] truncate max-w-[110px]">{{ auth()->user()->name }}</div>
                                    @if(auth()->user()->isStudent())
                                        <div class="text-[#007CB1] font-bold">{{ auth()->user()->getTotalXp() }} XP • Lv. {{ auth()->user()->getLevel() }}</div>
                                    @elseif(auth()->user()->isTeacher())
                                        <div class="text-emerald-700 font-bold">Pengajar</div>
                                    @else
                                        <div class="text-purple-700 font-bold">Admin</div>
                                    @endif
                                </div>
                                <svg class="w-4 h-4 text-[#00354F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>

                            <div class="absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-[#D6EAFF] shadow-xl py-2 z-50 text-[#001623]">
                                <div class="px-4 py-2 border-b border-[#EBEBED]">
                                    <p class="text-[11px] text-[#767880]">Masuk sebagai</p>
                                    <p class="text-xs font-bold text-[#00354F] truncate">{{ auth()->user()->email }}</p>
                                </div>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Dashboard Admin
                                    </a>
                                @elseif(auth()->user()->isTeacher())
                                    <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Dashboard Pengajar
                                    </a>
                                    <a href="{{ route('teacher.courses.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Kelola Kursus
                                    </a>
                                    <a href="{{ route('teacher.scores.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Nilai Kuis Siswa
                                    </a>
                                @else
                                    <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Dashboard Siswa
                                    </a>
                                    <a href="{{ route('student.courses') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Kursus Saya
                                    </a>
                                    <a href="{{ route('student.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-[#00354F] hover:bg-[#D6EAFF]/50 transition-colors">
                                        Profil Saya
                                    </a>
                                @endif

                                @if(\Illuminate\Support\Facades\Auth::guard('admin')->check() && !auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-1.5 text-xs text-purple-700 font-semibold hover:bg-purple-50 transition-colors">
                                        • Sesi Admin Aktif →
                                    </a>
                                @endif
                                @if(\Illuminate\Support\Facades\Auth::guard('teacher')->check() && !auth()->user()->isTeacher())
                                    <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-2 px-4 py-1.5 text-xs text-emerald-700 font-semibold hover:bg-emerald-50 transition-colors">
                                        • Sesi Pengajar Aktif →
                                    </a>
                                @endif

                                <div class="border-t border-[#EBEBED] my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <input type="hidden" name="guard" value="{{ auth()->user()->role }}">
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left font-medium">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </details>
                    @else
                        <a href="{{ route('register') }}"
                           style="font-family: var(--font-raleway);"
                           class="bg-[#00577E] hover:bg-[#00354F] text-white font-semibold text-[15px] px-5 py-2.5 rounded-[16px] transition-colors shadow-xs">
                            Register
                        </a>
                        <a href="{{ route('login') }}"
                           style="font-family: var(--font-raleway);"
                           class="bg-transparent border-2 border-[#00354F] text-[#1E1E1E] hover:bg-[#D6EAFF] font-semibold text-[15px] px-5 py-2 rounded-[16px] transition-colors">
                            Sign in
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex md:hidden items-center">
                    <label for="navbar-menu-toggle" class="p-2 rounded-full text-[#00354F] hover:bg-white/60 cursor-pointer" aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden peer-checked:block md:hidden border-t border-white/50 bg-white/95 backdrop-blur-xl rounded-b-[32px] px-5 pt-3 pb-5 space-y-3 text-[#00354F]">
            <div class="space-y-1 font-semibold">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}#fitur" class="block px-3 py-2 rounded-xl hover:bg-[#D6EAFF]/50">Fitur</a>
                <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="block px-3 py-2 rounded-xl hover:bg-[#D6EAFF]/50">Kursus</a>
                <a href="{{ Route::has('home') ? route('home') : url('/') }}#faq" class="block px-3 py-2 rounded-xl hover:bg-[#D6EAFF]/50">FAQ</a>
                <a href="{{ Route::has('home') ? route('home') : url('/') }}#tentang" class="block px-3 py-2 rounded-xl hover:bg-[#D6EAFF]/50">Tentang</a>
            </div>

            <div class="pt-3 border-t border-[#EBEBED]">
                @auth
                    <div class="px-3 py-2 mb-2 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF]">
                        <div class="text-sm font-bold text-[#00354F]">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-[#53555B]">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="space-y-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-medium hover:bg-[#D6EAFF]/50">Dashboard Admin</a>
                        @elseif(auth()->user()->isTeacher())
                            <a href="{{ route('teacher.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-medium hover:bg-[#D6EAFF]/50">Dashboard Pengajar</a>
                        @else
                            <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-medium hover:bg-[#D6EAFF]/50">Dashboard Siswa</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <input type="hidden" name="guard" value="{{ auth()->user()->role }}">
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <a href="{{ route('register') }}" class="bg-[#00577E] text-white text-center text-sm font-semibold py-2.5 rounded-xl">Register</a>
                        <a href="{{ route('login') }}" class="border-2 border-[#00354F] text-[#1E1E1E] text-center text-sm font-semibold py-2.5 rounded-xl">Sign in</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
