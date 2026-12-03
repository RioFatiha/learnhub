<div class="flex flex-col h-full select-none bg-[#FDFDFD]">
    <!-- Sidebar Header / Teacher Logo -->
    <div class="h-16 sm:h-20 flex items-center justify-between px-6 border-b border-[#D6EAFF]">
        <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-[#007CB1] flex items-center justify-center group-hover:bg-[#00577E] transition-colors shadow-sm">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold font-heading text-[#001623] tracking-tight">
                    Jagoan<span class="text-[#007CB1]"> Teacher</span>
                </span>
            </div>
        </a>

        <!-- Mobile close button -->
        <label for="teacher-sidebar-toggle" class="lg:hidden p-1.5 rounded-lg text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 py-6 px-3 space-y-1.5 overflow-y-auto">
        <div class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-[#333438] uppercase font-heading">
            Manajemen Pembelajaran
        </div>

        @php
            $isDashboard = request()->routeIs('teacher.dashboard*');
            $isCourses = request()->routeIs('teacher.courses*') || request()->routeIs('teacher.chapters*') || request()->routeIs('teacher.lessons*');
            $isQuizzes = request()->routeIs('teacher.quizzes*');
            $isCategories = request()->routeIs('teacher.categories*');
            $isScores = request()->routeIs('teacher.scores*');
            $isStudents = request()->routeIs('teacher.students*');
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('teacher.dashboard') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isDashboard ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isDashboard ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>

        <!-- Kelola Kursus & Materi -->
        <a href="{{ route('teacher.courses.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCourses ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isCourses ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="text-sm">Kursus & Materi</span>
        </a>

        <!-- Kategori Kursus -->
        <a href="{{ route('teacher.categories.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCategories ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isCategories ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span class="text-sm">Kategori Kursus</span>
        </a>

        <!-- Nilai & Kuis Siswa -->
        <a href="{{ route('teacher.scores.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isScores ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isScores ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span class="text-sm">Nilai & Kuis Siswa</span>
        </a>

        <!-- Data Siswa Binaan -->
        <a href="{{ route('teacher.students.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isStudents ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isStudents ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="text-sm">Data Siswa</span>
        </a>
    </div>

    <!-- Sidebar Footer / Teacher Profile & Actions -->
    <div class="p-4 border-t border-[#D6EAFF] bg-[#F0F7FF]/40">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-full bg-[#007CB1] flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-[#001623] truncate">{{ auth()->user()->name ?? 'Pengajar' }}</p>
                <p class="text-[10px] text-[#333438] truncate">{{ auth()->user()->email ?? 'teacher@jagoanit.com' }}</p>
            </div>
        </div>

        <div class="space-y-1">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-[#161619] hover:text-[#001623] hover:bg-white transition-colors">
                <svg class="w-4 h-4 text-[#333438]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>Halaman Utama</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <input type="hidden" name="guard" value="teacher">
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-colors text-left font-semibold cursor-pointer">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </div>
</div>
