<x-print-layout title="Kinarya - Peta Persebaran UMKM">
    @push('styles')
    <style>
        /* Print Constraints */
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print, .print-back-button {
                display: none !important;
            }
        }
        
        /* Base wrapper for centering in screen preview */
        .print-preview-wrapper {
            background: #e5e5e5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            box-sizing: border-box;
            overflow-x: hidden;
        }

        /* The Sheet - Mobile First */
        .print-sheet {
            width: 100%;
            max-width: 1200px;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            border: 1px solid #222222; /* Outer cartographic border */
            overflow: hidden;
            margin: 0 auto;
        }

        /* Map Panel - Mobile First */
        .map-panel {
            position: relative;
            width: 100%;
            height: 420px;
            box-sizing: border-box;
            border-bottom: 1px solid #222222;
            overflow: hidden;
            background: #f0f0f0;
        }
        
        #print-map {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* Information Panel - Mobile First */
        .information-panel {
            width: 100%;
            box-sizing: border-box;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Desktop Screen */
        @media (min-width: 768px) {
            .print-preview-wrapper {
                padding: 20px;
            }
            .print-sheet {
                display: grid;
                grid-template-columns: 74% 26%;
            }
            .map-panel {
                height: 700px; /* Arbitrary desktop height */
                border-bottom: none;
                border-right: 1px solid #222222;
            }
            .information-panel {
                height: 700px;
            }
        }

        /* PRINT MODE (Strict A4 Landscape) */
        @media print {
            .print-preview-wrapper {
                background: transparent !important;
                padding: 0 !important;
                min-height: 0 !important;
                display: block !important;
                overflow: hidden !important;
                width: 297mm !important;
                height: 210mm !important;
                margin: 0 !important;
            }
            .print-sheet {
                width: 297mm !important;
                height: 210mm !important;
                min-width: 0 !important;
                max-width: 297mm !important;
                min-height: 0 !important;
                max-height: 210mm !important;
                display: grid !important;
                grid-template-columns: 74% 26% !important;
                grid-template-rows: minmax(0, 1fr) !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 1px solid #222222 !important; /* Elegant cartographic outer border */
                box-sizing: border-box !important;
                overflow: hidden !important;
                background: #ffffff !important;
                
                break-inside: avoid !important;
                page-break-inside: avoid !important;
                page-break-before: avoid !important;
                page-break-after: avoid !important;
            }
            .map-panel {
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: 100% !important;
                border-bottom: none !important;
                border-right: 1px solid #222222 !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            .information-panel {
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: 100% !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            #print-map,
            #print-map .leaflet-container {
                position: absolute !important;
                inset: 0 !important;
                width: 100% !important;
                height: 100% !important;
            }
            .leaflet-control-zoom {
                display: none !important;
            }
        }

        /* Panel Sections */
        .panel-section {
            border-bottom: 1px solid #222222;
            padding: 12px;
            flex-shrink: 0;
        }
        .panel-section.no-border {
            border-bottom: none;
        }
        
        /* Typography */
        .info-title {
            font-family: var(--font-heading, sans-serif);
            font-size: 14pt;
            font-weight: bold;
            color: #222;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 4px;
            text-transform: uppercase;
            word-break: normal;
            overflow-wrap: normal;
        }
        
        .info-subtitle {
            font-family: var(--font-heading, sans-serif);
            font-size: 9.5pt;
            font-weight: bold;
            color: #222;
            text-align: center;
            line-height: 1.3;
            text-transform: uppercase;
            word-break: normal;
            overflow-wrap: normal;
        }
        
        .section-heading {
            font-family: var(--font-sans, sans-serif);
            font-size: 9pt;
            font-weight: bold;
            color: #222;
            margin: 0 0 6px 0;
            text-align: center;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Tables & Text */
        .info-table {
            width: 100%;
            font-family: var(--font-sans, sans-serif);
            font-size: 8.5pt;
            color: #222;
            line-height: 1.4;
        }
        .info-table td {
            vertical-align: top;
        }
        
        .locator-text {
            font-family: var(--font-sans, sans-serif);
            font-size: 8.5pt;
            color: #222;
            text-align: center;
            line-height: 1.4;
        }
        
        /* Legend */
        .legend-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 4px;
            font-family: var(--font-sans, sans-serif);
            font-size: 8pt;
            color: #222;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .legend-marker {
            width: 12px;
            height: 12px;
            border: 1px solid #222;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        /* Metadata */
        .metadata-text {
            font-family: var(--font-sans, sans-serif);
            font-size: 8pt;
            color: #222;
            line-height: 1.4;
            text-align: center;
        }

        /* Cartographic Elements */
        .carto-north-arrow {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            width: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            filter: drop-shadow(0 0 2px rgba(255,255,255,1));
        }
        .carto-north-arrow .n-text {
            font-family: var(--font-heading, sans-serif);
            font-size: 16px;
            font-weight: bold;
            color: #222;
            line-height: 1;
            margin-bottom: 2px;
        }
        .carto-north-arrow svg {
            width: 18px;
            height: 40px;
        }
        
        .leaflet-control-scale-line {
            border: 2px solid #222 !important;
            border-top: none !important;
            color: #222 !important;
            font-family: var(--font-sans, sans-serif) !important;
            font-weight: bold !important;
            font-size: 11px !important;
            background: rgba(255, 255, 255, 0.85) !important;
            padding: 2px 5px !important;
            box-shadow: none !important;
            line-height: 1 !important;
        }

        .no-data-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #222;
            padding: 10px 20px;
            font-family: var(--font-sans, sans-serif);
            font-size: 10pt;
            font-weight: bold;
            color: #800000;
            z-index: 1000;
            text-align: center;
        }
    </style>
    @endpush

    @php
        $presentCategories = [];
        foreach($umkms as $umkm) {
            $cat = $umkm->category ?? null;
            if ($cat && !in_array($cat, $presentCategories)) {
                $presentCategories[] = $cat;
            }
        }
        $colors = ['#800000', '#2563EB', '#2F855A', '#C96A00', '#6B7280', '#D97706', '#4F46E5', '#BE185D'];
        $categoryColors = [];
        foreach($categories as $index => $cat) {
            $categoryColors[$cat] = $colors[$index % count($colors)];
        }
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $now = \Carbon\Carbon::now();
        $formattedDate = $now->format('d') . ' ' . $months[(int)$now->format('n')] . ' ' . $now->format('Y');
    @endphp

    @push('scripts')
        @vite('resources/js/map.js')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const umkms = @json($umkms);
                const categoryColors = @json($categoryColors);
                
                let defaultLat = window.mapConfig && window.mapConfig.centerLat ? window.mapConfig.centerLat : -7.390735972846659;
                let defaultLng = window.mapConfig && window.mapConfig.centerLng ? window.mapConfig.centerLng : 109.76993398369748;

                const map = L.map('print-map', {
                    zoomControl: false,
                    attributionControl: false,
                    zoomAnimation: false,
                    fadeAnimation: false,
                    markerZoomAnimation: false
                });

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);
                
                L.control.scale({
                    imperial: false,
                    position: 'bottomleft'
                }).addTo(map);
                
                const bounds = L.latLngBounds();
                let validCount = 0;
                
                umkms.forEach((umkm) => {
                    if (!umkm.latitude || !umkm.longitude) return;

                    const color = categoryColors[umkm.category] || '#800000';
                    const icon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="width:14px;height:14px;background-color:${color};border:2px solid #FFFFFF;border-radius:50%;box-shadow:0 0 2px rgba(0,0,0,0.5);"></div>`,
                        iconSize: [14, 14],
                        iconAnchor: [7, 7]
                    });

                    L.marker([umkm.latitude, umkm.longitude], { icon: icon }).addTo(map);
                    bounds.extend([umkm.latitude, umkm.longitude]);
                    validCount++;
                });
                
                // On mobile, height might change dynamically. Leaflet handles resize via browser automatically,
                // but when switching to print, we need to ensure A4 dimensions are updated.
                const updateMap = () => {
                    // Force Leaflet to read the container size exactly as it is now.
                    map.invalidateSize(false);
                    
                    if (validCount >= 2) {
                        map.fitBounds(bounds, { padding: [40, 40], animate: false });
                    } else if (validCount === 1) {
                        map.setView(bounds.getCenter(), 15, { animate: false });
                    } else {
                        map.setView([defaultLat, defaultLng], 14, { animate: false });
                        
                        let noData = document.getElementById('no-data-overlay');
                        if (!noData) {
                            noData = document.createElement('div');
                            noData.id = 'no-data-overlay';
                            noData.className = 'no-data-overlay';
                            noData.innerHTML = 'Belum terdapat UMKM aktif yang terdaftar.';
                            document.getElementById('print-map').appendChild(noData);
                        }
                    }
                    
                    // Call invalidateSize again after bounding to ensure tile calculation is fully applied.
                    map.invalidateSize(false);
                };

                // Request frame to ensure DOM is ready
                requestAnimationFrame(() => {
                    updateMap();
                });
                
                window.addEventListener('beforeprint', () => {
                    updateMap();
                });
                
                window.addEventListener('resize', () => {
                    // Re-calculate when viewport changes
                    requestAnimationFrame(() => {
                        updateMap();
                    });
                });
            });
        </script>
    @endpush

    <!-- Controls (Screen Only) -->
    <div class="print-preview-wrapper">
        <div class="w-full max-w-5xl mb-4 no-print">
            <a href="{{ route('peta.index') }}" class="print-back-button inline-flex items-center gap-2 text-primary hover:text-primary/80 font-medium transition-colors p-2 rounded-lg hover:bg-neutral-200/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Peta
            </a>
        </div>
        
        <div class="w-full max-w-5xl mb-6 bg-white p-4 rounded-xl border border-neutral-300 shadow-sm no-print flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="font-heading text-xl font-bold text-primary mb-1">Mode Cetak Peta Resmi</h1>
                <p class="text-sm text-tertiary/70">Sesuaikan filter, lalu klik Cetak untuk menyimpan sebagai PDF (A4 Landscape).</p>
            </div>
            
            <form action="{{ route('peta.cetak') }}" method="GET" class="flex gap-2 w-full md:w-auto">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <select name="category" class="px-3 py-2 rounded-lg border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary text-sm bg-white" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors text-sm whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak / PDF
                </button>
            </form>
        </div>

        <!-- The Print Sheet -->
        <div class="print-sheet">
            
            <!-- Map Panel -->
            <div class="map-panel">
                <div class="carto-north-arrow">
                    <span class="n-text">N</span>
                    <svg viewBox="0 0 100 200" preserveAspectRatio="none">
                        <polygon points="50,0 20,100 50,80" fill="#222222" />
                        <polygon points="50,0 80,100 50,80" fill="#666666" />
                        <polygon points="50,80 20,100 50,200" fill="#ffffff" stroke="#222222" stroke-width="2" />
                        <polygon points="50,80 80,100 50,200" fill="#cccccc" stroke="#222222" stroke-width="2" />
                    </svg>
                </div>
                <div id="print-map"></div>
            </div>

            <!-- Information Panel -->
            <div class="information-panel">
                
                <!-- Logo -->
                <div class="panel-section text-center">
                    <img src="{{ asset('images/Logo Banner.png') }}" alt="Logo Kinarya" style="width: 100%; max-width: 160px; height: auto; object-fit: contain; margin: 0 auto; display: block;">
                </div>
                
                <!-- Title -->
                <div class="panel-section text-center">
                    <div class="info-title">PETA PERSEBARAN UMKM</div>
                    <div class="info-subtitle">
                        DESA KARANGANYAR<br>
                        KECAMATAN SUKOHARJO<br>
                        KABUPATEN WONOSOBO
                    </div>
                </div>
                
                <!-- Info Peta -->
                <div class="panel-section">
                    <div class="section-heading">INFORMASI PETA</div>
                    <table class="info-table">
                        <tr>
                            <td style="width: 45%;"><strong>Jml. UMKM Aktif</strong></td>
                            <td style="width: 5%;">:</td>
                            <td>{{ $total }} Unit</td>
                        </tr>
                        @if(request('category'))
                        <tr>
                            <td><strong>Filter Kategori</strong></td>
                            <td>:</td>
                            <td>{{ request('category') }}</td>
                        </tr>
                        @endif
                        @if(request('search'))
                        <tr>
                            <td><strong>Pencarian</strong></td>
                            <td>:</td>
                            <td>{{ request('search') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
                
                <!-- Lokasi Wilayah -->
                <div class="panel-section">
                    <div class="section-heading">LOKASI WILAYAH</div>
                    <div class="locator-text">
                        Desa Karanganyar<br>
                        Kecamatan Sukoharjo<br>
                        Kabupaten Wonosobo<br>
                        Provinsi Jawa Tengah
                    </div>
                </div>
                
                <!-- Legend -->
                <div class="panel-section">
                    <div class="section-heading">KETERANGAN</div>
                    
                    @if(count($presentCategories) > 0)
                        <div class="legend-grid">
                            @foreach($presentCategories as $cat)
                            <div class="legend-item">
                                <div class="legend-marker" style="background-color: {{ $categoryColors[$cat] ?? '#800000' }}; border: 2px solid #fff; box-shadow: 0 0 0 1px #222;"></div>
                                <span>{{ $cat }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div style="font-family: var(--font-sans, sans-serif); font-size: 8pt; color: #666; font-style: italic; text-align: center; margin-top: 10px;">
                            Data tidak tersedia
                        </div>
                    @endif
                </div>
                
                <!-- Metadata -->
                <div class="panel-section no-border" style="margin-top: auto;">
                    <div class="section-heading">SUMBER DATA</div>
                    <div class="metadata-text">
                        Sistem Informasi Geografis Kinarya<br>
                        Pemerintah Desa Karanganyar<br><br>
                        <strong>Sistem Koordinat:</strong> WGS 84<br>
                        <strong>Tanggal Cetak:</strong> {{ $formattedDate }}<br>
                        <span style="font-size: 7.5pt;"><strong>Basemap:</strong> &copy; OpenStreetMap contributors</span>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</x-print-layout>
