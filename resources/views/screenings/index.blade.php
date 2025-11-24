@extends('layouts.app')

@section('title', 'Riwayat Screening')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Dashboard</span>
        </a>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Riwayat Cek Gejala</h1>
            <a href="{{ route('screenings.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Cek Gejala Baru
            </a>
        </div>

        @if($screenings->count() > 0)
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                @foreach($screenings as $screening)
                <li>
                    <a href="{{ route('screenings.show', $screening) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($screening->risk_level === 'tinggi') bg-red-100 text-red-800
                                        @elseif($screening->risk_level === 'sedang') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800
                                        @endif">
                                        {{ ucfirst($screening->risk_level) }}
                                    </span>
                                    <p class="ml-4 text-sm text-gray-500">
                                        {{ $screening->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="ml-2 flex-shrink-0 flex">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-4">
            {{ $screenings->links() }}
        </div>
        @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <p class="text-gray-500 mb-4">Belum ada riwayat screening</p>
            <a href="{{ route('screenings.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Cek Gejala Sekarang
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

