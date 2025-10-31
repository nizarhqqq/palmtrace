@extends('layouts.app')

@section('title', 'Upload Dokumen')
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
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Upload Dokumen Ekspor</h2>

        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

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
                    <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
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
                    <option value="CoO" {{ old('document_type') === 'CoO' ? 'selected' : '' }}>Certificate of Origin (CoO)</option>
                    <option value="CoA" {{ old('document_type') === 'CoA' ? 'selected' : '' }}>Certificate of Analysis (CoA)</option>
                    <option value="Bill of Lading" {{ old('document_type') === 'Bill of Lading' ? 'selected' : '' }}>Bill of Lading</option>
                    <option value="Other" {{ old('document_type') === 'Other' ? 'selected' : '' }}>Other</option>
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
                       value="{{ old('document_name') }}"
                       placeholder="Contoh: Certificate of Origin - Batch 001"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent @error('document_name') border-red-500 @enderror">
                @error('document_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- File Upload with Drag & Drop -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Upload File <span class="text-red-500">*</span>
                </label>
                
                <div class="mt-2">
                    <div id="drop-area" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-[#2d6b30] transition-colors cursor-pointer @error('file') border-red-500 @enderror">
                        <input type="file" 
                               name="file" 
                               id="file-input" 
                               accept=".pdf,.jpg,.jpeg,.png"
                               class="hidden">
                        
                        <div id="upload-prompt">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-gray-600 mb-1">Drag and drop file here</p>
                            <p class="text-sm text-gray-500 mb-3">atau</p>
                            <button type="button" onclick="document.getElementById('file-input').click()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                Browse File
                            </button>
                            <p class="text-xs text-gray-500 mt-3">PDF, JPG, PNG (Max 10MB)</p>
                        </div>

                        <div id="file-preview" class="hidden">
                            <div class="flex items-center justify-center gap-3">
                                <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <div class="text-left">
                                    <p id="file-name" class="text-sm font-medium text-gray-900"></p>
                                    <p id="file-size" class="text-xs text-gray-500"></p>
                                </div>
                                <button type="button" onclick="removeFile()" class="ml-4 text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <div class="text-sm text-blue-800">
                        <p class="font-medium mb-1">Informasi Upload</p>
                        <ul class="list-disc list-inside space-y-1 text-blue-700">
                            <li>Dokumen akan otomatis divalidasi menggunakan AI</li>
                            <li>Proses validasi membutuhkan waktu beberapa menit</li>
                            <li>Anda akan menerima notifikasi setelah validasi selesai</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('documents.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#2d6b30] text-white rounded-lg hover:bg-[#1e4620] transition-colors">
                    Upload Dokumen
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Drag and Drop functionality
    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('file-input');
    const uploadPrompt = document.getElementById('upload-prompt');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Highlight drop area when item is dragged over it
    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropArea.classList.add('border-[#2d6b30]', 'bg-green-50');
    }

    function unhighlight(e) {
        dropArea.classList.remove('border-[#2d6b30]', 'bg-green-50');
    }

    // Handle dropped files
    dropArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        handleFiles(files);
    }

    // Handle file input change
    fileInput.addEventListener('change', function(e) {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        if (files.length > 0) {
            const file = files[0];
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            uploadPrompt.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    }

    function removeFile() {
        fileInput.value = '';
        uploadPrompt.classList.remove('hidden');
        filePreview.classList.add('hidden');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
</script>
@endpush
@endsection
