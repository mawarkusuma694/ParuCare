@extends('layouts.app')

@section('title', 'Hasil Screening')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('screenings.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Riwayat</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Hasil Cek Gejala</h1>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-4">Level Risiko</h2>
                <div class="inline-block px-4 py-2 rounded-lg text-lg font-bold
                    @if($screening->risk_level === 'tinggi') bg-red-100 text-red-800
                    @elseif($screening->risk_level === 'sedang') bg-yellow-100 text-yellow-800
                    @else bg-green-100 text-green-800
                    @endif">
                    {{ strtoupper($screening->risk_level) }}
                </div>
            </div>

            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-4">Rekomendasi</h2>
                <p class="text-gray-700">{{ $screening->recommendation }}</p>
            </div>

            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-4">Detail Gejala</h2>
                <ul class="space-y-2">
                    <li>Durasi batuk: {{ $screening->cough_duration_days ?? 0 }} hari</li>
                    <li>Demam: {{ $screening->has_fever ? 'Ya' : 'Tidak' }}</li>
                    <li>Keringat malam: {{ $screening->has_night_sweat ? 'Ya' : 'Tidak' }}</li>
                    <li>Penurunan berat badan: {{ $screening->has_weight_loss ? 'Ya' : 'Tidak' }}</li>
                    <li>Nyeri dada: {{ $screening->has_chest_pain ? 'Ya' : 'Tidak' }}</li>
                    <li>Batuk berdarah: {{ $screening->has_bloody_cough ? 'Ya' : 'Tidak' }}</li>
                    <li>Kontak dengan penderita TBC: {{ $screening->has_contact_with_tb ? 'Ya' : 'Tidak' }}</li>
                </ul>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('faskes.index') }}" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Cari Faskes Terdekat
                </a>
                <a href="{{ route('screenings.create') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cek Gejala Lagi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

