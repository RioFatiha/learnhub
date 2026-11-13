@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('header_title', 'Manajemen Kategori')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-white">Daftar Kategori Kursus</h2>
            <p class="text-xs text-dark-400 mt-1">Kelola kategori utama kursus LearnHub (Software Development & Computer Networking).</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary text-xs">
            + Tambah Kategori
        </a>
    </div>

    <div class="rounded-2xl bg-dark-900 border border-dark-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-dark-300">
                <thead class="bg-dark-800 text-xs text-dark-400 uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Jumlah Kursus</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-800">
                    @forelse($categories as $category)
                        <tr class="hover:bg-dark-800/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-dark-400">
                                {{ $category->slug }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-dark-800 text-primary-400 border border-dark-700">
                                    {{ $category->courses_count }} kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-dark-400 max-w-xs truncate">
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
                            <td colspan="5" class="px-6 py-8 text-center text-dark-400">
                                Belum ada kategori yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-dark-800">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
