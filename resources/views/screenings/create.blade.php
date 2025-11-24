@extends('layouts.app')

@section('title', 'Cek Gejala Mandiri')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <a href="{{ route('screenings.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali</span>
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Cek Gejala Mandiri</h1>

        <form action="{{ route('screenings.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Berapa lama Anda mengalami batuk? (dalam hari)
                    </label>
                    <input type="number" name="cough_duration_days" value="{{ old('cough_duration_days') }}" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('cough_duration_days')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-4">
                    <label class="block text-sm font-medium text-gray-700">Gejala lain yang Anda alami:</label>
                    
                    <div class="flex items-center">
                        <input type="hidden" name="has_fever" value="0">
                        <input type="checkbox" name="has_fever" value="1" {{ old('has_fever', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Demam</label>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="has_night_sweat" value="0">
                        <input type="checkbox" name="has_night_sweat" value="1" {{ old('has_night_sweat', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Keringat malam</label>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="has_weight_loss" value="0">
                        <input type="checkbox" name="has_weight_loss" value="1" {{ old('has_weight_loss', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Penurunan berat badan</label>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="has_chest_pain" value="0">
                        <input type="checkbox" name="has_chest_pain" value="1" {{ old('has_chest_pain', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Nyeri dada</label>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="has_bloody_cough" value="0">
                        <input type="checkbox" name="has_bloody_cough" value="1" {{ old('has_bloody_cough', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Batuk berdarah</label>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="has_contact_with_tb" value="0">
                        <input type="checkbox" name="has_contact_with_tb" value="1" {{ old('has_contact_with_tb', false) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Kontak dengan penderita TBC</label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('screenings.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Cek Gejala
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

