<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, onMounted, computed, watch, nextTick } from 'vue';
import RouteSummaryCard from '@/Components/RouteSummaryCard.vue';
import RouteTimeline from '@/Components/RouteTimeline.vue';
import VisitPanel from '@/Components/VisitPanel.vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import { useI18n } from 'vue-i18n';
import * as bootstrap from 'bootstrap';

defineOptions({ layout: MainLayout });

const { t } = useI18n();

const places = ref([]);
const isLoading = ref(false);
const isGeneratingRoute = ref(false);
const selectedRouteIds = ref([]);
const orderedRoute = ref([]);
const googleMapsUrl = ref('');
const showGuide = ref(false);

// Sesi Kunjungan & Karyawan
const employees = ref([]);
const visitSchedules = ref([]);
const activeTab = ref('leads'); // 'leads' or 'history'
const showAssignModal = ref(false);
const assignForm = ref({ name: '', date: '', employee_id: '' });
const isSubmittingAssign = ref(false);
const isLoadingSchedules = ref(false);
const selectedSchedule = ref(null);

const fetchEmployees = async () => {
    try {
        const response = await axios.get(route('data_jelajah.api.employees'));
        employees.value = response.data.employees;
    } catch (err) {
        console.error('Failed to fetch employees:', err);
    }
};

const fetchSchedules = async () => {
    isLoadingSchedules.value = true;
    try {
        const response = await axios.get(route('data_jelajah.visit-schedules.index'));
        visitSchedules.value = response.data.schedules;
    } catch (err) {
        console.error('Failed to fetch visit schedules:', err);
    } finally {
        isLoadingSchedules.value = false;
    }
};

const openAssignModal = () => {
    const today = new Date().toISOString().split('T')[0];
    assignForm.value = {
        name: `Kunjungan - ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}`,
        date: today,
        employee_id: ''
    };
    showAssignModal.value = true;
};

const submitAssignment = async () => {
    if (!assignForm.value.employee_id) {
        Swal.fire({ title: 'Peringatan', text: 'Silakan pilih karyawan terlebih dahulu.', icon: 'warning' });
        return;
    }
    isSubmittingAssign.value = true;
    try {
        const response = await axios.post(route('data_jelajah.visit-schedules.store'), {
            name: assignForm.value.name,
            date: assignForm.value.date,
            employee_id: assignForm.value.employee_id,
            place_ids: orderedRoute.value.map(p => p.id),
            total_distance: parseFloat(totalDistance.value),
            estimated_cost: parseFloat(estimatedCost.value)
        });

        if (response.data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#10b981'
            });
            showAssignModal.value = false;
            activeTab.value = 'history';
            fetchSchedules();
            clearRouteSelection();
        }
    } catch (err) {
        console.error('Failed to submit assignment:', err);
        Swal.fire({
            title: 'Gagal!',
            text: err.response?.data?.message || 'Gagal menyimpan penugasan sesi kunjungan.',
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isSubmittingAssign.value = false;
    }
};

const deleteSchedule = async (scheduleId) => {
    const confirm = await Swal.fire({
        title: 'Hapus Sesi Kunjungan?',
        text: 'Sesi kunjungan dan data progress-nya akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    });

    if (!confirm.isConfirmed) return;

    try {
        const response = await axios.delete(route('data_jelajah.visit-schedules.destroy', scheduleId));
        if (response.data.success) {
            Swal.fire({
                title: 'Dihapus!',
                text: response.data.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            
            if (selectedSchedule.value && selectedSchedule.value.id === scheduleId) {
                clearActiveSchedule();
            }
            fetchSchedules();
        }
    } catch (err) {
        console.error('Failed to delete schedule:', err);
        Swal.fire({
            title: 'Gagal!',
            text: 'Gagal menghapus sesi kunjungan.',
            icon: 'error'
        });
    }
};

const viewScheduleOnMap = (schedule) => {
    selectedSchedule.value = schedule;
    const mappedRoute = schedule.visits.map(v => {
        return {
            id: v.user_place_id,
            name: v.user_place?.master_place?.name || 'Lokasi',
            phone: v.user_place?.master_place?.phone || '',
            address: v.user_place?.master_place?.address || '',
            latitude: v.user_place?.master_place?.latitude,
            longitude: v.user_place?.master_place?.longitude,
            visit_status: v.status,
            visit_id: v.id
        };
    });
    
    selectedRouteIds.value = mappedRoute.map(p => p.id);
    orderedRoute.value = mappedRoute;
    googleMapsUrl.value = 'https://www.google.com/maps/dir/' + mappedRoute.map(p => `${p.latitude},${p.longitude}`).join('/');
    
    plotMarkers();
    drawRoutePolyline();
};

const clearActiveSchedule = () => {
    selectedSchedule.value = null;
    clearRouteSelection();
};

// Map instances
let map = null;
let markers = {};
let polyline = null;
let L = null;

// Dynamic Leaflet Loader
const loadLeaflet = () => {
    return new Promise((resolve) => {
        if (window.L) {
            resolve(window.L);
            return;
        }

        const css = document.createElement('link');
        css.rel = 'stylesheet';
        css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        css.crossOrigin = '';
        document.head.appendChild(css);

        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.crossOrigin = '';
        script.onload = () => {
            resolve(window.L);
        };
        document.head.appendChild(script);
    });
};

const createSvgIcon = (color, number = null) => {
    const numberHtml = number !== null ? `
        <text x="50%" y="45%" font-size="10" font-weight="bold" fill="#ffffff" text-anchor="middle" dominant-baseline="middle">
            ${number}
        </text>
    ` : `
        <circle cx="12" cy="10" r="4" fill="#ffffff"/>
    `;

    const svg = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="30" height="38">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="${color}"/>
            ${numberHtml}
        </svg>
    `;

    return L.divIcon({
        html: svg,
        className: 'custom-leaflet-svg-icon',
        iconSize: [30, 38],
        iconAnchor: [15, 38],
        popupAnchor: [0, -34]
    });
};

const initMap = async () => {
    L = await loadLeaflet();
    
    // Default center Indonesia
    map = L.map('leaflet-map-canvas', {
        zoomControl: false
    }).setView([-2.548926, 118.0148634], 5);

    // Zoom control position
    L.control.zoom({
        position: 'bottomright'
    }).addTo(map);

    // Premium light voyager base map style
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    await fetchMapData();
};

const fetchMapData = async () => {
    isLoading.value = true;
    try {
        const response = await axios.get(route('data_jelajah.map.data'));
        places.value = response.data;
        plotMarkers();
    } catch (err) {
        console.error('Failed to fetch map data:', err);
        Swal.fire({
            title: t('alert.map.fetch_failed.title'),
            text: t('alert.map.fetch_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

const plotMarkers = () => {
    if (!map || !L) return;

    // Clear existing markers
    Object.values(markers).forEach(m => m.remove());
    markers = {};

    if (places.value.length === 0) return;

    const group = [];
    places.value.forEach(p => {
        const isSelected = selectedRouteIds.value.includes(p.id);
        const routeIndex = isSelected ? selectedRouteIds.value.indexOf(p.id) + 1 : null;
        
        // Pin color logic based on selection and visit status
        let pinColor = '#94a3b8'; // Default unselected
        if (isSelected) {
            if (p.visit_status === 'completed') pinColor = '#10b981'; // emerald
            else if (p.visit_status === 'in_progress') pinColor = '#f59e0b'; // amber
            else if (p.visit_status === 'pending' || p.visit_status === 'cancelled') pinColor = '#ef4444'; // red
            else pinColor = '#3b82f6'; // blue for queued/selected
        }

        const icon = createSvgIcon(pinColor, routeIndex);

        const m = L.marker([p.latitude, p.longitude], { icon });
        
        // Custom Popup HTML matching premium UI
        const popupContent = `
            <div class="p-2 custom-popup-card" style="min-width: 220px;">
                <h6 class="fw-bold mb-1 text-slate-800">${p.name}</h6>
                <div class="small text-muted mb-2"><i class="feather feather-map-pin me-1"></i>${p.address || '-'}</div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-gold text-dark"><i class="feather feather-phone me-1"></i>${p.phone || '-'}</span>
                    ${p.rating ? `<span class="badge bg-light text-warning"><i class="feather feather-star me-1 fill-warning"></i>${p.rating}</span>` : ''}
                </div>
                ${p.notes ? `<div class="p-2 bg-light rounded text-slate-700 small border-start border-3 border-amber-500 mb-2">${p.notes}</div>` : ''}
                <button onclick="window.vueMapToggleRoute(${p.id})" class="btn ${isSelected ? 'btn-danger' : 'btn-emerald'} btn-sm w-100 py-1 fw-bold rounded-3">
                    ${isSelected ? '<i class="feather feather-minus-circle me-1"></i> ' + t('DataJelajah.map_page.btn_remove_route') : '<i class="feather feather-plus-circle me-1"></i> ' + t('DataJelajah.map_page.btn_add_route')}
                </button>
            </div>
        `;

        m.bindPopup(popupContent);
        m.addTo(map);
        markers[p.id] = m;
        group.push([p.latitude, p.longitude]);
    });

    // Auto fit map bounds if not drawing route polyline
    if (orderedRoute.value.length === 0 && group.length > 0) {
        map.fitBounds(L.latLngBounds(group), { padding: [40, 40] });
    }
};

// Bind toggle to window object to capture popup button clicks safely
window.vueMapToggleRoute = (id) => {
    toggleRouteSelection(id);
};

const toggleRouteSelection = (id) => {
    const idx = selectedRouteIds.value.indexOf(id);
    if (idx > -1) {
        selectedRouteIds.value.splice(idx, 1);
    } else {
        selectedRouteIds.value.push(id);
    }
    
    // Re-plot & update current active polyline
    plotMarkers();
    if (orderedRoute.value.length > 0) {
        // Recalculate route automatically if sequence changes
        handleGenerateRoute(false);
    }
};

const clearRouteSelection = () => {
    selectedRouteIds.value = [];
    orderedRoute.value = [];
    googleMapsUrl.value = '';
    if (polyline) {
        polyline.remove();
        polyline = null;
    }
    plotMarkers();
};

const handleGenerateRoute = async (showAlert = true) => {
    if (selectedRouteIds.value.length < 2) {
        Swal.fire({
            title: t('alert.map.min_location.title'),
            text: t('alert.map.min_location.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    if (showAlert) {
        const confirm = await Swal.fire({
            title: `<div class="fw-bold text-slate-800">${t('alert.map.generate_confirm.title')}</div>`,
            html: `
                <div class="text-start mt-3">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-soft-emerald text-emerald rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="feather feather-map fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Optimasi Rute Cerdas</h6>
                            <p class="text-muted small mb-0">${t('alert.map.generate_confirm.html_desc')}</p>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded-3 border border-light-2 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold"><i class="feather feather-map-pin me-1"></i> Total Titik Kunjungan</span>
                            <span class="badge bg-white border text-dark fs-6 shadow-sm">${selectedRouteIds.value.length} Lokasi</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top border-light-2 pt-2">
                            <span class="text-muted small fw-semibold"><i class="feather feather-zap text-gold me-1"></i> Biaya AI Processing</span>
                            <span class="badge fs-6 shadow-sm" style="background-color: rgba(245, 158, 11, 0.15); color: #d97706 !important;">${selectedRouteIds.value.length * 148} Saldo AI</span>
                        </div>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: `<i class="feather feather-zap me-1"></i> ${t('alert.map.generate_confirm.confirm_btn')}`,
            cancelButtonText: `<span class="text-slate-700">${t('alert.map.generate_confirm.cancel_btn')}</span>`,
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg',
                confirmButton: 'btn btn-emerald rounded-pill px-4 fw-bold shadow-sm',
                cancelButton: 'btn btn-light rounded-pill px-4 fw-bold ms-2'
            },
            buttonsStyling: false
        });
        if (!confirm.isConfirmed) return;
    }

    isGeneratingRoute.value = true;
    try {
        const response = await axios.post(route('data_jelajah.map.route'), {
            ids: selectedRouteIds.value
        });
        // After receiving route, compute total distance and cost
        computeRouteMetrics();

        if (response.data.success) {
            orderedRoute.value = response.data.route;
            googleMapsUrl.value = response.data.google_maps_url;
            
            // Draw Route Polyline
            drawRoutePolyline();

            if (showAlert) {
                Swal.fire({
                    title: t('alert.map.generate_success.title'),
                    text: response.data.message,
                    icon: 'success',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        }
    } catch (err) {
        console.error('Failed to generate route:', err);
        Swal.fire({
            title: t('alert.map.generate_failed.title'),
            text: err.response?.data?.message || t('alert.map.generate_failed.default_text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isGeneratingRoute.value = false;
    }
};

const drawRoutePolyline = () => {
    if (!map || !L || orderedRoute.value.length === 0) return;

    if (polyline) {
        polyline.remove();
    }

    const pathCoordinates = orderedRoute.value.map(p => [p.latitude, p.longitude]);
    
    // Draw smooth glow polyline
    polyline = L.polyline(pathCoordinates, {
        color: '#10b981',
        weight: 4,
        opacity: 0.8,
        dashArray: '8, 8',
        lineJoin: 'round'
    }).addTo(map);

    map.fitBounds(polyline.getBounds(), { padding: [50, 50] });

    // Update marker pins to reflect final optimal numbers
    const newRouteIds = orderedRoute.value.map(p => p.id);
    selectedRouteIds.value = newRouteIds;
    plotMarkers();
    // Recalculate metrics after drawing
    computeRouteMetrics();
};

const focusMarker = (lat, lng, id) => {
    if (!map) return;
    map.setView([lat, lng], 16);
    if (markers[id]) {
        markers[id].openPopup();
    }
};

onMounted(() => {
    nextTick(() => {
        initMap();
        fetchEmployees();
        fetchSchedules();
    });
});

// Computed metrics for route summary
const totalDistance = computed(() => {
    if (orderedRoute.value.length === 0) return 0;
    let distance = 0;
    for (let i = 1; i < orderedRoute.value.length; i++) {
        const a = orderedRoute.value[i - 1];
        const b = orderedRoute.value[i];
        
        // Haversine formula for accurate geographical distance
        const R = 6371; // Earth's radius in km
        const dLat = (b.latitude - a.latitude) * Math.PI / 180;
        const dLon = (b.longitude - a.longitude) * Math.PI / 180;
        const lat1 = a.latitude * Math.PI / 180;
        const lat2 = b.latitude * Math.PI / 180;
        
        const h = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1) * Math.cos(lat2) * 
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1-h)); 
        distance += R * c;
    }
    return distance.toFixed(2);
});

// Visit Panel State
const selectedVisitPlace = ref(null);

function openVisitPanel(place) {
    selectedVisitPlace.value = place;
    // Show the offcanvas using bootstrap JS
    nextTick(() => {
        const offcanvasElement = document.getElementById('visitPanelOffcanvas');
        if (offcanvasElement) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement) || new bootstrap.Offcanvas(offcanvasElement);
            bsOffcanvas.show();
        }
    });
}

function handleVisitUpdated(placeId, newStatus) {
    // Update local places data
    const idx = orderedRoute.value.findIndex(p => p.id === placeId);
    if (idx !== -1) orderedRoute.value[idx].visit_status = newStatus;
    
    const pIdx = places.value.findIndex(p => p.id === placeId);
    if (pIdx !== -1) places.value[pIdx].visit_status = newStatus;
    
    plotMarkers(); // Redraw map to update pin color
}

const estimatedCost = computed(() => {
    // Estimasi biaya transportasi/BBM rata-rata Rp 2.500 per km
    return (totalDistance.value * 2500).toFixed(0);
});

function computeRouteMetrics() {
    // Trigger recomputation by accessing computed values
    totalDistance.value; // noop to ensure reactivity
    estimatedCost.value;
}

function exportRoute() {
    if (!orderedRoute.value.length) return;
    
    // Add loading state using SweetAlert
    Swal.fire({
        title: 'Mengekspor...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Export as Excel (PDF option could be added)
    axios.post(route('data_jelajah.map.export'), { 
        format: 'excel', 
        ids: orderedRoute.value.map(p => p.id) 
    }, { responseType: 'blob' })
        .then(res => {
            Swal.close();
            const url = window.URL.createObjectURL(new Blob([res.data]));
            const link = document.createElement('a');
            link.href = url;
            link.setAttribute('download', 'Rute_Kunjungan_Sales.xlsx');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        })
        .catch(err => {
            console.error('Export failed', err);
            Swal.close();
            Swal.fire({ title: t('alert.map.export_failed.title'), text: err.message, icon: 'error' });
        });
}

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 'completed': return 'bg-soft-emerald text-emerald';
        case 'in_progress': return 'bg-soft-warning text-warning';
        case 'cancelled': return 'bg-soft-danger text-danger';
        default: return 'bg-light text-muted';
    }
};

const getStatusLabel = (status) => {
    switch (status) {
        case 'completed': return 'Selesai';
        case 'in_progress': return 'Sedang Jalan';
        case 'cancelled': return 'Dibatalkan';
        default: return 'Menunggu';
    }
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};

const getScheduleProgress = (schedule) => {
    if (!schedule.visits || schedule.visits.length === 0) return 0;
    const completed = schedule.visits.filter(v => v.status === 'completed' || v.status === 'cancelled').length;
    return Math.round((completed / schedule.visits.length) * 100);
};

const getCompletedCount = (schedule) => {
    if (!schedule.visits) return 0;
    return schedule.visits.filter(v => v.status === 'completed').length;
};
</script>

<template>
    <Head :title="t('DataJelajah.map_page.head_title')" />
    <div class="page-wrapper dashboard-modern" style="padding-bottom: 0 !important; padding-left: 0 !important; padding-right: 0 !important; overflow: hidden !important;">
        <div class="d-flex h-100 flex-column flex-lg-row position-relative" style="min-height: calc(100vh - 60px);">
            <!-- Map Container Area -->
            <div class="flex-grow-1 position-relative h-100 min-vh-50">
                <div id="leaflet-map-canvas" class="w-100 h-100 position-absolute top-0 bottom-0 start-0 end-0"></div>
                
                <!-- Overlay Floating Page Info Card -->
                <div class="position-absolute top-0 start-0 m-3 z-3 bg-glass p-3 rounded-4 shadow-sm border border-light-2 max-w-sm d-none d-sm-block">
                    <h5 class="fw-bold text-gradient mb-1">{{ t('DataJelajah.map_page.page_title') }}</h5>
                    <p class="text-muted small mb-0">{{ t('DataJelajah.map_page.page_subtitle') }}</p>
                </div>
            </div>

            <!-- Sidebar Control Panel -->
            <div class="map-sidebar bg-glass border-start border-light-2 d-flex flex-column z-3">
                <!-- Sidebar Header -->
                <div class="p-4 border-bottom border-light-2">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h4 class="fw-bold text-gradient mb-0">{{ t('DataJelajah.map_page.target_title') }}</h4>
                        <button v-if="selectedRouteIds.length > 0" @click="clearRouteSelection" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold d-flex align-items-center bg-white shadow-sm transition-all" style="font-size: 12px;">
                            <i class="feather feather-rotate-ccw me-1"></i> {{ t('DataJelajah.map_page.btn_reset') }}
                        </button>
                    </div>
                    <p class="text-muted small mb-3">{{ t('DataJelajah.map_page.target_subtitle') }}</p>

                    <!-- Tab Switcher -->
                    <div class="d-flex bg-slate-100 p-1 rounded-pill border border-slate-200 mb-2">
                        <button @click="activeTab = 'leads'" 
                                :class="activeTab === 'leads' ? 'btn-gold shadow-sm text-white fw-bold' : 'text-slate-500'" 
                                class="btn btn-sm flex-grow-1 border-0 py-2 rounded-pill text-center transition-all" 
                                style="font-size: 13px;">
                            <i class="feather feather-map-pin me-1"></i> Kunjungan Baru
                        </button>
                        <button @click="activeTab = 'history'" 
                                :class="activeTab === 'history' ? 'btn-gold shadow-sm text-white fw-bold' : 'text-slate-500'" 
                                class="btn btn-sm flex-grow-1 border-0 py-2 rounded-pill text-center transition-all" 
                                style="font-size: 13px;">
                            <i class="feather feather-clock me-1"></i> Riwayat Sesi
                        </button>
                    </div>
                </div>

                <!-- Sidebar Body (Places List / Sessions History) -->
                <div class="flex-grow-1 overflow-y-auto p-4 d-flex flex-column gap-3">
                    
                    <!-- Leads / Kunjungan Baru Tab -->
                    <div v-if="activeTab === 'leads'" class="d-flex flex-column gap-3">
                        <!-- Loading state -->
                        <div v-if="isLoading" class="text-center py-5">
                            <div class="spinner-border text-gold" role="status">
                                <span class="visually-hidden">{{ t('DataJelajah.map_page.loading') }}</span>
                            </div>
                        </div>

                        <div v-else-if="places.length === 0" class="py-4 px-2 animate__animated animate__fadeIn">
                            <div class="text-center mb-4">
                                <div class="empty-icon mb-3"><i class="feather feather-map text-gold" style="font-size: 3rem;"></i></div>
                                <h6 class="fw-bold text-slate-800">Peta Kanvas Kosong</h6>
                                <p class="text-muted small px-3">{{ t('DataJelajah.map_page.empty_title') }}</p>
                            </div>
                            
                            <!-- Guide section for Map -->
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-slate-800 border-slate-700 mt-4 text-start">
                                <div class="card-header bg-slate-900 border-0 pt-4 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                                    <div>
                                        <h5 class="fw-bold mb-0 text-gold">
                                            <i class="feather feather-help-circle me-2"></i> {{ t('DataJelajah.map_page.guide.title') }}
                                        </h5>
                                        <p class="text-slate-400 small mt-1 mb-0">{{ t('DataJelajah.map_page.guide.subtitle') }}</p>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                        <i class="feather fs-4" :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                                    </button>
                                </div>
                                <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                                    <div class="row g-4">
                                        <div class="col-md-6 col-lg-3">
                                            <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                                <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">1</span> {{ t('DataJelajah.map_page.guide.card1_title') }}</h6>
                                                <p class="small text-slate-400 mb-0">{{ t('DataJelajah.map_page.guide.card1_desc') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3">
                                            <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                                <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">2</span> {{ t('DataJelajah.map_page.guide.card2_title') }}</h6>
                                                <p class="small text-slate-400 mb-0">{{ t('DataJelajah.map_page.guide.card2_desc') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3">
                                            <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                                <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">3</span> {{ t('DataJelajah.map_page.guide.card3_title') }}</h6>
                                                <p class="small text-slate-400 mb-0">{{ t('DataJelajah.map_page.guide.card3_desc') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3">
                                            <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                                <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">4</span> {{ t('DataJelajah.map_page.guide.card4_title') }}</h6>
                                                <p class="small text-slate-400 mb-0">{{ t('DataJelajah.map_page.guide.card4_desc') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ordered List of Generated Routes -->
                        <div v-else-if="orderedRoute.length > 0" class="animate__animated animate__fadeIn">
                            <RouteSummaryCard :totalPoints="orderedRoute.length" :totalDistance="totalDistance" :estimatedCost="estimatedCost" @export="exportRoute" @assign="openAssignModal" />
                            <RouteTimeline :orderedRoute="orderedRoute" @focus="focusMarker" @open-visit="openVisitPanel" />
                        </div>

                        <!-- Leads Picker View -->
                        <div v-else class="d-flex flex-column gap-2">
                            <!-- Section header -->
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="fw-semibold text-slate-700 small">
                                    <i class="feather feather-database me-1 text-muted" style="font-size:12px;"></i>
                                    {{ t('DataJelajah.map_page.list_title') }}
                                </div>
                                <span class="badge rounded-pill bg-soft-gold text-amber fw-bold px-2">{{ t('DataJelajah.map_page.list_prospect', { count: places.length }) }}</span>
                            </div>

                            <div v-for="p in places" :key="p.id"
                                 class="lead-card-item rounded-3 border cursor-pointer"
                                 :class="selectedRouteIds.includes(p.id) ? 'border-emerald selected-card' : 'border-light-2 bg-white'"
                                 @click="toggleRouteSelection(p.id)">

                                <div class="d-flex align-items-stretch">
                                    <!-- Left accent bar + sequence number -->
                                    <div class="lead-card-accent d-flex align-items-center justify-content-center flex-shrink-0"
                                         :class="selectedRouteIds.includes(p.id) ? 'bg-emerald' : 'bg-light-3'">
                                        <span v-if="selectedRouteIds.includes(p.id)" class="text-white fw-bold" style="font-size:11px;">
                                            {{ selectedRouteIds.indexOf(p.id) + 1 }}
                                        </span>
                                        <i v-else class="feather feather-map-pin text-muted" style="font-size:11px;"></i>
                                    </div>

                                    <!-- Card body -->
                                    <div class="flex-grow-1 min-w-0 p-2 px-3">
                                        <div class="fw-bold text-truncate mb-1" style="font-size:13px; color:#1e293b;">{{ p.name }}</div>
                                        <div class="text-muted text-truncate mb-2" style="font-size:11px; line-height:1.4;">
                                            {{ p.address || '-' }}
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="phone-badge">
                                                <i class="feather feather-phone" style="font-size:10px; margin-right:3px;"></i>{{ p.phone || '-' }}
                                            </span>
                                            <span v-if="p.rating" class="rating-badge">
                                                ★ {{ p.rating }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    </div>

                    <!-- Riwayat Sesi Tab View -->
                    <div v-if="activeTab === 'history'" class="animate__animated animate__fadeIn d-flex flex-column gap-3">
                        <div v-if="isLoadingSchedules" class="text-center py-5">
                            <div class="spinner-border text-gold" role="status">
                                <span class="visually-hidden">Memuat...</span>
                            </div>
                        </div>

                        <div v-else-if="visitSchedules.length === 0" class="text-center py-5">
                            <div class="empty-icon mb-3"><i class="feather feather-clock text-muted fs-1"></i></div>
                            <p class="text-muted small">Belum ada riwayat sesi kunjungan.</p>
                        </div>

                        <div v-else v-for="sch in visitSchedules" :key="sch.id" 
                             class="session-card rounded-4 border p-3 cursor-pointer transition-all position-relative"
                             :class="selectedSchedule && selectedSchedule.id === sch.id ? 'border-amber shadow-amber bg-glass-amber' : 'border-light-2 bg-white bg-glass'"
                             @click="viewScheduleOnMap(sch)">
                            
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fw-bold text-slate-800 text-truncate me-2" style="font-size: 14px;">{{ sch.name }}</span>
                                <span :class="getStatusBadgeClass(sch.status)" class="badge px-2 py-1 rounded-pill" style="font-size: 10px;">
                                    {{ getStatusLabel(sch.status) }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center text-muted mb-3" style="font-size: 11.5px;">
                                <i class="feather feather-user me-1 text-gold"></i>
                                <span class="fw-medium text-slate-700 me-2 text-truncate" style="max-width: 140px;">{{ sch.employee?.name || 'Karyawan' }}</span>
                                <span class="mx-1">•</span>
                                <i class="feather feather-calendar mx-1"></i>
                                <span>{{ formatDate(sch.date) }}</span>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1 text-slate-600" style="font-size: 11px;">
                                    <span>Progress Kunjungan</span>
                                    <span class="fw-bold">{{ getCompletedCount(sch) }} / {{ sch.visits?.length || 0 }} Titik</span>
                                </div>
                                <div class="progress" style="height: 6px; border-radius: 10px; background-color: #f1f5f9;">
                                    <div class="progress-bar" role="progressbar" 
                                         :style="{ width: getScheduleProgress(sch) + '%' }" 
                                         :class="sch.status === 'completed' ? 'bg-emerald' : 'bg-gold'" 
                                         aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-light-2">
                                <button v-if="selectedSchedule && selectedSchedule.id === sch.id" @click.stop="clearActiveSchedule" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-bold font-xsmall bg-white">
                                    <i class="feather feather-eye-off me-1"></i> Tutup Rute
                                </button>
                                <button v-else @click.stop="viewScheduleOnMap(sch)" class="btn btn-sm btn-soft-gold rounded-pill px-3 py-1 fw-bold font-xsmall">
                                    <i class="feather feather-map me-1"></i> Pantau Rute
                                </button>
                                
                                <button @click.stop="deleteSchedule(sch.id)" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2 d-flex align-items-center justify-content-center hover-scale shadow-sm bg-white" style="width:30px; height:30px;">
                                    <i class="feather feather-trash-2" style="font-size:12px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Footer Action Panel -->
                <div v-if="activeTab === 'leads' && orderedRoute.length === 0 && selectedRouteIds.length >= 2" class="p-4 border-top border-light-2 bg-white">
                    <button @click="handleGenerateRoute(true)" :disabled="isGeneratingRoute" class="btn btn-gold w-100 py-3 fw-bold rounded-4 shadow-sm animate__animated animate__pulse">
                        <span v-if="isGeneratingRoute">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> {{ t('DataJelajah.map_page.btn_generating') }}
                        </span>
                        <span v-else>
                            <i class="feather feather-zap me-1"></i> {{ t('DataJelajah.map_page.btn_generate') }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
        
    <!-- Modal Penugasan Sesi Kunjungan (Glassmorphic Modal Overlay) -->
        <div v-if="showAssignModal" class="modal-overlay d-flex align-items-center justify-content-center z-5">
            <div class="modal-card bg-glass rounded-4 shadow-lg p-4 border border-light-2 animate__animated animate__zoomIn animate__faster" style="width: 480px; max-width: 90%;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-soft-emerald text-emerald rounded-circle p-2 me-3">
                            <i class="feather feather-user-plus fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-slate-800 mb-0">Tugaskan Rute</h5>
                            <p class="text-muted small mb-0">Kirim rute kunjungan ini ke sales/karyawan</p>
                        </div>
                    </div>
                    <button @click="showAssignModal = false" class="btn-close shadow-none border-0" aria-label="Close"></button>
                </div>

                <form @submit.prevent="submitAssignment">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-slate-700 small">Nama Sesi Kunjungan</label>
                        <input v-model="assignForm.name" type="text" class="form-control rounded-3 border-light-2 px-3 py-2" placeholder="Masukkan nama sesi" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-slate-700 small">Tanggal Penugasan</label>
                        <input v-model="assignForm.date" type="date" class="form-control rounded-3 border-light-2 px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-slate-700 small">Pilih Karyawan / Sales</label>
                        <select v-model="assignForm.employee_id" class="form-select rounded-3 border-light-2 px-3 py-2" required>
                            <option value="" disabled selected>-- Pilih Karyawan --</option>
                            <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                {{ emp.name }} <span v-if="emp.position">({{ emp.position }})</span>
                            </option>
                        </select>
                        <div v-if="employees.length === 0" class="text-danger small mt-1">
                            * Belum ada data karyawan absensi. Tambahkan karyawan terlebih dahulu di menu Absensi/HRD.
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" @click="showAssignModal = false" class="btn btn-light rounded-pill px-4 flex-grow-1 fw-semibold py-2">
                            Batal
                        </button>
                        <button type="submit" :disabled="isSubmittingAssign" class="btn btn-emerald rounded-pill px-4 flex-grow-1 fw-bold py-2">
                            <span v-if="isSubmittingAssign">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengirim...
                            </span>
                            <span v-else>
                                Kirim Tugas
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <VisitPanel :place="selectedVisitPlace" @updated="handleVisitUpdated" />
</template>

<style scoped>
/* Page & Map Layout */
.min-vh-50 {
    min-height: 50vh;
}

@media(min-width: 992px) {
    .map-sidebar {
        width: 380px;
        min-width: 380px;
        height: calc(100vh - 60px);
    }
}

.map-sidebar {
    width: 100%;
}

#leaflet-map-canvas {
    background-color: #f1f5f9;
}

/* Timeline Custom Styles */
.vertical-timeline {
    border-left: 2px dashed #e2e8f0;
}

.timeline-item {
    padding-left: 12px;
}

.timeline-badge {
    width: 24px;
    height: 24px;
    left: -2px;
    top: 0;
    box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
}

.hover-timeline:hover h6 {
    color: #10b981 !important;
}

/* Leads Card Panel */
.lead-card-item {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.lead-card-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px -4px rgba(0, 0, 0, 0.08);
}

.selected-card {
    background-color: rgba(16, 185, 129, 0.04) !important;
    box-shadow: 0 0 0 1.5px #10b981 inset, 0 4px 12px rgba(16, 185, 129, 0.12);
}

/* Left accent strip */
.lead-card-accent {
    width: 32px;
    min-width: 32px;
    font-size: 11px;
    font-weight: 700;
    transition: background-color 0.2s ease;
}

.bg-light-3 {
    background-color: #f8fafc !important;
}

/* Phone pill */
.phone-badge {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    border: 1px solid #fcd34d;
    font-family: monospace;
    letter-spacing: 0.02em;
    white-space: nowrap;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Rating pill */
.rating-badge {
    display: inline-flex;
    align-items: center;
    background: #fffbeb;
    color: #b45309;
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 20px;
    border: 1px solid #fde68a;
}

/* Section count badge */
.bg-soft-gold {
    background-color: rgba(245, 158, 11, 0.12) !important;
}

.text-amber {
    color: #b45309 !important;
}

.border-emerald {
    border-color: #10b981 !important;
}

.bg-soft-emerald {
    background-color: rgba(16, 185, 129, 0.05) !important;
}

.text-emerald {
    color: #10b981 !important;
}

.bg-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}

/* Premium Obsidian Amber styling */
.text-gradient {
    background: linear-gradient(45deg, #1e293b, #d97706);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.text-gold {
    color: #f59e0b !important;
}

.bg-gold {
    background-color: #f59e0b !important;
}

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
}

.border-slate-700 {
    border-color: #334155 !important;
}

.text-slate-400 {
    color: #94a3b8 !important;
}

.text-slate-500 {
    color: #64748b !important;
}

.bg-slate-100 {
    background-color: #f1f5f9 !important;
}

.border-slate-200 {
    border-color: #e2e8f0 !important;
}

.bg-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
}

.border-light-2 {
    border-color: #f1f5f9 !important;
}

.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.25) !important;
}

.btn-gold:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4) !important;
}

.btn-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25) !important;
}

.btn-emerald:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4) !important;
}

.bg-gold {
    background-color: #f59e0b !important;
}

.bg-soft-emerald {
    background-color: rgba(16, 185, 129, 0.08) !important;
}

.fill-warning {
    fill: #f59e0b;
}

.text-slate-800 {
    color: #1e293b !important;
}

.text-slate-700 {
    color: #334155 !important;
}

.x-small {
    font-size: 10px;
}

.check-emerald:checked {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
}

.max-w-sm {
    max-width: 320px;
}

.cursor-pointer {
    cursor: pointer;
}

/* Modal Penugasan Custom */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(8px);
    z-index: 1060;
}

.modal-card {
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.z-5 {
    z-index: 1060 !important;
}

.font-xsmall {
    font-size: 11px !important;
}

.btn-soft-gold {
    background-color: rgba(245, 158, 11, 0.08) !important;
    color: #d97706 !important;
    border: 1px solid rgba(245, 158, 11, 0.15) !important;
}

.btn-soft-gold:hover {
    background-color: rgba(245, 158, 11, 0.15) !important;
    color: #b45309 !important;
}

.border-amber {
    border-color: #f59e0b !important;
}

.shadow-amber {
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.12) !important;
}

.bg-glass-amber {
    background-color: rgba(245, 158, 11, 0.02) !important;
}

.hover-scale {
    transition: transform 0.2s ease;
}

.hover-scale:hover {
    transform: scale(1.08);
}

.session-card {
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.session-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.08);
}

.bg-soft-warning {
    background-color: rgba(245, 158, 11, 0.12) !important;
}

.bg-soft-danger {
    background-color: rgba(239, 68, 68, 0.12) !important;
}
</style>

<style>
/* Leaflet Custom Marker and Popup Styling */
.custom-leaflet-svg-icon {
    background: transparent !important;
    border: none !important;
}

.custom-leaflet-svg-icon svg {
    filter: drop-shadow(0px 3px 6px rgba(0,0,0,0.3));
    transition: transform 0.2s ease;
}

.custom-leaflet-svg-icon:hover svg {
    transform: scale(1.15);
}

.leaflet-popup-content-wrapper {
    border-radius: 16px !important;
    padding: 6px !important;
    border: 1px solid #f1f5f9;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
}

.leaflet-popup-tip {
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
}
</style>
