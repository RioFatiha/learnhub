@extends('layouts.student')

@section('title', 'Sertifikat Kelulusan - Jagoan IT')
@section('header_title', 'Sertifikat Kelulusan')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold font-heading text-[#001623]">Sertifikat Resmi Anda</h2>
                <p class="text-xs text-[#333438] mt-1">
                    Sertifikat resmi diterbitkan dan diverifikasi langsung oleh instruktur/admin setelah Anda menyelesaikan kursus.
                </p>
            </div>
        </div>

        @if($certificates->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($certificates as $cert)
                    @php
                        $course = $cert->enrollment->course;
                    @endphp
                    <div class="p-6 rounded-2xl bg-[#F0F7FF] border border-[#D6EAFF] space-y-4 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Resmi & Terverifikasi
                                </span>
                                <span class="text-[11px] font-mono text-[#333438]">
                                    {{ $cert->certificate_number }}
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-[#001623]">
                                {{ $course->title ?? 'Kursus' }}
                            </h3>
                            <p class="text-xs text-[#161619] mt-1">
                                Diterbitkan pada: {{ $cert->issued_at->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#D6EAFF] flex items-center justify-between">
                            <span class="text-xs text-[#333438]">Format: Dokumen PDF</span>
                            <a href="{{ route('student.certificates.download', $cert) }}" class="btn-primary text-xs px-4 py-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Unduh Sertifikat
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 border-t border-[#D6EAFF]">
                {{ $certificates->links() }}
            </div>
        @else
            <div class="p-10 text-center rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] text-[#333438]">
                <svg class="w-12 h-12 text-[#333438] mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z" />
                </svg>
                <p class="text-sm font-semibold text-[#001623]">Belum Ada Sertifikat Diterbitkan</p>
                <p class="text-xs text-[#333438] mt-1 max-w-sm mx-auto">
                    Selesaikan semua pelajaran dan kuis kursus Anda. Setelah selesai, admin akan menerbitkan sertifikat kelulusan Anda di sini.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
