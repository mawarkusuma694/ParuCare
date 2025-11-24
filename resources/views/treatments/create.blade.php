@extends('layouts.app')

@section('title', 'Mulai Treatment')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('treatments.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Mulai Treatment</h1>

        <form action="{{ route('treatments.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai Pengobatan
                    </label>
                    <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Catatan:</strong> Treatment TBC biasanya berlangsung selama 6 bulan. 
                        Pastikan untuk minum obat secara teratur sesuai jadwal yang ditentukan.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('treatments.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Mulai Treatment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

