<div class="flex flex-col h-full select-none bg-[#FDFDFD]">
    <!-- Sidebar Header / Logo -->
    <div class="h-16 sm:h-20 flex items-center justify-between px-6 border-b border-[#D6EAFF]">
        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="flex items-center gap-2.5 group">
            <img src="{{ asset('images/figma/navbar-logo.png') }}" alt="JagoanIT" class="h-8 w-auto">
        </a>

        <!-- Mobile close button -->
        <label for="student-sidebar-toggle" class="lg:hidden p-1.5 rounded-lg text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 py-6 px-3 space-y-1.5 overflow-y-auto">
        <div class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-[#333438] uppercase font-heading">
            Menu Siswa
        </div>

        @php
            $isDashboard = request()->routeIs('student.dashboard') || request()->is('student/dashboard');
            $isCourses = request()->routeIs('student.courses*') || request()->is('student/courses*');
            $isXP = request()->routeIs('student.gamification*') || request()->is('student/gamification*') || request()->is('student/xp*') || request()->routeIs('student.xp*');
            $isCertificates = request()->routeIs('student.certificates*') || request()->is('student/certificates*');
            $isProfile = request()->routeIs('student.profile*') || request()->is('student/profile*');
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('student.dashboard') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isDashboard ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isDashboard ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>

        <!-- Kursus Saya -->
        <a href="{{ route('student.courses') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCourses ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isCourses ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="text-sm">Kursus Saya</span>
        </a>

        <!-- XP & Level -->
        <a href="{{ route('student.gamification') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isXP ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isXP ? 'text-[#ED7634]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
            </svg>
            <span class="text-sm">XP & Level</span>
        </a>

        <!-- Sertifikat -->
        <a href="{{ route('student.certificates') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCertificates ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isCertificates ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <span class="text-sm">Sertifikat</span>
        </a>

        <!-- Profil -->
        <a href="{{ route('student.profile') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isProfile ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isProfile ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="text-sm">Profil</span>
        </a>
    </div>

    <!-- Bottom Section: Jelajahi Kursus Link & Logout -->
    <div class="p-4 border-t border-[#D6EAFF] space-y-3 bg-[#F0F7FF]/40">
        <a href="{{ route('courses.index') }}" class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-white hover:bg-[#D6EAFF]/50 border border-[#D6EAFF] text-xs font-semibold text-[#00354F] transition-colors shadow-xs">
            <svg class="w-4 h-4 text-[#007CB1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span>Katalog Kursus</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <input type="hidden" name="guard" value="student">
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-all font-semibold cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
    </div>
</div>
