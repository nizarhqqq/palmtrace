@extends('layouts.app')

@section('title', 'QR Code - ' . $batch->batch_number)
@section('page-title', 'QR Code PalmTrace')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('qrcode.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Batch</span>
        </a>
    </div>

    <!-- QR Code Card -->
    <div class="bg-white rounded-lg shadow p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">{{ $batch->batch_number }}</h2>
            <p class="text-gray-600 mt-1">{{ $batch->farm->name }} - {{ $batch->farm->location }}</p>
        </div>

        <!-- QR Code Display -->
        <div class="flex justify-center mb-6">
            <div id="qrcode" class="p-4 bg-white border-4 border-gray-200 rounded-lg"></div>
        </div>

        <!-- Batch Info -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Informasi Batch</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Nomor Batch</p>
                    <p class="font-medium text-gray-900">{{ $batch->batch_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Kebun</p>
                    <p class="font-medium text-gray-900">{{ $batch->farm->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Lokasi</p>
                    <p class="font-medium text-gray-900">{{ $batch->farm->location }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Jumlah</p>
                    <p class="font-medium text-gray-900">{{ $batch->quantity }} ton</p>
                </div>
                <div>
                    <p class="text-gray-600">Status</p>
                    <p class="font-medium text-gray-900">{{ ucfirst($batch->status) }}</p>
                </div>
                <div>
                    <p class="text-gray-600">QR Generated</p>
                    <p class="font-medium text-gray-900">{{ $batch->qr_generated_at?->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- QR Data -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex gap-3">
                <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <div class="text-sm text-blue-800">
                    <p class="font-medium mb-1">QR Code Data:</p>
                    <p class="text-blue-700 break-all">{{ $batch->qr_code_data }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3">
            <button onclick="downloadQR()" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#2d6b30] text-white rounded-lg hover:bg-[#1e4620] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Unduh QR</span>
            </button>
            <button onclick="printQR()" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Print QR</span>
            </button>
            <button onclick="shareQR()" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                <span>Share</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
<!-- QRCode.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    // Generate QR Code
    const qrData = @json($batch->qr_code_data);
    const batchNumber = @json($batch->batch_number);
    
    const qrcode = new QRCode(document.getElementById("qrcode"), {
        text: qrData,
        width: 256,
        height: 256,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    // Download QR Code
    function downloadQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (canvas) {
            const url = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.download = `QR_${batchNumber}.png`;
            link.href = url;
            link.click();
        }
    }

    // Print QR Code
    function printQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (canvas) {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>QR Code - ${batchNumber}</title>
                        <style>
                            body {
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                justify-content: center;
                                min-height: 100vh;
                                margin: 0;
                                font-family: sans-serif;
                            }
                            .qr-container {
                                text-align: center;
                                padding: 20px;
                            }
                            h2 { margin: 0 0 10px 0; }
                            p { margin: 5px 0; color: #666; }
                            img { margin: 20px 0; border: 4px solid #e5e7eb; }
                            @media print {
                                body { margin: 0; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="qr-container">
                            <h2>${batchNumber}</h2>
                            <p>Verified by PalmTrace</p>
                            <img src="${canvas.toDataURL('image/png')}" />
                            <p>${qrData}</p>
                        </div>
                    </body>
                </html>
            `);
            printWindow.document.close();
            setTimeout(() => {
                printWindow.print();
            }, 250);
        }
    }

    // Share QR Code
    async function shareQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (canvas) {
            try {
                canvas.toBlob(async (blob) => {
                    const file = new File([blob], `QR_${batchNumber}.png`, { type: 'image/png' });
                    
                    if (navigator.share && navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            title: `QR Code - ${batchNumber}`,
                            text: qrData,
                            files: [file]
                        });
                    } else {
                        // Fallback: copy to clipboard
                        const url = canvas.toDataURL('image/png');
                        alert('Share API tidak tersedia. QR Code dapat di-download menggunakan tombol "Unduh QR".');
                    }
                });
            } catch (error) {
                console.error('Error sharing:', error);
            }
        }
    }
</script>
@endpush
@endsection
