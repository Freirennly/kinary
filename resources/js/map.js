import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet.markercluster';
import 'leaflet.markercluster/dist/MarkerCluster.css';
import 'leaflet.markercluster/dist/MarkerCluster.Default.css';

// Fix missing marker icons in Vite
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

window.initMap = function(containerId, umkms, useClustering = true, forceFixedCenter = false) {
    if (!document.getElementById(containerId)) return;


    let centerLat = window.mapConfig && window.mapConfig.centerLat ? window.mapConfig.centerLat : -7.390735972846659;
    let centerLng = window.mapConfig && window.mapConfig.centerLng ? window.mapConfig.centerLng : 109.76993398369748;
    
    let center = [centerLat, centerLng];
    let zoom = 14;

    const map = L.map(containerId, {
        scrollWheelZoom: false, // Better UX on page scroll
        zoomControl: false // Disable default zoom control to position it manually
    }).setView(center, zoom);

    // Add Zoom Control manually for better positioning on mobile
    L.control.zoom({
        position: 'topleft'
    }).addTo(map);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    if (umkms.length === 0) return;

    let markerLayer = map;
    
    if (useClustering) {
        markerLayer = L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 50
        });
    }

    const bounds = L.latLngBounds();

    umkms.forEach(umkm => {
        if (!umkm.latitude || !umkm.longitude) return;

        const lat = parseFloat(umkm.latitude);
        const lng = parseFloat(umkm.longitude);

        const marker = L.marker([lat, lng]);
        
        const popupContent = `
            <div class="p-2 min-w-[200px]">
                <div class="text-xs font-semibold text-primary/80 mb-1 uppercase tracking-wider">${umkm.category}</div>
                <h3 class="font-bold text-lg text-tertiary mb-1">${umkm.name}</h3>
                <p class="text-sm text-tertiary/70 mb-3">${umkm.address || ''}</p>
                <a href="/umkm/${umkm.slug}" class="inline-block bg-primary text-white text-sm px-4 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors w-full text-center focus:ring-2 focus:ring-primary focus:outline-none">Lihat Detail</a>
            </div>
        `;
        
        marker.bindPopup(popupContent);
        markerLayer.addLayer(marker);
        bounds.extend([lat, lng]);
    });

    if (useClustering) {
        map.addLayer(markerLayer);
    }

    // Always center the map on the official coordinates
    map.setView([centerLat, centerLng], 14);
    
    // Add Responsive Legend Control at bottomleft (avoids attribution on bottomright)
    const legend = L.control({ position: 'bottomleft' });
    legend.onAdd = function () {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <div class="bg-white p-2.5 md:p-3 rounded-lg md:rounded-xl shadow border border-neutral-200 text-tertiary max-w-[150px] md:max-w-[200px] pointer-events-auto">
                <h4 class="font-heading font-semibold text-xs md:text-sm mb-1.5 text-primary border-b border-neutral-200 pb-1">Legenda</h4>
                <div class="flex flex-col gap-1.5 text-[10px] md:text-xs">
                    <div class="flex items-center gap-2">
                        <img src="${markerIcon}" class="w-3.5 h-5 md:w-4 md:h-6 object-contain shrink-0" alt="Marker UMKM">
                        <span class="font-medium leading-tight">UMKM</span>
                    </div>
                </div>
            </div>
        `;
        L.DomEvent.disableClickPropagation(div);
        L.DomEvent.disableScrollPropagation(div);
        return div;
    };
    legend.addTo(map);
    
    // Fix map rendering issue if container size changes
    setTimeout(() => {
        map.invalidateSize();
    }, 100);
    
    return map;
};

window.initMapPicker = function(containerId, latInputId, lngInputId, currentLat, currentLng) {
    if (!document.getElementById(containerId)) return;
    
    // REFERENCE FINAL
    let defaultLat = -7.390735972846659;
    let defaultLng = 109.76993398369748;

    let center = [defaultLat, defaultLng];
    let zoom = 14;
    let hasExisting = false;

    if (currentLat && currentLng && !isNaN(currentLat) && !isNaN(currentLng)) {
        center = [currentLat, currentLng];
        zoom = 16;
        hasExisting = true;
    }

    const map = L.map(containerId, {
        zoomControl: false
    }).setView(center, zoom);

    L.control.zoom({ position: 'topleft' }).addTo(map);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;
    let locationSource = 'initial';

    const showLocationStatus = (message, type = 'info') => {
        const statusEl = document.getElementById('location-status');
        if (!statusEl) return;
        
        statusEl.className = 'text-xs font-medium mb-2 block p-2.5 rounded-lg border';
        if (type === 'success') {
            statusEl.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
        } else if (type === 'warning') {
            statusEl.classList.add('bg-yellow-50', 'text-yellow-700', 'border-yellow-200');
        } else if (type === 'error') {
            statusEl.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
        } else {
            statusEl.classList.add('bg-blue-50', 'text-blue-700', 'border-blue-200');
        }
        statusEl.innerHTML = message;
    };

    const hideLocationStatus = () => {
        const statusEl = document.getElementById('location-status');
        if (statusEl) statusEl.classList.add('hidden');
    };

    // Centralized function to set location, update inputs and move marker
    const setLocation = (lat, lng, source = 'manual') => {
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            console.error('Invalid coordinates:', lat, lng);
            return;
        }

        locationSource = source;

        document.getElementById(latInputId).value = lat;
        document.getElementById(lngInputId).value = lng;
        
        const latlng = [lat, lng];
        if (marker) {
            marker.setLatLng(latlng);
        } else {
            marker = L.marker(latlng, { draggable: true }).addTo(map);
            marker.on('dragend', function(ev) {
                hideLocationStatus();
                setLocation(ev.target.getLatLng().lat, ev.target.getLatLng().lng, 'manual');
            });
        }
        
        if (source !== 'drag' && source !== 'manual_drag') {
            map.setView(latlng, 16);
        }
    };

    if (hasExisting) {
        marker = L.marker(center, { draggable: true }).addTo(map);
        marker.on('dragend', function(e) {
            hideLocationStatus();
            setLocation(e.target.getLatLng().lat, e.target.getLatLng().lng, 'manual');
        });
    }

    map.on('click', function(e) {
        hideLocationStatus();
        setLocation(e.latlng.lat, e.latlng.lng, 'manual');
    });

    // Handle manual input changes is no longer needed on readonly inputs
    // The paste_coordinate input handles manual coordinate entry.

    // Handle paste coordinate
    const pasteInput = document.getElementById('paste_coordinate');
    const pasteError = document.getElementById('paste_error');
    if (pasteInput) {
        pasteInput.addEventListener('input', (e) => {
            const val = e.target.value.trim();
            if (!val) {
                pasteError.classList.add('hidden');
                return;
            }

            if (val.includes('http') || val.includes('google.com') || val.includes('maps.app.goo.gl')) {
                pasteError.textContent = "Tempel koordinatnya, bukan link Google Maps.";
                pasteError.classList.remove('hidden');
                return;
            }

            const coordRegex = /^([-+]?[0-9]*\.?[0-9]+)\s*,\s*([-+]?[0-9]*\.?[0-9]+)$/;
            const match = val.match(coordRegex);

            if (match) {
                const lat = parseFloat(match[1]);
                const lng = parseFloat(match[2]);

                if (lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    pasteError.classList.add('hidden');
                    setLocation(lat, lng, 'manual');
                } else {
                    pasteError.textContent = "Koordinat di luar jangkauan (Lat: -90 s/d 90, Lng: -180 s/d 180).";
                    pasteError.classList.remove('hidden');
                }
            } else {
                pasteError.textContent = "Format koordinat tidak valid. Contoh: -7.3907359, 109.7699339";
                pasteError.classList.remove('hidden');
            }
        });
    }

    // Button Atur lokasi di peta
    const btnSetLocation = document.getElementById('btn-set-location');
    if (btnSetLocation) {
        btnSetLocation.addEventListener('click', (e) => {
            e.preventDefault();
            if (!marker) {
                map.setView([defaultLat, defaultLng], 14);
                // Optionally we can give a visual cue
            } else {
                map.setView(marker.getLatLng(), 16);
            }
        });
    }

    // Button Gunakan lokasi saya
    const btnMyLocation = document.getElementById('btn-my-location');
    if (btnMyLocation) {
        btnMyLocation.addEventListener('click', (e) => {
            e.preventDefault();
            if ("geolocation" in navigator) {
                // Disable button and show loading state
                const originalText = btnMyLocation.innerHTML;
                btnMyLocation.disabled = true;
                btnMyLocation.innerHTML = 'Mencari lokasi...';
                showLocationStatus('Sedang mencari lokasi Anda...', 'info');

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        // Enable button
                        btnMyLocation.disabled = false;
                        btnMyLocation.innerHTML = originalText;

                        const lat = Number(position.coords.latitude);
                        const lng = Number(position.coords.longitude);
                        const accuracy = Number(position.coords.accuracy);

                        if (Number.isFinite(lat) && Number.isFinite(lng)) {
                            setLocation(lat, lng, 'gps');
                        } else {
                            showLocationStatus('Koordinat GPS tidak valid.', 'error');
                            return;
                        }

                        if (accuracy > 100) {
                            showLocationStatus(`Lokasi ditemukan, namun akurasinya rendah (&plusmn;${Math.round(accuracy)} meter). Geser marker secara manual atau gunakan koordinat dari Google Maps untuk hasil yang lebih akurat.`, 'warning');
                        } else if (accuracy > 50) {
                            showLocationStatus(`Lokasi ditemukan dengan akurasi &plusmn;${Math.round(accuracy)} meter. Periksa kembali posisi marker.`, 'warning');
                        } else {
                            showLocationStatus(`Lokasi ditemukan. Akurasi &plusmn;${Math.round(accuracy)} meter.`, 'success');
                        }
                    },
                    (error) => {
                        // Enable button
                        btnMyLocation.disabled = false;
                        btnMyLocation.innerHTML = originalText;
                        
                        let errorMessage = 'Lokasi tidak dapat diperoleh. Silakan coba lagi.';
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = 'Izin lokasi diblokir untuk situs ini. Buka pengaturan izin situs/browser dan izinkan lokasi, lalu coba lagi.';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = 'Lokasi tidak tersedia. Pastikan layanan lokasi/GPS perangkat aktif dan coba lagi di tempat terbuka.';
                                break;
                            case error.TIMEOUT:
                                errorMessage = 'Pengambilan lokasi terlalu lama. Pastikan lokasi perangkat aktif dan coba lagi.';
                                break;
                        }
                        showLocationStatus(errorMessage, 'error');
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 15000,
                        maximumAge: 0
                    }
                );
            } else {
                showLocationStatus('Browser ini tidak mendukung akses lokasi.', 'error');
            }
        });
    }

    setTimeout(() => {
        map.invalidateSize();
    }, 100);

    return map;
};
