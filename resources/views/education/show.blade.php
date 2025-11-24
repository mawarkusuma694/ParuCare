@extends('layouts.app')

@section('title', $educationContent->title)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('education.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Edukasi</span>
        </a>

        <div class="bg-white shadow rounded-lg p-6">
            <span class="text-xs font-semibold text-blue-600 uppercase">{{ $educationContent->category }}</span>
            <h1 class="text-3xl font-bold text-gray-900 mt-2 mb-4">{{ $educationContent->title }}</h1>

            @if($educationContent->image_path)
            <img src="{{ asset('storage/' . $educationContent->image_path) }}" alt="{{ $educationContent->title }}" class="w-full h-64 object-cover rounded-lg mb-6">
            @endif

            @if($educationContent->video_url)
            <div class="mb-6">
                <iframe class="w-full h-64 rounded-lg" src="{{ $educationContent->video_url }}" frameborder="0" allowfullscreen></iframe>
            </div>
            @endif

            <div class="prose max-w-none">
                {!! nl2br(e($educationContent->content)) !!}
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500">Dilihat {{ number_format($educationContent->view_count) }} kali</p>
            </div>
        </div>
    </div>
</div>
@endsection

