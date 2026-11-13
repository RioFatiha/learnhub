@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('header_title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800">
        <h2 class="text-xl font-bold font-heading text-white mb-4">Edit Kategori: {{ $category->name }}</h2>

        <form method="POST" action="{{ route('admin.categories.update', $category->slug) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                    class="input-dark w-full bg-dark-800 border-dark-700 text-gray-100 focus:border-primary-500">
                @error('name')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Deskripsi Kategori</label>
                <textarea id="description" name="description" rows="3"
                    class="input-dark w-full bg-dark-800 border-dark-700 text-gray-100 focus:border-primary-500">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-dark-800">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
