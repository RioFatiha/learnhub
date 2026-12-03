@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('header_title', 'Manajemen Kategori')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Kategori Kursus</h2>
            <p class="text-xs text-[#333438] mt-1">Kelola kategori utama kursus Jagoan IT (Software Development & Computer Networking).</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary text-xs">
            + Tambah Kategori
        </a>
    </div>

    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Jumlah Kursus</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($categories as $category)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-[#001623]">
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-[#333438]">
                                {{ $category->slug }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F0F7FF] text-[#007CB1] border border-[#D6EAFF]">
                                    {{ $category->courses_count }} kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438] max-w-xs truncate">
                                {{ $category->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->slug) }}" class="btn-secondary text-xs px-2.5 py-1">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->slug) }}" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger text-xs px-2.5 py-1">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-[#333438]">
                                Belum ada kategori yang dibuat.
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
