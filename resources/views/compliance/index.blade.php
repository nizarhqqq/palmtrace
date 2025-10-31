@extends('layouts.app')

@section('title', 'Kepatuhan & Peta')
@section('page-title', 'Halaman Kepatuhan & Peta')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label for="region" class="block text-sm font-medium text-gray-700 mb-2">Filter Region</label>
                <select name="region" id="region" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                    <option value="">Semua Region</option>
                    @foreach($regions as $region)
                    <option value="{{ $region }}" {{ request('region') === $region ? 'selected' : '' }}>{{ $region }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1">
                <label for="certification" class="block text-sm font-medium text-gray-700 mb-2">Status Sertifikasi</label>
                <select name="certification" id="certification" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                    <option value="">Semua Sertifikasi</option>
                    <option value="ISPO" {{ request('certification') === 'ISPO' ? 'selected' : '' }}>ISPO</option>
                    <option value="RSPO" {{ request('certification') === 'RSPO' ? 'selected' : '' }}>RSPO</option>
                    <option value="Both" {{ request('certification') === 'Both' ? 'selected' : '' }}>Both</option>
                    <option value="None" {{ request('certification') === 'None' ? 'selected' : '' }}>None</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="px-6 py-2.5 bg-[#2d6b30] text-white rounded-lg hover:bg-[#1e4620] transition-colors">
                    Terapkan Filter
                </button>
            </div>

            @if(request('region') || request('certification'))
            <div class="flex items-end">
                <a href="{{ route('compliance.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Reset
                </a>
            </div>
            @endif
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Kebun</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalFarms }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Rata-rata Kepatuhan</p>
                    <p class="text-3xl font-bold text-[#2d6b30]">{{ $averageCompliance }}%</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Green Area</p>
                    <p class="text-3xl font-bold text-green-600">{{ $greenAreas }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Red Area</p>
                    <p class="text-3xl font-bold text-red-600">{{ $redAreas }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Map Section -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Peta Kebun & Area Pemantauan</h2>
                <button onclick="toggleNonCertified()" class="inline-flex items-center gap-2 px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span id="toggleText">Tampilkan area non-sertifikasi</span>
                </button>
            </div>
            
            <!-- Map Container -->
            <div id="map" class="h-96 rounded-lg border border-gray-200"></div>

            <!-- Legend -->
            <div class="flex items-center gap-6 mt-4">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-green-500 rounded-full"></span>
                    <span class="text-sm text-gray-600">Green Area (aman)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-red-500 rounded-full"></span>
                    <span class="text-sm text-gray-600">Red Area (potensi deforestasi)</span>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="space-y-6">
            <!-- Pie Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tingkat Kepatuhan</h3>
                <div class="flex justify-center" style="max-width: 250px; margin: 0 auto;">
                    <canvas id="complianceChart"></canvas>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-3xl font-bold text-[#2d6b30]">{{ $averageCompliance }}%</p>
                    <p class="text-sm text-gray-600">Rata-rata Kepatuhan</p>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kepatuhan per Region</h3>
                <div style="height: 300px;">
                    <canvas id="regionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Leaflet.js for Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Chart.js for Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
    /* Prevent chart overflow */
    #complianceChart, #regionChart {
        max-width: 100%;
        height: auto !important;
    }
    
    /* Ensure canvas doesn't duplicate */
    canvas {
        display: block;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Map Data from Backend
    const mapData = @json($mapData);
    const complianceByRegion = @json($complianceByRegion);
    const averageCompliance = {{ $averageCompliance }};

    // Initialize Map
    const map = L.map('map').setView([-2.5, 118], 5); // Center of Indonesia

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Add markers for each farm
    const markers = [];
    mapData.forEach(farm => {
        if (farm.lat && farm.lng) {
            const color = farm.is_green ? 'green' : 'red';
            const marker = L.circleMarker([farm.lat, farm.lng], {
                radius: 8,
                fillColor: color,
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup(`
                <div class="p-2">
                    <h4 class="font-bold">${farm.name}</h4>
                    <p class="text-sm text-gray-600">${farm.location}</p>
                    <p class="text-sm mt-1">Kepatuhan: <strong>${farm.compliance}%</strong></p>
                    <p class="text-sm">Sertifikasi: <strong>${farm.certification}</strong></p>
                    <p class="text-sm">Status: <strong class="${farm.is_green ? 'text-green-600' : 'text-red-600'}">${farm.is_green ? 'Aman' : 'Potensi Deforestasi'}</strong></p>
                </div>
            `);

            markers.push({ marker, isGreen: farm.is_green });
        }
    });

    // Toggle non-certified areas
    let showingNonCertified = true;
    function toggleNonCertified() {
        showingNonCertified = !showingNonCertified;
        markers.forEach(item => {
            if (!item.isGreen) {
                if (showingNonCertified) {
                    map.addLayer(item.marker);
                } else {
                    map.removeLayer(item.marker);
                }
            }
        });
        document.getElementById('toggleText').textContent = showingNonCertified 
            ? 'Sembunyikan area non-sertifikasi' 
            : 'Tampilkan area non-sertifikasi';
    }

    // Pie Chart - Compliance
    const greenPercentage = averageCompliance;
    const redPercentage = 100 - averageCompliance;

    // Destroy existing chart if it exists
    const complianceChartCanvas = document.getElementById('complianceChart');
    if (window.complianceChartInstance) {
        window.complianceChartInstance.destroy();
    }

    window.complianceChartInstance = new Chart(complianceChartCanvas, {
        type: 'doughnut',
        data: {
            labels: ['Compliant', 'Non-Compliant'],
            datasets: [{
                data: [greenPercentage, redPercentage],
                backgroundColor: ['#2d6b30', '#ef4444'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });

    // Bar Chart - Region Compliance
    const regionLabels = complianceByRegion.map(item => item.region);
    const regionValues = complianceByRegion.map(item => parseFloat(item.avg_compliance));

    // Destroy existing chart if it exists
    const regionChartCanvas = document.getElementById('regionChart');
    if (window.regionChartInstance) {
        window.regionChartInstance.destroy();
    }

    window.regionChartInstance = new Chart(regionChartCanvas, {
        type: 'bar',
        data: {
            labels: regionLabels,
            datasets: [{
                label: 'Kepatuhan (%)',
                data: regionValues,
                backgroundColor: '#2d6b30',
                borderRadius: 6,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        },
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        display: true,
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Kepatuhan: ' + context.parsed.y + '%';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
