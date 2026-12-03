@extends('layouts.teacher')

@section('title', 'Kategori Kursus')
@section('header_title', 'Kategori Kursus')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Kategori Kursus</h2>
            <p class="text-xs text-[#333438] mt-1">Kelola bidang keahlian dan topik kategori untuk mengorganisir kursus Anda.</p>
        </div>
        <a href="{{ route('teacher.categories.create') }}" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
            + Tambah Kategori Baru
        </a>
    </div>

    {{-- Categories Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Jumlah Kursus</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-[#001623]">
                                {{ $cat->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-[#333438]">
                                {{ $cat->slug }}
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438] max-w-xs truncate">
                                {{ $cat->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-[#F0F7FF] text-emerald-600 border border-[#D6EAFF]">
                                    {{ $cat->courses_count }} Kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('teacher.categories.edit', $cat->slug) }}" class="btn-secondary text-xs px-2.5 py-1">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('teacher.categories.destroy', $cat->slug) }}" onsubmit="return confirm('Hapus kategori ini?');">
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
                            <td colspan="5" class="px-6 py-8 text-center text-[#333438]">
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
