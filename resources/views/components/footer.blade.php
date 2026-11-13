<footer class="bg-dark-900 border-t border-dark-800 text-dark-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">
            <!-- Brand Column (2 cols wide on desktop) -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="inline-flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-primary-600 flex items-center justify-center shadow-lg shadow-primary-600/25">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold font-heading tracking-tight text-white">
                        Learn<span class="text-primary-500">Hub</span>
                    </span>
                </a>
                <p class="text-sm text-dark-400 leading-relaxed max-w-sm">
                    Platform belajar teknologi terpadu dengan sistem gamifikasi XP & Level yang bikin perjalanan belajarmu lebih seru, terarah, dan bersertifikasi industri.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-800 hover:bg-primary-600 text-dark-400 hover:text-white flex items-center justify-center transition-colors duration-200" aria-label="Github">
                        <svg class="w-4 h-4 fill-currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-800 hover:bg-primary-600 text-dark-400 hover:text-white flex items-center justify-center transition-colors duration-200" aria-label="LinkedIn">
                        <svg class="w-4 h-4 fill-currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-800 hover:bg-primary-600 text-dark-400 hover:text-white flex items-center justify-center transition-colors duration-200" aria-label="Twitter">
                        <svg class="w-4 h-4 fill-currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="space-y-4">
                <h3 class="text-white font-semibold font-heading text-sm uppercase tracking-wider">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="hover:text-primary-400 transition-colors">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="hover:text-primary-400 transition-colors">Jelajahi Kursus</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-primary-400 transition-colors">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-primary-400 transition-colors">FAQ & Bantuan</a>
                    </li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="space-y-4">
                <h3 class="text-white font-semibold font-heading text-sm uppercase tracking-wider">Kategori Populer</h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index', ['category' => 'web-development']) : url('/courses') }}" class="hover:text-primary-400 transition-colors">Web Development</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index', ['category' => 'mobile-development']) : url('/courses') }}" class="hover:text-primary-400 transition-colors">Mobile Apps</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index', ['category' => 'ui-ux-design']) : url('/courses') }}" class="hover:text-primary-400 transition-colors">UI/UX Design</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index', ['category' => 'data-science']) : url('/courses') }}" class="hover:text-primary-400 transition-colors">Data Science & AI</a>
                    </li>
                </ul>
            </div>

            <!-- Contact Placeholder -->
            <div class="space-y-4">
                <h3 class="text-white font-semibold font-heading text-sm uppercase tracking-wider">Kontak Kami</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-primary-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>support@learnhub.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-primary-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-primary-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Jakarta Selatan, DKI Jakarta, Indonesia</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="mt-12 pt-8 border-t border-dark-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-dark-500">
            <p>&copy; 2024 LearnHub. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-dark-300 transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-dark-300 transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-dark-300 transition-colors">Peta Situs</a>
            </div>
        </div>
    </div>
</footer>
