<div class="flex flex-col h-full select-none bg-dark-900">
    <!-- Sidebar Header / Admin Logo -->
    <div class="h-16 sm:h-20 flex items-center justify-between px-6 border-b border-dark-800">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-purple-600 flex items-center justify-center group-hover:bg-purple-500 transition-colors">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold font-heading text-white tracking-tight">
                    Learn<span class="text-purple-400">Admin</span>
                </span>
            </div>
        </a>

        <!-- Mobile close button -->
        <label for="admin-sidebar-toggle" class="lg:hidden p-1.5 rounded-lg text-dark-400 hover:text-white hover:bg-dark-800 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 py-6 px-3 space-y-1.5 overflow-y-auto">
        <div class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-dark-400 uppercase font-heading">
            Manajemen Utama
        </div>

        @php
            $isDashboard = request()->routeIs('admin.dashboard*');
            $isCategories = request()->routeIs('admin.categories*');
            $isCourses = request()->routeIs('admin.courses*') || request()->routeIs('admin.chapters*') || request()->routeIs('admin.lessons*');
            $isTransactions = request()->routeIs('admin.transactions*');
            $isStudents = request()->routeIs('admin.students*');
            $isCertificates = request()->routeIs('admin.certificates*');
            $isReviews = request()->routeIs('admin.reviews*');
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isDashboard ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isDashboard ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>

        <!-- Kategori -->
        <a href="{{ route('admin.categories.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCategories ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isCategories ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span class="text-sm">Kategori</span>
        </a>

        <!-- Kursus -->
        <a href="{{ route('admin.courses.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCourses ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isCourses ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="text-sm">Kursus</span>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('admin.transactions.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isTransactions ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isTransactions ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="text-sm">Transaksi</span>
        </a>

        <!-- Siswa -->
        <a href="{{ route('admin.students.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isStudents ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isStudents ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="text-sm">Siswa</span>
        </a>

        <!-- Sertifikat -->
        <a href="{{ route('admin.certificates.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isCertificates ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isCertificates ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <span class="text-sm">Sertifikat</span>
        </a>

        <!-- Ulasan -->
        <a href="{{ route('admin.reviews.index') }}"
           class="menu-link flex items-center gap-3 px-3 py-2.5 rounded-r-xl {{ $isReviews ? 'border-l-4 border-purple-500 bg-purple-900 text-white font-semibold' : 'border-l-4 border-transparent text-dark-300 hover:text-white hover:bg-dark-800 font-medium' }}">
            <svg class="w-5 h-5 {{ $isReviews ? 'text-purple-400' : 'text-dark-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
            <span class="text-sm">Ulasan</span>
        </a>
    </div>

    <!-- Bottom Section: Back to Public & Logout -->
    <div class="p-4 border-t border-dark-800 space-y-3">
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-lg bg-dark-800 hover:bg-dark-700 text-xs font-semibold text-white transition-colors">
            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span>Lihat Web Publik</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg text-sm text-red-400 hover:bg-red-950/60 border border-transparent hover:border-red-800 transition-all font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
    </div>
</div>
