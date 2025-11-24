@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('consultations.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Daftar Konsultasi</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Konsultasi</h1>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h2 class="text-xl font-semibold mb-2">{{ $consultation->subject ?? 'Konsultasi TBC dengan Dokter' }}</h2>
                    @if($consultation->doctor)
                    <div class="flex items-center gap-3 mt-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full flex items-center justify-center flex-shrink-0">
                            @if($consultation->doctor->photo)
                                <img src="{{ asset('storage/' . $consultation->doctor->photo) }}" alt="{{ $consultation->doctor->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <span class="text-white font-bold">{{ substr($consultation->doctor->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $consultation->doctor->name }}</p>
                            <p class="text-sm text-gray-600">{{ $consultation->doctor->specialization }}</p>
                        </div>
                    </div>
                    @endif
                    <p class="text-sm text-gray-500 mt-3">Status: 
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($consultation->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($consultation->status === 'active') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($consultation->status) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6" style="max-height: 500px; overflow-y: auto;">
            <h3 class="text-lg font-semibold mb-4">Pesan</h3>
            <div class="space-y-4">
                @foreach($messages as $message)
                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{ $message->sender_id === auth()->id() ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900' }}">
                        <p class="text-sm">{{ $message->message }}</p>
                        <p class="text-xs mt-1 {{ $message->sender_id === auth()->id() ? 'text-blue-100' : 'text-gray-500' }}">
                            {{ $message->created_at->format('d M Y H:i') }} <span class="timezone-display"></span>
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('consultations.message', $consultation) }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kirim Pesan ke Dokter</label>
                <div class="flex space-x-4">
                    <textarea name="message" rows="3" required placeholder="Tulis pertanyaan atau keluhan Anda tentang TBC..." class="flex-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 self-end">
                        Kirim
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-500">Anda juga dapat langsung menghubungi dokter via WhatsApp menggunakan tombol di atas</p>
            </div>
        </form>
    </div>
</div>

<script>
    // Deteksi zona waktu otomatis
    function getIndonesianTimezone() {
        const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const now = new Date();
        const offset = -now.getTimezoneOffset() / 60; // Offset dalam jam
        
        // Mapping zona waktu Indonesia
        if (timezone.includes('Jakarta') || timezone.includes('Pontianak') || offset === 7) {
            return 'WIB';
        } else if (timezone.includes('Makassar') || timezone.includes('Ujung_Pandang') || offset === 8) {
            return 'WITA';
        } else if (timezone.includes('Jayapura') || timezone.includes('Dili') || offset === 9) {
            return 'WIT';
        }
        
        // Default berdasarkan offset
        if (offset === 7) return 'WIB';
        if (offset === 8) return 'WITA';
        if (offset === 9) return 'WIT';
        
        // Default ke WIB
        return 'WIB';
    }
    
    // Tampilkan zona waktu saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const timezoneDisplays = document.querySelectorAll('.timezone-display');
        const timezone = getIndonesianTimezone();
        timezoneDisplays.forEach(display => {
            display.textContent = timezone;
        });
    });
</script>
@endsection

