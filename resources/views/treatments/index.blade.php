@extends('layouts.app')

@section('title', 'Treatment Dashboard')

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
            <h1 class="text-3xl font-bold text-gray-900">Treatment Dashboard</h1>
            @if(!$treatment)
            <a href="{{ route('treatments.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Mulai Treatment
            </a>
            @endif
        </div>

        @if($treatment)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Status Pengobatan</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Tanggal Mulai</p>
                    <p class="text-lg font-medium">{{ $treatment->start_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Selesai</p>
                    <p class="text-lg font-medium">{{ $treatment->end_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bulan Ke</p>
                    <p class="text-lg font-medium">{{ $treatment->current_month }} / {{ $treatment->total_months }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        @if($treatment->status === 'ongoing') bg-blue-100 text-blue-800
                        @elseif($treatment->status === 'completed') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($treatment->status) }}
                    </span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-6">
                <div class="flex justify-between text-sm text-gray-600 mb-2">
                    <span>Progress Pengobatan</span>
                    <span>{{ round(($treatment->current_month / $treatment->total_months) * 100) }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-blue-600 h-4 rounded-full" style="width: {{ ($treatment->current_month / $treatment->total_months) * 100 }}%"></div>
                </div>
            </div>

            <!-- Update Progress Form -->
            <form action="{{ route('treatments.progress', $treatment) }}" method="POST" class="bg-gray-50 p-4 rounded-lg">
                @csrf
                <h3 class="font-semibold mb-4">Update Progress</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bulan Ke</label>
                        <input type="number" name="current_month" value="{{ $treatment->current_month }}" min="1" max="6" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <textarea name="notes" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ $treatment->notes }}</textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Progress
                </button>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Tanda Bahaya yang Harus Diperhatikan</h2>
            <ul class="list-disc list-inside space-y-2 text-gray-700">
                <li>Batuk berdarah yang tidak berhenti</li>
                <li>Sesak napas yang memberat</li>
                <li>Demam tinggi yang tidak turun</li>
                <li>Nyeri dada yang hebat</li>
                <li>Mual dan muntah terus-menerus</li>
                <li>Gangguan penglihatan atau pendengaran</li>
                <li>Kulit menguning (jaundice)</li>
            </ul>
            <p class="mt-4 text-sm text-red-600">
                <strong>Peringatan:</strong> Jika mengalami tanda-tanda di atas, segera hubungi petugas kesehatan atau kunjungi fasilitas kesehatan terdekat.
            </p>
        </div>
        @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <p class="text-gray-500 mb-4">Belum ada data treatment</p>
            <a href="{{ route('treatments.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Mulai Treatment
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

