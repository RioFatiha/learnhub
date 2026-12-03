<div class="flex flex-col h-full select-none bg-[#FDFDFD]">
    <!-- Sidebar Header / Admin Logo -->
    <div class="h-16 sm:h-20 flex items-center justify-between px-6 border-b border-[#D6EAFF]">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-[#00354F] flex items-center justify-center group-hover:bg-[#007CB1] transition-colors shadow-sm">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold font-heading text-[#001623] tracking-tight">
                    Jagoan<span class="text-[#007CB1]"> Admin</span>
                </span>
            </div>
        </a>

        <!-- Mobile close button -->
        <label for="admin-sidebar-toggle" class="lg:hidden p-1.5 rounded-lg text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 py-6 px-3 space-y-1.5 overflow-y-auto">
        <div class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-[#333438] uppercase font-heading">
            Manajemen Administrator
        </div>

        @php
            $isDashboard = request()->routeIs('admin.dashboard*');
            $isTransactions = request()->routeIs('admin.transactions*');
            $isCertificates = request()->routeIs('admin.certificates*');
            $isStudents = request()->routeIs('admin.students*');
            $isTeachers = request()->routeIs('admin.teachers*');
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isDashboard ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isDashboard ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>

        <!-- Transaksi (Kelola Pembayaran) -->
        <a href="{{ route('admin.transactions.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isTransactions ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isTransactions ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="text-sm">Kelola Pembayaran</span>
        </a>

        <!-- Sertifikat -->
        <a href="{{ route('admin.certificates.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCertificates ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isCertificates ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <span class="text-sm">Kelola Sertifikat</span>
        </a>

        <!-- Siswa (Lihat Data Murid) -->
        <a href="{{ route('admin.students.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isStudents ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isStudents ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="text-sm">Data Siswa</span>
        </a>

        <!-- Kelola Pengajar (Akun & Password Teacher) -->
        <a href="{{ route('admin.teachers.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isTeachers ? 'border-l-4 border-[#007CB1] bg-[#D6EAFF]/55 text-[#00354F] font-semibold' : 'border-l-4 border-transparent text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF] font-medium' }}">
            <svg class="w-5 h-5 {{ $isTeachers ? 'text-[#007CB1]' : 'text-[#333438]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
            <span class="text-sm">Kelola Pengajar</span>
        </a>
    </div>

    <!-- Sidebar Footer / User Profile & Actions -->
    <div class="p-4 border-t border-[#D6EAFF] bg-[#F0F7FF]/40">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-full bg-[#00354F] flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-[#001623] truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-[10px] text-[#333438] truncate">{{ auth()->user()->email ?? 'admin@jagoanit.com' }}</p>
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
                <input type="hidden" name="guard" value="admin">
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
