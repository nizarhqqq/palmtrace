@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Batch Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Batch</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalBatches ?? 15 }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Documents Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Dokumen</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalDocuments ?? 10 }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Compliance Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div>
                <p class="text-sm text-gray-600 mb-2">Tingkat Kepatuhan</p>
                <p class="text-3xl font-bold text-gray-900 mb-3">{{ $compliancePercentage ?? 77 }}%</p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-[#2d6b30] h-2 rounded-full" style="width: {{ $compliancePercentage ?? 77 }}%"></div>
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
                <div class="flex gap-2">
                    <select id="regionFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#2d6b30] focus:border-transparent">
                        <option value="all">Semua Region</option>
                        <option value="Sumatera">Sumatera</option>
                        <option value="Kalimantan">Kalimantan</option>
                        <option value="Riau">Riau</option>
                        <option value="Jambi">Jambi</option>
                    </select>
                    <button id="resetMapBtn" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Interactive Map -->
            <div id="dashboardMap" class="rounded-lg h-96 border border-gray-200"></div>

            <!-- Legend -->
            <div class="flex items-center gap-6 mt-4">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-green-500 rounded"></span>
                    <span class="text-sm text-gray-600">Green Area (aman)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-red-500 rounded"></span>
                    <span class="text-sm text-gray-600">Red Area (potensi deforestasi)</span>
                </div>
            </div>
        </div>

        <!-- Notifications Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Notifikasi</h2>
            
            <div class="space-y-3">
                @forelse($notifications ?? [] as $notification)
                <div class="flex gap-3 p-3 rounded-lg {{ $notification->is_read ? 'bg-gray-50' : 'bg-green-50' }}">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full {{ $notification->type === 'error' ? 'bg-red-100 text-red-600' : ($notification->type === 'success' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600') }} flex items-center justify-center">
                        @if($notification->type === 'error')
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        @elseif($notification->type === 'success')
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        @else
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="flex gap-3 p-3 rounded-lg bg-green-50">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Update EUDR 2025</p>
                        <p class="text-xs text-gray-500 mt-1">2 jam lalu</p>
                    </div>
                </div>

                <div class="flex gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Dokumen tidak valid</p>
                        <p class="text-xs text-gray-500 mt-1">2 jam lalu</p>
                    </div>
                </div>

                <div class="flex gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Batch #009 diverifikasi</p>
                        <p class="text-xs text-gray-500 mt-1">5 jam lalu</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map centered on Indonesia
    const map = L.map('dashboardMap').setView([-2.5, 118.0], 5);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);

    // Farm data from backend
    const farms = @json($farms ?? []);
    
    // Store all markers
    let markers = [];

    // Function to add markers
    function addMarkers(filteredFarms) {
        // Clear existing markers
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];

        // Add new markers
        filteredFarms.forEach(farm => {
        const isCertified = farm.is_certified;
        const color = isCertified ? '#22c55e' : '#ef4444'; // green : red
        
        // Create circle marker
        const circle = L.circleMarker([farm.latitude, farm.longitude], {
            radius: 8,
            fillColor: color,
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.8
        }).addTo(map);

        // Create popup content
        const popupContent = `
            <div class="p-2">
                <h3 class="font-bold text-gray-900 mb-2">${farm.name}</h3>
                <div class="space-y-1 text-sm">
                    <p><strong>Area:</strong> ${farm.area} ha</p>
                    <p><strong>Sertifikasi:</strong> ${farm.certification || 'Tidak ada'}</p>
                    <p><strong>Kepatuhan:</strong> ${farm.compliance_percentage}%</p>
                    <p><strong>Status:</strong> 
                        <span class="px-2 py-0.5 rounded text-xs ${isCertified ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${isCertified ? 'Tersertifikasi' : 'Belum Sertifikasi'}
                        </span>
                    </p>
                </div>
                <a href="/farms/${farm.id}" class="mt-2 inline-block text-xs text-blue-600 hover:text-blue-800">
                    Lihat Detail →
                </a>
            </div>
        `;

            circle.bindPopup(popupContent);
            
            // Store marker
            markers.push(circle);
        });

        // Fit bounds to show all markers
        if (filteredFarms.length > 0) {
            const bounds = L.latLngBounds(filteredFarms.map(f => [f.latitude, f.longitude]));
            map.fitBounds(bounds, { padding: [50, 50] });
        }
    }

    // Initial load - show all farms
    addMarkers(farms);

    // Region filter
    document.getElementById('regionFilter').addEventListener('change', function(e) {
        const selectedRegion = e.target.value;
        
        if (selectedRegion === 'all') {
            addMarkers(farms);
        } else {
            const filtered = farms.filter(farm => farm.region === selectedRegion);
            addMarkers(filtered);
        }
    });

    // Reset map button
    document.getElementById('resetMapBtn').addEventListener('click', function() {
        document.getElementById('regionFilter').value = 'all';
        addMarkers(farms);
        map.setView([-2.5, 118.0], 5);
    });

    // Add legend control
    const legend = L.control({ position: 'bottomright' });
    
    legend.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'bg-white p-3 rounded-lg shadow-lg');
        div.innerHTML = `
            <div class="text-xs font-semibold mb-2">Legenda</div>
            <div class="space-y-1 text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span>Tersertifikasi</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                    <span>Belum Sertifikasi</span>
                </div>
            </div>
        `;
        return div;
    };
    
    legend.addTo(map);
});
</script>
@endpush
