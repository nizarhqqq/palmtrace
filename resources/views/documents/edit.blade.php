@extends('layouts.app')

@section('title', 'Edit Dokumen')
@section('page-title', 'Halaman Dokumen Ekspor')

@section('content')
<div class="max-w-4xl">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('documents.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Dokumen</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Edit Dokumen: {{ $document->document_name }}</h2>

        <form action="{{ route('documents.update', $document) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Batch Selection -->
            <div>
                <label for="batch_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Pilih Batch <span class="text-red-500">*</span>
                </label>
                <select name="batch_id" 
                        id="batch_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('batch_id') border-red-500 @enderror">
                    <option value="">Pilih batch</option>
                    @foreach($batches as $batch)
                    <option value="{{ $batch->id }}" {{ old('batch_id', $document->batch_id) == $batch->id ? 'selected' : '' }}>
                        {{ $batch->batch_number }} - {{ $batch->farm->name }}
                    </option>
                    @endforeach
                </select>
                @error('batch_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Document Type -->
            <div>
                <label for="document_type" class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Dokumen <span class="text-red-500">*</span>
                </label>
                <select name="document_type" 
                        id="document_type" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('document_type') border-red-500 @enderror">
                    <option value="">Pilih jenis dokumen</option>
                    <option value="CoO" {{ old('document_type', $document->document_type) === 'CoO' ? 'selected' : '' }}>Certificate of Origin (CoO)</option>
                    <option value="CoA" {{ old('document_type', $document->document_type) === 'CoA' ? 'selected' : '' }}>Certificate of Analysis (CoA)</option>
                    <option value="Bill of Lading" {{ old('document_type', $document->document_type) === 'Bill of Lading' ? 'selected' : '' }}>Bill of Lading</option>
                    <option value="Other" {{ old('document_type', $document->document_type) === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('document_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Document Name -->
            <div>
                <label for="document_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Dokumen <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="document_name" 
                       id="document_name" 
                       value="{{ old('document_name', $document->document_name) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('document_name') border-red-500 @enderror">
                @error('document_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current File Info -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    File Saat Ini
                </label>
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                    <svg class="w-8 h-8 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ basename($document->file_path) }}</p>
                        <p class="text-xs text-gray-500">{{ number_format($document->file_size / 1024, 2) }} KB</p>
                    </div>
                    <a href="{{ route('documents.download', $document) }}" class="text-blue-600 hover:text-blue-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Validation Status -->
            <div>
                <label for="validation_status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status Validasi <span class="text-red-500">*</span>
                </label>
                <select name="validation_status" 
                        id="validation_status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('validation_status') border-red-500 @enderror">
                    <option value="pending" {{ old('validation_status', $document->validation_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="valid" {{ old('validation_status', $document->validation_status) === 'valid' ? 'selected' : '' }}>Valid</option>
                    <option value="rejected" {{ old('validation_status', $document->validation_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('validation_status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Validation Notes -->
            <div>
                <label for="validation_notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan Validasi
                </label>
                <textarea name="validation_notes" 
                          id="validation_notes" 
                          rows="4" 
                          placeholder="Tambahkan catatan validasi..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">{{ old('validation_notes', $document->validation_notes) }}</textarea>
                @error('validation_notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('documents.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#2d6b30] text-white rounded-lg hover:bg-[#1e4620] transition-colors">
                    Update Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
