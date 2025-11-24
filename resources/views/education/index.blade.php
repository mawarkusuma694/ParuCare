@extends('layouts.app')

@section('title', 'Edukasi TBC')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Dashboard</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edukasi TBC</h1>

        <div class="mb-6">
            <div class="flex space-x-2">
                <a href="{{ route('education.index') }}" class="px-4 py-2 {{ !$category ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md">
                    Semua
                </a>
                <a href="{{ route('education.index', ['category' => 'penularan']) }}" class="px-4 py-2 {{ $category === 'penularan' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md">
                    Penularan
                </a>
                <a href="{{ route('education.index', ['category' => 'pencegahan']) }}" class="px-4 py-2 {{ $category === 'pencegahan' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md">
                    Pencegahan
                </a>
                <a href="{{ route('education.index', ['category' => 'mitos_fakta']) }}" class="px-4 py-2 {{ $category === 'mitos_fakta' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md">
                    Mitos & Fakta
                </a>
                <a href="{{ route('education.index', ['category' => 'etika_batuk']) }}" class="px-4 py-2 {{ $category === 'etika_batuk' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md">
                    Etika Batuk
                </a>
            </div>
        </div>

        @if($contents->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($contents as $content)
            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                @if($content->image_path)
                <img src="{{ asset('storage/' . $content->image_path) }}" alt="{{ $content->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <span class="text-xs font-semibold text-blue-600 uppercase">{{ $content->category }}</span>
                    <h3 class="mt-2 text-xl font-semibold text-gray-900">{{ $content->title }}</h3>
                    <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ Str::limit(strip_tags($content->content), 100) }}</p>
                    <div class="mt-4">
                        <a href="{{ route('education.show', $content) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                            Baca selengkapnya →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $contents->links() }}
        </div>
        @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <p class="text-gray-500">Belum ada konten edukasi</p>
        </div>
        @endif
    </div>
</div>
@endsection

