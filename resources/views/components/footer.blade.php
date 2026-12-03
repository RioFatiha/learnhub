<footer id="tentang" class="bg-white border-t border-[#D6EAFF] text-[#001623] mt-auto">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">
            <!-- Brand Column -->
            <div class="md:col-span-5 space-y-5">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="inline-block">
                    <span style="font-family: var(--font-josefin);" class="text-4xl sm:text-5xl font-bold tracking-tight text-[#007CB1]">
                        JagoanIT
                    </span>
                </a>
                <p style="font-family: var(--font-manrope);" class="text-base text-[#001623] font-medium leading-relaxed max-w-md">
                    Belajar lebih mudah dengan materi terstruktur, video interaktif, kuis evaluasi otomatis, dan sertifikat kelulusan.
                </p>

                <div class="pt-2 space-y-3">
                    <h4 style="font-family: var(--font-manrope);" class="text-base font-bold text-[#001623]">
                        Social Media
                    </h4>
                    <div class="flex items-center gap-3.5">
                        <a href="#" class="w-10 h-10 rounded-full bg-[#D6EAFF] hover:bg-[#7EC7FF] flex items-center justify-center transition-colors" aria-label="Facebook">
                            <img src="{{ asset('images/figma/facebook.svg') }}" alt="Facebook" class="w-5 h-5">
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#D6EAFF] hover:bg-[#7EC7FF] flex items-center justify-center transition-colors" aria-label="Instagram">
                            <img src="{{ asset('images/figma/instagram.svg') }}" alt="Instagram" class="w-5 h-5">
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#D6EAFF] hover:bg-[#7EC7FF] flex items-center justify-center transition-colors" aria-label="WhatsApp">
                            <img src="{{ asset('images/figma/whatsapp.svg') }}" alt="WhatsApp" class="w-5 h-5">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Fitur Column -->
            <div class="md:col-span-3 space-y-4">
                <h3 style="font-family: var(--font-manrope);" class="text-lg font-bold text-[#001623]">Fitur</h3>
                <ul style="font-family: var(--font-manrope);" class="space-y-3 text-base font-medium text-[#001623]">
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="hover:text-[#007CB1] transition-colors">Materi Terstruktur</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="hover:text-[#007CB1] transition-colors">Video Materi</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="hover:text-[#007CB1] transition-colors">Kuis</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('courses.index') ? route('courses.index') : url('/courses') }}" class="hover:text-[#007CB1] transition-colors">Jelajahi Kursus</a>
                    </li>
                </ul>
            </div>

            <!-- Hubungi Kami Column -->
            <div class="md:col-span-4 space-y-4">
                <h3 style="font-family: var(--font-manrope);" class="text-lg font-bold text-[#001623]">Hubungi Kami</h3>
                <ul style="font-family: var(--font-manrope);" class="space-y-3.5 text-base font-medium text-[#001623]">
                    <li class="flex items-center gap-3">
                        <img src="{{ asset('images/figma/call.svg') }}" alt="Telepon" class="w-6 h-6 shrink-0">
                        <span>(+62) 812-3878-9908</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <img src="{{ asset('images/figma/sms.svg') }}" alt="Email" class="w-6 h-6 shrink-0">
                        <span>jagoan.it@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="bg-[#007CB1] py-5 px-4 text-center">
        <p style="font-family: var(--font-manrope);" class="text-sm sm:text-base lg:text-lg font-bold text-white tracking-tight">
            Copyright © {{ date('Y') }} Jagoan IT. All rights reserved.
        </p>
    </div>
</footer>
