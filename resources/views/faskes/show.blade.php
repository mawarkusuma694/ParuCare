@extends('layouts.app')

@section('title', $faskes->name)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('faskes.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Daftar Faskes</span>
        </a>

        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $faskes->name }}</h1>
            <p class="text-gray-500 mb-6">{{ ucfirst(str_replace('_', ' ', $faskes->type)) }}</p>

            <div class="space-y-4">
                <div>
                    <h3 class="font-semibold text-gray-900">Alamat</h3>
                    <p class="text-gray-700">{{ $faskes->address }}</p>
                </div>

                @if($faskes->phone)
                <div>
                    <h3 class="font-semibold text-gray-900">Telepon</h3>
                    <p class="text-gray-700">{{ $faskes->phone }}</p>
                </div>
                @endif

                @if($faskes->email)
                <div>
                    <h3 class="font-semibold text-gray-900">Email</h3>
                    <p class="text-gray-700">{{ $faskes->email }}</p>
                </div>
                @endif

                @if($faskes->opening_hours)
                <div>
                    <h3 class="font-semibold text-gray-900">Jam Buka</h3>
                    <p class="text-gray-700">{{ $faskes->opening_hours }}</p>
                </div>
                @endif

                @if($faskes->services)
                <div>
                    <h3 class="font-semibold text-gray-900">Layanan</h3>
                    <p class="text-gray-700">{{ $faskes->services }}</p>
                </div>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Fasilitas</h3>
                    <div class="flex space-x-2">
                        @if($faskes->has_sputum_test)
                        <span class="px-3 py-1 text-sm bg-green-100 text-green-800 rounded">Pemeriksaan Dahak</span>
                        @endif
                        @if($faskes->has_xray)
                        <span class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">Rontgen</span>
                        @endif
                    </div>
                </div>

                @if($faskes->latitude && $faskes->longitude)
                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Lokasi</h3>
                    <p class="text-sm text-gray-600">Koordinat: {{ $faskes->latitude }}, {{ $faskes->longitude }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

