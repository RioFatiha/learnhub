@extends('layouts.admin')

@section('title', 'Manajemen Sertifikat')
@section('header_title', 'Manajemen Sertifikat')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-white">Daftar Sertifikat Terbit</h2>
            <p class="text-xs text-dark-400 mt-1">Sertifikat diterbitkan secara manual oleh admin setelah memverifikasi kelayakan belajar siswa.</p>
        </div>
        <a href="{{ route('admin.certificates.create') }}" class="btn-primary text-xs">
            + Terbitkan Sertifikat Baru
        </a>
    </div>

    {{-- Certificates Table --}}
    <div class="rounded-2xl bg-dark-900 border border-dark-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-dark-300">
                <thead class="bg-dark-800 text-xs text-dark-400 uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">No. Sertifikat</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kursus</th>
                        <th class="px-6 py-4">Diterbitkan Oleh</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-800">
                    @forelse($certificates as $cert)
                        <tr class="hover:bg-dark-800/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-accent-400 text-xs">
                                {{ $cert->certificate_number }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-white text-xs">{{ $cert->enrollment->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-dark-400">{{ $cert->enrollment->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-white">
                                {{ $cert->enrollment->course->title ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-dark-400">
                                {{ $cert->issuer->name ?? 'Admin' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-dark-400">
                                {{ $cert->issued_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    {{ $cert->status === 'issued' ? 'bg-emerald-900 text-emerald-200 border border-emerald-700' : 'bg-red-900 text-red-200 border border-red-700' }}">
                                    {{ $cert->status === 'issued' ? 'Diterbitkan' : 'Dicabut' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ asset('storage/' . $cert->file_path) }}" target="_blank" class="btn-secondary text-xs px-2.5 py-1">
                                        Lihat PDF ↗
                                    </a>
                                    <form method="POST" action="{{ route('admin.certificates.toggle', $cert->id) }}">
                                        @csrf
                                        <button type="submit" class="btn-secondary text-xs px-2.5 py-1 text-amber-300">
                                            {{ $cert->status === 'issued' ? 'Cabut' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.certificates.destroy', $cert->id) }}" onsubmit="return confirm('Hapus sertifikat ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger text-xs px-2 py-1">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-dark-400 text-xs">
                                Belum ada sertifikat yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certificates->hasPages())
            <div class="p-4 border-t border-dark-800">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
