@extends('layouts.app')

@section('title', 'Fasilitas Kesehatan')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Dashboard</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Fasilitas Kesehatan Terdekat</h1>

        <div class="mb-6 bg-white shadow rounded-lg p-4">
            <form method="GET" action="{{ route('faskes.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <select name="type" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Semua</option>
                        <option value="puskesmas" {{ request('type') === 'puskesmas' ? 'selected' : '' }}>Puskesmas</option>
                        <option value="klinik" {{ request('type') === 'klinik' ? 'selected' : '' }}>Klinik</option>
                        <option value="rumah_sakit" {{ request('type') === 'rumah_sakit' ? 'selected' : '' }}>Rumah Sakit</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <label class="flex items-center">
                        <input type="checkbox" name="has_sputum_test" value="1" {{ request('has_sputum_test') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-700">Pemeriksaan Dahak</span>
                    </label>
                </div>
                <div class="flex items-end">
                    <label class="flex items-center">
                        <input type="checkbox" name="has_xray" value="1" {{ request('has_xray') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-700">Rontgen</span>
                    </label>
                </div>
                <div>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        @if($faskes->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($faskes as $faske)
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">{{ $faske->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ ucfirst(str_replace('_', ' ', $faske->type)) }}</p>
                    </div>
                    @if($faske->has_sputum_test || $faske->has_xray)
                    <div class="flex space-x-1">
                        @if($faske->has_sputum_test)
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">Dahak</span>
                        @endif
                        @if($faske->has_xray)
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Rontgen</span>
                        @endif
                    </div>
                    @endif
                </div>
                <p class="text-gray-600 mb-4">{{ $faske->address }}</p>
                <div class="space-y-2 text-sm">
                    @if($faske->phone)
                    <p><strong>Telp:</strong> {{ $faske->phone }}</p>
                    @endif
                    @if($faske->opening_hours)
                    <p><strong>Jam Buka:</strong> {{ $faske->opening_hours }}</p>
                    @endif
                </div>
                <div class="mt-4">
                    <a href="{{ route('faskes.show', $faske) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Lihat Detail →
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $faskes->links() }}
        </div>
        @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <p class="text-gray-500">Tidak ada fasilitas kesehatan yang ditemukan</p>
        </div>
        @endif
    </div>
</div>
@endsection

