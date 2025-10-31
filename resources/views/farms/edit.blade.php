@extends('layouts.app')

@section('title', 'Edit Data Kebun')
@section('page-title', 'Halaman Data Kebun')

@section('content')
<div class="max-w-4xl">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('farms.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Kebun</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Edit Data Kebun: {{ $farm->name }}</h2>

        <form action="{{ route('farms.update', $farm) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Lokasi GPS -->
            <div>
                <label for="gps_coordinates" class="block text-sm font-medium text-gray-700 mb-2">
                    Lokasi GPS <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="gps_coordinates" 
                       id="gps_coordinates" 
                       value="{{ old('gps_coordinates', $farm->gps_coordinates) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('gps_coordinates') border-red-500 @enderror">
                @error('gps_coordinates')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Kebun -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kebun <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name', $farm->name) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                    Lokasi <span class="text-red-500">*</span>
                </label>
                <select name="location" 
                        id="location" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('location') border-red-500 @enderror">
                    <option value="">Pilih lokasi</option>
                    <option value="Sumatera" {{ old('location', $farm->location) === 'Sumatera' ? 'selected' : '' }}>Sumatera</option>
                    <option value="Kalimantan" {{ old('location', $farm->location) === 'Kalimantan' ? 'selected' : '' }}>Kalimantan</option>
                    <option value="Riau" {{ old('location', $farm->location) === 'Riau' ? 'selected' : '' }}>Riau</option>
                    <option value="Jambi" {{ old('location', $farm->location) === 'Jambi' ? 'selected' : '' }}>Jambi</option>
                    <option value="Papua" {{ old('location', $farm->location) === 'Papua' ? 'selected' : '' }}>Papua</option>
                </select>
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Bibit & Sertifikasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jenis Bibit -->
                <div>
                    <label for="seed_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis bibit
                    </label>
                    <select name="seed_type" 
                            id="seed_type" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                        <option value="">Pilih jenis bibit</option>
                        <option value="Tenera" {{ old('seed_type', $farm->seed_type) === 'Tenera' ? 'selected' : '' }}>Tenera</option>
                        <option value="Dura" {{ old('seed_type', $farm->seed_type) === 'Dura' ? 'selected' : '' }}>Dura</option>
                        <option value="Pisifera" {{ old('seed_type', $farm->seed_type) === 'Pisifera' ? 'selected' : '' }}>Pisifera</option>
                    </select>
                </div>

                <!-- Sertifikasi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sertifikasi <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="certification" 
                                   value="ISPO" 
                                   {{ old('certification', $farm->certification) === 'ISPO' ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#2d6b30] focus:ring-[#2d6b30]">
                            <span class="ml-2 text-sm text-gray-700">ISPO</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="certification" 
                                   value="RSPO" 
                                   {{ old('certification', $farm->certification) === 'RSPO' ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#2d6b30] focus:ring-[#2d6b30]">
                            <span class="ml-2 text-sm text-gray-700">RSPO</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="certification" 
                                   value="Both" 
                                   {{ old('certification', $farm->certification) === 'Both' ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#2d6b30] focus:ring-[#2d6b30]">
                            <span class="ml-2 text-sm text-gray-700">Both</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="certification" 
                                   value="None" 
                                   {{ old('certification', $farm->certification) === 'None' ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#2d6b30] focus:ring-[#2d6b30]">
                            <span class="ml-2 text-sm text-gray-700">None</span>
                        </label>
                    </div>
                    @error('certification')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tanggal tanam/panen -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tanggal Tanam -->
                <div>
                    <label for="planting_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal tanam
                    </label>
                    <input type="date" 
                           name="planting_date" 
                           id="planting_date" 
                           value="{{ old('planting_date', $farm->planting_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                </div>

                <!-- Tanggal Panen -->
                <div>
                    <label for="harvest_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal panen
                    </label>
                    <input type="date" 
                           name="harvest_date" 
                           id="harvest_date" 
                           value="{{ old('harvest_date', $farm->harvest_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status Verifikasi <span class="text-red-500">*</span>
                </label>
                <select name="status" 
                        id="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('status') border-red-500 @enderror">
                    <option value="pending" {{ old('status', $farm->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ old('status', $farm->status) === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="rejected" {{ old('status', $farm->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>
                <textarea name="notes" 
                          id="notes" 
                          rows="4" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">{{ old('notes', $farm->notes) }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('farms.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#2d6b30] text-white rounded-lg hover:bg-[#1e4620] transition-colors">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
