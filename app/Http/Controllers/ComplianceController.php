<?php

namespace App\Http\Controllers;

use App\Models\ComplianceData;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplianceController extends Controller
{
    /**
     * Display compliance dashboard with map and charts.
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $region = $request->get('region');
        $certification = $request->get('certification');

        // Query compliance data
        $query = ComplianceData::with('farm');

        if ($region) {
            $query->where('region', $region);
        }

        if ($certification) {
            $query->whereHas('farm', function($q) use ($certification) {
                $q->where('certification', $certification);
            });
        }

        $complianceData = $query->get();

        // Calculate statistics
        $totalFarms = Farm::count();
        $averageCompliance = round(ComplianceData::avg('compliance_percentage') ?? 0, 1);
        $greenAreas = ComplianceData::where('is_green_area', true)->count();
        $redAreas = ComplianceData::where('is_green_area', false)->count();

        // Get compliance by region
        $complianceByRegion = ComplianceData::select('region', DB::raw('AVG(compliance_percentage) as avg_compliance'))
            ->groupBy('region')
            ->get();

        // Get map data (farms with coordinates)
        $mapData = Farm::with('complianceData')
            ->whereNotNull('gps_coordinates')
            ->get()
            ->map(function($farm) {
                $coords = explode(',', $farm->gps_coordinates);
                $compliance = $farm->complianceData->first();
                
                return [
                    'name' => $farm->name,
                    'location' => $farm->location,
                    'lat' => floatval($coords[0] ?? 0),
                    'lng' => floatval($coords[1] ?? 0),
                    'compliance' => $compliance ? $compliance->compliance_percentage : 0,
                    'is_green' => $compliance ? $compliance->is_green_area : true,
                    'certification' => $farm->certification,
                ];
            });

        // Get regions list
        $regions = ComplianceData::distinct()->pluck('region');

        return view('compliance.index', compact(
            'complianceData',
            'totalFarms',
            'averageCompliance',
            'greenAreas',
            'redAreas',
            'complianceByRegion',
            'mapData',
            'regions'
        ));
    }
}
