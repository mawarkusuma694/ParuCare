@extends('layouts.app')

@section('title', 'Pilih Dokter untuk Konsultasi TBC')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('consultations.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali</span>
        </a>
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pilih Dokter untuk Konsultasi TBC</h1>
            <p class="text-gray-600">Pilih dokter yang tersedia untuk konsultasi tentang TBC</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Panel - Info -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl p-6 border border-blue-200 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Chat Dokter di ParuCare</h2>
                    <p class="text-gray-700 mb-4">
                        Layanan telemedisin yang siap siaga untuk bantu Anda hidup lebih sehat
                    </p>
                    
                    <div class="bg-white rounded-lg p-4 mb-4 shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-sm text-gray-900">Respon Cepat</p>
                                <p class="text-xs text-gray-600">Dokter merespon dalam 1 menit</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-gray-700">Konsultasi langsung dengan dokter spesialis TBC</p>
                        </div>
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-gray-700">Dapatkan saran tentang gejala, pengobatan, dan pencegahan TBC</p>
                        </div>
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-gray-700">Rujukan ke pemeriksaan offline jika diperlukan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - List of Doctors -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Dokter Tersedia</h3>
                        <p class="text-sm text-gray-600 mt-1">Pilih dokter untuk memulai konsultasi tentang TBC</p>
                    </div>

                    <div class="divide-y divide-gray-200 max-h-[600px] overflow-y-auto">
                        @forelse($doctors as $doctor)
                        <form action="{{ route('consultations.store') }}" method="POST" class="p-4 hover:bg-gray-50 transition-colors">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4 flex-1">
                                    <!-- Doctor Photo -->
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full flex items-center justify-center flex-shrink-0">
                                        @if($doctor->photo)
                                            <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" class="w-16 h-16 rounded-full object-cover">
                                        @else
                                            <span class="text-white text-xl font-bold">{{ substr($doctor->name, 0, 1) }}</span>
                                        @endif
                                    </div>

                                    <!-- Doctor Info -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-900 mb-1">{{ $doctor->name }}</h4>
                                        <p class="text-sm text-gray-600 mb-2">{{ $doctor->specialization }}</p>
                                        
                                        <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span>{{ $doctor->experience_years }} tahun</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                                </svg>
                                                <span>{{ $doctor->satisfaction_rate }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price and Chat Button -->
                                <div class="flex flex-col items-end gap-2">
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-gray-900">Rp {{ number_format($doctor->consultation_fee, 0, ',', '.') }}</p>
                                    </div>
                                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200 transform hover:scale-105">
                                        Chat
                                    </button>
                                </div>
                            </div>
                        </form>
                        @empty
                        <div class="p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p class="mt-4 text-gray-500">Belum ada dokter yang tersedia saat ini</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
