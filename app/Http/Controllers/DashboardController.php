<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Document;
use App\Models\ComplianceData;
use App\Models\Notification;
use App\Models\Farm;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBatches = Batch::count();
        $totalDocuments = Document::count();
        
        // Calculate average compliance percentage
        $compliancePercentage = round(ComplianceData::avg('compliance_percentage') ?? 77, 0);
        
        // Get recent notifications
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        // Get farms with coordinates for map
        $farms = Farm::with('complianceData')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($farm) {
                // Get latest compliance data or default
                $compliancePercentage = $farm->complianceData->first()->compliance_percentage ?? 0;
                
                return [
                    'id' => $farm->id,
                    'name' => $farm->name,
                    'latitude' => $farm->latitude,
                    'longitude' => $farm->longitude,
                    'area' => $farm->area,
                    'region' => $farm->region,
                    'certification' => $farm->certification_type ?? $farm->certification,
                    'is_certified' => in_array($farm->certification_type ?? $farm->certification, ['ISPO', 'RSPO', 'Both']),
                    'compliance_percentage' => $compliancePercentage,
                ];
            });

        return view('dashboard.index', compact(
            'totalBatches',
            'totalDocuments',
            'compliancePercentage',
            'notifications',
            'farms'
        ));
    }
}
