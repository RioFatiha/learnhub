@extends('layouts.admin')

@section('title', 'Terbitkan Sertifikat Baru')
@section('header_title', 'Terbitkan Sertifikat')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h2 class="text-xl font-bold font-heading text-[#001623] mb-2">Penerbitan Sertifikat Kelulusan</h2>
        <p class="text-xs text-[#333438] mb-6">Pilih siswa yang telah menyelesaikan kursus, tentukan nomor sertifikat resmi, dan unggah berkas PDF sertifikat.</p>

        <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="enrollment_id" class="block text-sm font-semibold text-[#001623] mb-1">Pilih Siswa & Kursus</label>
                <select id="enrollment_id" name="enrollment_id" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                    <option value="">Pilih Siswa yang Terdaftar...</option>
                    @foreach($enrollments as $enr)
                        <option value="{{ $enr->id }}" {{ old('enrollment_id') == $enr->id ? 'selected' : '' }}>
                            {{ $enr->user->name }} — {{ $enr->course->title }} (Daftar: {{ $enr->enrolled_at->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                @error('enrollment_id')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="certificate_number" class="block text-sm font-semibold text-[#001623] mb-1">Nomor Registrasi Sertifikat</label>
                <input type="text" id="certificate_number" name="certificate_number" value="{{ old('certificate_number', $suggestedNumber) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] font-mono text-xs focus:border-primary-500">
                @error('certificate_number')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="certificate_file" class="block text-sm font-semibold text-[#001623] mb-1">File Berkas Sertifikat (PDF)</label>
                <input type="file" id="certificate_file" name="certificate_file" accept=".pdf,application/pdf" required
                    class="w-full text-xs text-[#333438] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-600 file:text-white file:font-semibold file:cursor-pointer hover:file:bg-primary-700">
                <p class="text-[11px] text-[#333438] mt-1">Harus berupa file dokumen .PDF, ukuran maksimal 5MB.</p>
                @error('certificate_file')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('admin.certificates.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary">
                    Terbitkan Sertifikat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
