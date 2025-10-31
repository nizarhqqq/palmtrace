<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class QRCodeController extends Controller
{
    /**
     * Display a listing of batches with QR codes.
     */
    public function index()
    {
        $batches = Batch::with('farm')
            ->latest()
            ->paginate(10);

        return view('qrcode.index', compact('batches'));
    }

    /**
     * Generate QR code for a batch.
     */
    public function generate(Batch $batch)
    {
        // Generate QR code data
        $qrData = "Batch: {$batch->batch_number} | Farm: {$batch->farm->name} | Verified by PalmTrace";
        
        // Update batch with QR data
        $batch->update([
            'qr_code_data' => $qrData,
            'qr_generated_at' => now(),
        ]);

        return redirect()->route('qrcode.show', $batch)
            ->with('success', "QR Code untuk {$batch->batch_number} berhasil di-generate!");
    }

    /**
     * Show QR code for a batch.
     */
    public function show(Batch $batch)
    {
        if (!$batch->qr_code_data) {
            // Auto-generate if not exists
            $qrData = "Batch: {$batch->batch_number} | Farm: {$batch->farm->name} | Verified by PalmTrace";
            $batch->update([
                'qr_code_data' => $qrData,
                'qr_generated_at' => now(),
            ]);
        }

        return view('qrcode.show', compact('batch'));
    }
}
