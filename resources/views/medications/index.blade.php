@extends('layouts.app')

@section('title', 'Reminder Minum Obat')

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
            <h1 class="text-3xl font-bold text-gray-900">Reminder Minum Obat</h1>
            @if(!$medication)
            <a href="{{ route('medications.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Buat Jadwal Obat
            </a>
            @endif
        </div>

        @if($medication)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Jadwal Pengobatan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Tanggal Mulai</p>
                    <p class="text-lg font-medium">{{ $medication->start_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Selesai</p>
                    <p class="text-lg font-medium">{{ $medication->end_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Waktu Reminder</p>
                    <p class="text-lg font-medium">
                        {{ date('H:i', strtotime($medication->reminder_time)) }} 
                        <span id="timezone_display" class="text-sm font-semibold text-blue-600"></span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Progress</p>
                    <p class="text-lg font-medium">{{ $medication->logs()->where('is_taken', true)->count() }} / {{ $medication->total_days }} hari</p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Log Minum Obat</h2>
            <form action="{{ route('medications.log', $medication) }}" method="POST" class="mb-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="date" name="log_date" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="is_taken" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="1">Sudah Minum</option>
                            <option value="0">Belum Minum</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>

            @if($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($logs as $log)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $log->log_date->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $log->is_taken ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $log->is_taken ? 'Sudah' : 'Belum' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($log->taken_time)
                                    {{ $log->taken_time->format('H:i') }} <span class="timezone-display text-xs"></span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-500 text-center py-4">Belum ada log pengobatan</p>
            @endif
        </div>
        @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <p class="text-gray-500 mb-4">Belum ada jadwal pengobatan</p>
            <a href="{{ route('medications.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Buat Jadwal Obat
            </a>
        </div>
        @endif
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
        const timezone = getIndonesianTimezone();
        
        // Update timezone display di waktu reminder
        const timezoneDisplays = document.querySelectorAll('#timezone_display');
        timezoneDisplays.forEach(display => {
            display.textContent = timezone;
        });
        
        // Update timezone display di tabel log
        const logTimezoneDisplays = document.querySelectorAll('.timezone-display');
        logTimezoneDisplays.forEach(display => {
            display.textContent = timezone;
        });
    });
</script>
@endsection

