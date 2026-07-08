<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Kalender Konten</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Sosial Media</li>
                            <li class="breadcrumb-item active">Kalender</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <FullCalendar :options="calendarOptions" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Detail Modal (Simple manually using Bootstrap) -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="eventModalLabel">Detail Postingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4" v-if="selectedEvent">
                    <div class="mb-3">
                        <div class="d-flex gap-2 mb-2">
                            <span v-for="platform in selectedEvent.extendedProps.platforms" :key="platform" class="badge bg-primary-light text-primary">
                                {{ platform }}
                            </span>
                            <span :class="['badge', selectedEvent.extendedProps.status === 'posted' ? 'bg-success-light text-success' : 'bg-info-light text-info']">
                                {{ selectedEvent.extendedProps.status === 'posted' ? 'Terkirim' : 'Terjadwal' }}
                            </span>
                        </div>
                        <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i> {{ formatDate(selectedEvent.start) }}</p>
                    </div>
                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div v-html="selectedEvent.extendedProps.content"></div>
                    </div>
                    <div class="d-grid">
                        <button type="button" class="btn btn-primary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

const props = defineProps({
    events: Array
});

const selectedEvent = ref(null);

const calendarOptions = {
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: props.events,
    editable: true,
    selectable: true,
    selectMirror: true,
    dayMaxEvents: true,
    weekends: true,
    eventClick: (info) => {
        selectedEvent.value = info.event;
        const modalElement = document.getElementById('eventModal');
        if (modalElement) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            modal.show();
        }
    },
    eventDrop: (info) => {
        handleEventResizeOrDrop(info);
    },
    eventResize: (info) => {
        handleEventResizeOrDrop(info);
    }
};

const handleEventResizeOrDrop = (info) => {
    const event = info.event;
    
    Swal.fire({
        title: 'Ubah Jadwal?',
        text: `Pindahkan postingan ke ${formatDate(event.start)}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Ubah!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('sm_panel.calendar.reschedule', event.id), {
                scheduled_at: event.start.toISOString().slice(0, 19).replace('T', ' ')
            }, {
                onSuccess: () => {
                    Swal.fire('Berhasil', 'Jadwal berhasil diperbarui', 'success');
                },
                onError: () => {
                    info.revert();
                    Swal.fire('Gagal', 'Terjadi kesalahan saat mengubah jadwal', 'error');
                }
            });
        } else {
            info.revert();
        }
    });
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<style>
.fc .fc-toolbar-title {
    font-size: 1.25rem;
    font-weight: 700;
}

.fc .fc-button-primary {
    background-color: #2563eb;
    border-color: #2563eb;
}

.fc .fc-button-primary:hover {
    background-color: #1d4ed8;
    border-color: #1d4ed8;
}

.fc .fc-button-primary:disabled {
    background-color: #93c5fd;
    border-color: #93c5fd;
}

.fc .fc-daygrid-event {
    border-radius: 4px;
    padding: 2px 5px;
    font-size: 0.85rem;
    border: none;
}

.event-facebook { background-color: #1877F2 !important; color: white !important; }
.event-instagram { background-color: #E4405F !important; color: white !important; }
.event-twitter { background-color: #1DA1F2 !important; color: white !important; }
.event-tiktok { background-color: #000000 !important; color: white !important; }
.event-telegram { background-color: #0088CC !important; color: white !important; }

.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.bg-primary-light { background-color: rgba(37, 99, 235, 0.1); }
.bg-success-light { background-color: rgba(16, 185, 129, 0.1); }
.bg-info-light { background-color: rgba(6, 182, 212, 0.1); }

.rounded-4 {
    border-radius: 1rem !important;
}
</style>
