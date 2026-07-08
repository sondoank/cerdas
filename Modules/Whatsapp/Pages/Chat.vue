<script setup>
import { ref, computed, onMounted, defineProps, reactive, nextTick, onUnmounted } from "vue";
import { Head, Link, usePage } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import CrmTabs from '@/Components/CrmTabs.vue';
import VueFeather from 'vue-feather';
import axios from "axios";

const isPortal = computed(() => {
    if (typeof window !== 'undefined') {
        return window.location.hostname.startsWith('portal.');
    }
    return false;
});

const layoutComponent = computed(() => {
    return isPortal.value ? PortalLayout : MainLayout;
});
import Pusher from "pusher-js";
import Swal from 'sweetalert2';

// Props
const props = defineProps({
    chats: Array,
    messages: Object,
    devices: Array,
    labels: Object,
    is_trial: Boolean,
    trial_limit: Number,
    today_sent: Number,
    templates: Array,
    metaTemplates: Array,
});

// Reactive state
const isLoading = ref(false);
const selectedPhone = ref(null);
const phone = ref("");
const message = ref("");
const fileInput = ref(null);
const isUploading = ref(false);
const searchQuery = ref("");
const deviceFilter = ref(null); // null, 'scan', 'official'
const responseFilter = ref('all'); // 'all', 'responded', 'unresponded'
const selectedDeviceId = ref("");
const showInfoSidebar = ref(false); // Default to false on mobile
const contactNote = ref("");
const showChatOnMobile = ref(false); // New state for mobile navigation
const isFullscreen = ref(false);
const chatSearchQuery = ref("");
const showChatSearch = ref(false);
const selectedBulkPhones = ref([]);

// Reminder State
const showReminderModal = ref(false);
const reminderTime = ref("");
const reminderNote = ref("");

// Meta Template State
const showMetaTemplateModal = ref(false);
const selectedMetaTemplate = ref("");
const metaTemplateSearch = ref("");
const isSendingTemplate = ref(false);

const state = reactive({
    chats: [...props.chats],
    messages: { ...props.messages },
});

// Computed properties
const filteredChats = computed(() => {
    let list = state.chats;
    if (searchQuery.value) {
        list = list.filter(c => 
            (c.phone && c.phone.includes(searchQuery.value)) || 
            (c.name && c.name.toLowerCase().includes(searchQuery.value.toLowerCase())) ||
            (c.contact_name && c.contact_name.toLowerCase().includes(searchQuery.value.toLowerCase()))
        );
    }
    
    if (responseFilter.value === 'responded') {
        list = list.filter(c => c.from_me === 'Y');
    } else if (responseFilter.value === 'unresponded') {
        list = list.filter(c => c.from_me !== 'Y');
    }
    
    return list;
});

const filteredDevices = computed(() => {
    if (!props.devices) return [];
    if (deviceFilter.value === 'official') {
        return props.devices.filter(d => d.provider === 'official');
    } else if (deviceFilter.value === 'scan') {
        return props.devices.filter(d => d.provider !== 'official');
    }
    return props.devices;
});

const selectedMessages = computed(() => {
    return selectedPhone.value && state.messages[selectedPhone.value]
        ? state.messages[selectedPhone.value]
        : [];
});

const activeChat = computed(() => {
    return state.chats.find(c => c.phone === selectedPhone.value) || {};
});

const filteredMetaTemplates = computed(() => {
    if (!props.metaTemplates) return [];
    if (!metaTemplateSearch.value) return props.metaTemplates;
    const q = metaTemplateSearch.value.toLowerCase();
    return props.metaTemplates.filter(t => t.name.toLowerCase().includes(q));
});

function formatMessageDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    const today = new Date();
    const yesterday = new Date(today);
    yesterday.setDate(yesterday.getDate() - 1);
    
    if (date.toDateString() === today.toDateString()) return 'Hari Ini';
    if (date.toDateString() === yesterday.toDateString()) return 'Kemarin';
    
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}

const filteredSelectedMessages = computed(() => {
    let msgs = selectedPhone.value && state.messages[selectedPhone.value] ? state.messages[selectedPhone.value] : [];
    if (chatSearchQuery.value) {
        msgs = msgs.filter(m => m.message && m.message.toLowerCase().includes(chatSearchQuery.value.toLowerCase()));
    }
    return msgs;
});

const groupedMessages = computed(() => {
    const groups = {};
    filteredSelectedMessages.value.forEach(msg => {
        const dateStr = formatMessageDate(msg.created_at);
        if (!groups[dateStr]) groups[dateStr] = [];
        groups[dateStr].push(msg);
    });
    return groups;
});

const isAllSelected = computed(() => {
    return filteredChats.value.length > 0 && selectedBulkPhones.value.length === filteredChats.value.length;
});

function toggleSelectAll() {
    if (isAllSelected.value) {
        selectedBulkPhones.value = [];
    } else {
        selectedBulkPhones.value = filteredChats.value.map(c => c.phone);
    }
}

const is24hWindowOpen = computed(() => {
    if (!selectedPhone.value) return true; // Default true if no chat selected
    
    // If device is not official, 24h limit doesn't apply
    const device = props.devices.find(d => d.id == activeChat.value.token);
    if (device && device.provider !== 'official') return true;

    const msgs = filteredSelectedMessages.value;
    if (!msgs || msgs.length === 0) return true; 

    // Find the last message from the customer
    let lastCustomerMsg = null;
    for (let i = msgs.length - 1; i >= 0; i--) {
        if (msgs[i].from_me === 'N' || msgs[i].from_me == 0) {
            lastCustomerMsg = msgs[i];
            break;
        }
    }
    
    // If there is no message from customer at all, Meta requires a template.
    if (!lastCustomerMsg) return false;
    
    const msgDate = new Date(lastCustomerMsg.created_at);
    const now = new Date();
    const diffHours = (now - msgDate) / (1000 * 60 * 60);
    return diffHours <= 24;
});

// Pusher setup
let pusher = null;
let channel = null;

// Methods
function selectChat(chat) {
    selectedPhone.value = chat.phone;
    phone.value = chat.phone;
    contactNote.value = chat.note || "";
    showChatOnMobile.value = true; // Switch to chat view on mobile
    
    // Fetch messages for this chat on-demand
    fetchMessages(chat.phone);
    
    nextTick(() => {
        scrollToBottom();
    });
}

function scrollToBottom() {
    const chatScroll = document.querySelector(".chat-messages-container");
    if (chatScroll) {
        chatScroll.scrollTop = chatScroll.scrollHeight;
    }
}

function updateChats() {
    const params = {};
    if (deviceFilter.value) params.device_type = deviceFilter.value;
    if (selectedDeviceId.value) params.device_id = selectedDeviceId.value;
    
    axios.get(`/chat/chats?t=${new Date().getTime()}`, { params }).then((response) => {
        if (Array.isArray(response.data)) {
            state.chats = [...response.data];
        } else {
            state.chats = [];
        }
    }).catch((error) => {
        console.error('Failed to fetch chats:', error);
    });
}

function setDeviceFilter(type) {
    deviceFilter.value = type;
    selectedDeviceId.value = ""; // Reset device selection when switching tabs
    updateChats();
}

function fetchMessages(phone) {
    axios.get(`/chat/messages?phone=${phone}&t=${new Date().getTime()}`).then((response) => {
        state.messages[phone] = response.data;
        nextTick(() => {
            scrollToBottom();
        });
    });
}

async function sendMessage() {
    if (!phone.value || !message.value) return;

    try {
        const response = await axios.post("/chat/store", {
            phone: phone.value,
            message: message.value,
        });

        if (response.data.status === "success") {
            message.value = "";
            // Immediately fetch messages to show the sent message in the UI
            fetchMessages(phone.value);
            // Refresh the chat list so the latest message appears on the left panel
            updateChats();
        }
    } catch (error) {
        console.error("Error sending message:", error);
    }
}

function openMetaTemplateModal() {
    selectedMetaTemplate.value = "";
    showMetaTemplateModal.value = true;
}

async function sendMetaTemplate() {
    if (!selectedMetaTemplate.value || !selectedPhone.value) return;

    isSendingTemplate.value = true;
    try {
        const response = await axios.post("/chat/send-template", {
            phone: selectedPhone.value,
            template: selectedMetaTemplate.value,
            device_id: selectedDeviceId.value || null
        });

        if (response.data.success) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Template terkirim (Biaya: Rp ' + response.data.biaya + ')', showConfirmButton: false, timer: 2000 });
            showMetaTemplateModal.value = false;
            fetchMessages(selectedPhone.value);
            updateChats();
        } else {
            Swal.fire('Gagal', response.data.message || 'Gagal mengirim template', 'error');
        }
    } catch (error) {
        Swal.fire('Error', error.response?.data?.message || 'Terjadi kesalahan sistem', 'error');
    } finally {
        isSendingTemplate.value = false;
    }
}

function useTemplate(content) {
    message.value = content;
}

function saveNote() {
    if (!selectedPhone.value) return;
    axios.post("/chat/save-note", {
        phone: selectedPhone.value,
        note: contactNote.value
    }).then(response => {
        if (response.data.status === 'success') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Catatan disimpan',
                showConfirmButton: false,
                timer: 1500
            });
            const chatIndex = state.chats.findIndex(c => c.phone === selectedPhone.value);
            if (chatIndex !== -1) {
                state.chats[chatIndex].note = contactNote.value;
            }
        }
    });
}

function triggerFileInput() {
    fileInput.value.click();
}

async function handleFileUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);
    formData.append('phone', phone.value);

    isUploading.value = true;
    try {
        const response = await axios.post("/chat/upload", formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        if (response.data.status === "success") {
            fetchMessages(phone.value);
            updateChats();
        }
    } catch (error) {
        Swal.fire('Error', 'Gagal mengunggah file', 'error');
    } finally {
        isUploading.value = false;
        event.target.value = '';
    }
}

function labelChange(category, phone) {
    axios.post("/label/change", {
        phone: phone,
        category: category,
    }).then((response) => {
        if (response.data.status === 200) {
            const chatIndex = state.chats.findIndex(c => c.phone === phone);
            if (chatIndex !== -1) {
                state.chats[chatIndex].category = category;
            }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Label diubah', showConfirmButton: false, timer: 1500 });
        }
    });
}

function bulkAction(action, payload = null) {
    if (selectedBulkPhones.value.length === 0) return;
    
    Swal.fire({
        title: 'Proses Massal?',
        text: `Anda akan menerapkan aksi ini ke ${selectedBulkPhones.value.length} percakapan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("/chat/bulk-action", {
                phones: selectedBulkPhones.value,
                action: action,
                payload: payload
            }).then(response => {
                if (response.data.status === 'success') {
                    Swal.fire('Berhasil', response.data.message, 'success');
                    selectedBulkPhones.value = [];
                    updateChats();
                } else {
                    Swal.fire('Error', response.data.message || 'Gagal memproses', 'error');
                }
            }).catch(e => {
                Swal.fire('Error', 'Gagal memproses massal', 'error');
            });
        }
    });
}

function openReminderModal() {
    reminderTime.value = "";
    reminderNote.value = "";
    showReminderModal.value = true;
}

function setReminder() {
    if (!reminderTime.value) {
        Swal.fire('Error', 'Silakan pilih waktu pengingat', 'error');
        return;
    }

    axios.post("/chat/reminder/store", {
        phone: selectedPhone.value,
        remind_at: reminderTime.value,
        note: reminderNote.value
    }).then(response => {
        if (response.data.status === 'success') {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Pengingat disimpan', showConfirmButton: false, timer: 1500 });
            showReminderModal.value = false;
        } else {
            Swal.fire('Error', response.data.message || 'Gagal menyimpan pengingat', 'error');
        }
    }).catch(e => {
        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
    });
}

function insertEmoji(emoji) {
    message.value += emoji;
}

const commonEmojis = ['😊', '😂', '👍', '🙏', '❤️', '🔥', '✅', '❌', '📦', '💰'];

function toggleAi(phone, currentStatus) {
    const newStatus = currentStatus == 1 ? 0 : 1;
    axios.post("/chat/toggle-ai", { phone, status: newStatus }).then((response) => {
        if (response.data.status === "success") {
            const chatIndex = state.chats.findIndex(c => c.phone === phone);
            if (chatIndex !== -1) {
                state.chats[chatIndex].ai_paused = newStatus;
            }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: `AI ${newStatus == 1 ? 'dipause' : 'diaktifkan'}`, showConfirmButton: false, timer: 1500 });
        }
    });
}

async function toggleFullscreen() {
    isFullscreen.value = !isFullscreen.value;
    const sidebar = document.getElementById('sidebar');
    const header = document.querySelector('.header');
    const pageWrapper = document.querySelector('.page-wrapper');
    if (isFullscreen.value) {
        document.body.style.overflow = 'hidden';
        document.body.style.margin = '0';
        document.body.style.padding = '0';
        document.documentElement.style.overflow = 'hidden';
        if (sidebar) sidebar.style.display = 'none';
        if (header) header.style.display = 'none';
        if (pageWrapper) {
            pageWrapper.style.marginLeft = '0';
            pageWrapper.style.paddingTop = '0';
            pageWrapper.style.padding = '0';
            pageWrapper.style.margin = '0';
        }
        // Also hide the content wrapper padding
        const contentDiv = document.querySelector('.content.container-fluid');
        if (contentDiv) {
            contentDiv.style.padding = '0';
            contentDiv.style.margin = '0';
        }
        // Use browser native fullscreen API to hide tabs & address bar
        try {
            const el = document.documentElement;
            if (el.requestFullscreen) await el.requestFullscreen();
            else if (el.webkitRequestFullscreen) await el.webkitRequestFullscreen();
            else if (el.msRequestFullscreen) await el.msRequestFullscreen();
        } catch (e) { console.warn('Fullscreen API not available', e); }
    } else {
        document.body.style.overflow = '';
        document.body.style.margin = '';
        document.body.style.padding = '';
        document.documentElement.style.overflow = '';
        if (sidebar) sidebar.style.display = '';
        if (header) header.style.display = '';
        if (pageWrapper) {
            pageWrapper.style.marginLeft = '';
            pageWrapper.style.paddingTop = '';
            pageWrapper.style.padding = '';
            pageWrapper.style.margin = '';
        }
        const contentDiv = document.querySelector('.content.container-fluid');
        if (contentDiv) {
            contentDiv.style.padding = '';
            contentDiv.style.margin = '';
        }
        // Exit browser native fullscreen
        try {
            if (document.exitFullscreen) await document.exitFullscreen();
            else if (document.webkitExitFullscreen) await document.webkitExitFullscreen();
            else if (document.msExitFullscreen) await document.msExitFullscreen();
        } catch (e) { console.warn('Exit fullscreen failed', e); }
    }
}

function deleteChat(phone) {
    Swal.fire({
        title: "Hapus Chat",
        text: "Apakah Anda yakin ingin menghapus riwayat chat ini?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Hapus",
        cancelButtonColor: '#ef4444'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("/chat/delete", { phone }).then((response) => {
                if (response.data.status === 200) {
                    state.chats = state.chats.filter(c => c.phone !== phone);
                    if (selectedPhone.value === phone) selectedPhone.value = null;
                    Swal.fire('Deleted!', 'Data berhasil dihapus', 'success');
                }
            });
        }
    });
}

onMounted(() => {
    pusher = new Pusher("9da7f2c3d0954f045661", { cluster: "ap1", encrypted: true });
    
    // Subscribe to user-specific channel
    const userId = usePage().props.auth?.user?.id;
    if (userId) {
        const channelName = `chat.${userId}`;
        channel = pusher.subscribe(channelName);
        
        channel.bind("App\\Events\\ChatUpdated", function (data) {
            if (data && data.type === 'reminder') {
                Swal.fire({
                    title: '<strong style="font-size: 24px; color: #1e293b;">⏰ Pengingat!</strong>',
                    html: `<div style="font-size: 15px; color: #64748b; margin-top: 10px;">${data.message}</div>`,
                    icon: 'info',
                    iconColor: '#3b82f6',
                    confirmButtonText: '<i class="feather-message-circle me-1"></i> Buka Chat',
                    showCancelButton: true,
                    cancelButtonText: 'Tutup',
                    buttonsStyling: false,
                    background: '#ffffff',
                    backdrop: `
                        rgba(15, 23, 42, 0.4)
                        backdrop-filter: blur(4px)
                    `,
                    customClass: {
                        popup: 'rounded-4 shadow-lg border-0',
                        confirmButton: 'btn btn-primary rounded-pill px-4 py-2 mx-2 fw-bold shadow-sm',
                        cancelButton: 'btn btn-light rounded-pill px-4 py-2 mx-2 text-secondary fw-bold border'
                    }
                }).then((result) => {
                    if (result.isConfirmed && data.phone) {
                        const chat = state.chats.find(c => c.phone === data.phone) || { phone: data.phone };
                        selectChat(chat);
                    }
                });
                updateChats(); // Refresh chat list to bring it to top
            } else if (data && data.phone) {
                updateChats();
                if (selectedPhone.value === data.phone) {
                    fetchMessages(data.phone);
                }
            }
        });
    }

    // Sync state when user exits fullscreen via ESC or browser controls
    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement && isFullscreen.value) {
            isFullscreen.value = false;
            const sidebar = document.getElementById('sidebar');
            const header = document.querySelector('.header');
            const pageWrapper = document.querySelector('.page-wrapper');
            document.body.style.overflow = '';
            if (sidebar) sidebar.style.display = '';
            if (header) header.style.display = '';
            if (pageWrapper) {
                pageWrapper.style.marginLeft = '';
                pageWrapper.style.paddingTop = '';
            }
        }
    });
});

onUnmounted(() => {
    if (pusher) {
        const userId = usePage().props.auth?.user?.id;
        if (userId) {
            pusher.unsubscribe(`chat.${userId}`);
        }
        pusher.disconnect();
    }
});

</script>

<template>
    <component :is="layoutComponent">
        <Head title="Inbox Chat CRM" />

        <div :class="[isPortal ? '' : 'page-wrapper']">
            <div :class="[isPortal ? '' : 'content container-fluid']">
                <div class="chat-container d-flex overflow-hidden position-relative" :class="{ 'crm-mode': !isPortal, 'chat-fullscreen': isFullscreen }">
            <!-- Left Panel: Chat List -->
            <div class="chat-list-panel border-end bg-white d-flex flex-column" 
                 :class="{ 'd-none d-md-flex': showChatOnMobile }">
                <div class="p-3 border-bottom bg-light-subtle">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0 text-dark tracking-tight">{{ __('Semua Chat') }}</h6>
                        <button class="btn btn-white btn-sm rounded-pill px-3 py-1 border shadow-sm custom-tooltip d-flex align-items-center transition-all hover-translate-y spin-anim" :data-tooltip="__('Perbarui daftar percakapan terbaru')" @click="updateChats" style="background: white; border: 1px solid #e2e8f0; color: #475569;">
                            <vue-feather type="refresh-cw" size="12" class="me-2 text-primary"></vue-feather>
                            <span class="xxxx-small fw-bold text-uppercase tracking-wider">{{ __('Segarkan') }}</span>
                        </button>
                    </div>
                    
                    <div class="search-box mb-3">
                        <div class="input-group input-group-sm rounded-pill overflow-hidden border shadow-none bg-white">
                            <span class="input-group-text border-0 bg-transparent ps-3">
                                <vue-feather type="search" size="14" class="text-muted"></vue-feather>
                            </span>
                            <input type="text" v-model="searchQuery" class="form-control border-0 bg-transparent py-2" placeholder="Cari nama atau nomor...">
                        </div>
                    </div>

                    <div v-if="!isPortal" class="d-flex gap-2">
                        <button @click="setDeviceFilter(null)" :class="['filter-btn', !deviceFilter ? 'active' : '']">Semua</button>
                        <button @click="setDeviceFilter('scan')" :class="['filter-btn', deviceFilter === 'scan' ? 'active' : '']">Scan</button>
                        <button @click="setDeviceFilter('official')" :class="['filter-btn', deviceFilter === 'official' ? 'active' : '']">Official</button>
                    </div>
                    
                    <div class="mt-2" v-if="filteredDevices && filteredDevices.length > 0">
                        <select v-model="selectedDeviceId" @change="updateChats" class="form-select form-select-sm rounded-pill shadow-none border-light-subtle text-muted xx-small bg-light px-3 mb-2">
                            <option value="">-- Semua {{ deviceFilter === 'official' ? 'Official' : deviceFilter === 'scan' ? 'Scan' : '' }} Device --</option>
                            <option v-for="device in filteredDevices" :key="device.id" :value="device.id">
                                {{ device.name || device.phone || 'Device ' + device.id }}
                            </option>
                        </select>
                        <select v-model="responseFilter" class="form-select form-select-sm rounded-pill shadow-none border-light-subtle text-muted xx-small bg-light px-3">
                            <option value="all">-- Semua Chat --</option>
                            <option value="unresponded">Belum Direspon</option>
                            <option value="responded">Sudah Direspon</option>
                        </select>
                    </div>
                </div>

                <!-- Trial Quota -->
                <div v-if="is_trial" class="px-3 py-2 border-bottom bg-warning-subtle">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="xxx-small fw-bold text-warning-emphasis">Trial Message Quota</span>
                        <span class="badge bg-warning text-warning-emphasis xx-small">{{ today_sent }} / {{ trial_limit }}</span>
                    </div>
                    <div class="progress" style="height: 3px;">
                        <div class="progress-bar bg-warning" role="progressbar" :style="{ width: (today_sent / trial_limit * 100) + '%' }"></div>
                    </div>
                </div>

                <!-- Select All Bar -->
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                    <div class="form-check m-0 d-flex align-items-center">
                        <input class="form-check-input border-secondary-subtle rounded shadow-none cursor-pointer me-2" type="checkbox" id="selectAllChats" :checked="isAllSelected" @change="toggleSelectAll">
                        <label class="form-check-label xxx-small fw-bold text-muted cursor-pointer" for="selectAllChats">
                            Pilih Semua ({{ filteredChats.length }})
                        </label>
                    </div>
                </div>

                <!-- Chat Items -->
                <div class="flex-grow-1 overflow-auto custom-scrollbar bg-white p-2">
                    <template v-if="filteredChats.length > 0">
                        <div v-for="chat in filteredChats" :key="chat.id" 
                            @click="selectChat(chat)"
                            class="chat-item d-flex align-items-center p-3 cursor-pointer transition-all rounded-4 mb-1"
                            :class="{ 'active shadow-premium-sm': selectedPhone === chat.phone }">
                            <div class="chat-avatar me-3 position-relative d-flex align-items-center">
                                <div class="form-check me-2 m-0" @click.stop>
                                    <input class="form-check-input border-secondary-subtle rounded shadow-none cursor-pointer" type="checkbox" :value="chat.phone" v-model="selectedBulkPhones">
                                </div>
                                <div class="avatar-premium shadow-sm" :class="'avatar-gradient-' + (chat.phone.charCodeAt(chat.phone.length - 1) % 5)">
                                    {{ (chat.contact_name || chat.name || chat.phone).charAt(0).toUpperCase() }}
                                </div>
                                <div v-if="chat.ai_paused == 0" class="ai-status-pulse" title="AI Aktif"></div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-bold small text-truncate" :class="selectedPhone === chat.phone ? 'text-primary' : 'text-dark'">{{ chat.contact_name || chat.name || chat.phone }}</h6>
                                    <span class="xxx-small text-muted fw-medium">{{ chat.formatted_date }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0 text-muted xx-small text-truncate flex-grow-1 me-2">{{ chat.message }}</p>
                                    <span v-if="chat.category" class="badge-subtle-premium">{{ chat.category }}</span>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="text-center py-5 opacity-50 mt-4">
                        <vue-feather type="message-circle" size="40" class="mb-3 text-muted"></vue-feather>
                        <p class="text-muted xx-small px-4">Tidak ada percakapan ditemukan.</p>
                    </div>
                </div>

                <!-- Bulk Actions Bar -->
                <div v-if="selectedBulkPhones.length > 0" class="bulk-actions-bar bg-primary text-white p-2 d-flex justify-content-between align-items-center z-3 position-absolute bottom-0 w-100 shadow-lg" style="animation: slideUp 0.3s ease-out;">
                    <span class="xx-small fw-bold ms-2">{{ selectedBulkPhones.length }} dipilih</span>
                    <div class="d-flex gap-1">
                        <div class="dropdown dropup">
                            <button class="btn btn-sm btn-light text-primary rounded-pill px-3 xx-small fw-bold shadow-none dropdown-toggle" data-bs-toggle="dropdown">
                                Label
                            </button>
                            <ul class="dropdown-menu shadow border-0 rounded-4 p-2 mb-2">
                                <li v-for="label in labels" :key="label.category">
                                    <a class="dropdown-item py-2 xx-small fw-medium rounded-3" href="javascript:void(0)" @click="bulkAction('label', label.category)">{{ label.category }}</a>
                                </li>
                            </ul>
                        </div>
                        <button @click="bulkAction('delete')" class="btn btn-sm btn-danger rounded-pill px-2 shadow-none" title="Hapus">
                            <vue-feather type="trash-2" size="14"></vue-feather>
                        </button>
                        <button @click="selectedBulkPhones = []" class="btn btn-sm btn-outline-light rounded-pill px-2 shadow-none border-0" title="Batal">
                            <vue-feather type="x" size="14"></vue-feather>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Middle Panel: Chat Area -->
            <div class="flex-grow-1 d-flex flex-column bg-light-subtle position-relative overflow-hidden"
                 :class="{ 'd-none d-md-flex': !showChatOnMobile && (!selectedPhone || !activeChat) }">
                <template v-if="selectedPhone && activeChat">
                    <!-- Chat Header -->
                    <div class="chat-header p-3 bg-white border-bottom shadow-sm d-flex justify-content-between align-items-center z-2">
                        <div class="d-flex align-items-center">
                            <!-- Mobile Back Button -->
                            <button @click="showChatOnMobile = false" class="btn btn-icon-v2 btn-sm rounded-circle me-3 d-md-none border-0 bg-light">
                                <vue-feather type="arrow-left" size="18"></vue-feather>
                            </button>
                            
                            <div class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold me-2 me-md-3">
                                {{ (activeChat.contact_name || activeChat.name || activeChat.phone).charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ activeChat.contact_name || activeChat.name || activeChat.phone }}</h6>
                                <span class="xxx-small text-success fw-bold d-flex align-items-center">
                                    <span class="status-dot-green me-1"></span> Online
                                </span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm btn-outline-light text-dark border-light-subtle rounded-pill px-3 xx-small fw-bold dropdown-toggle shadow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    Kategori
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                                    <li v-for="label in labels" :key="label.category">
                                        <a class="dropdown-item rounded-3 py-2 xx-small fw-medium" href="javascript:void(0)" @click="labelChange(label.category, selectedPhone)">
                                            {{ label.category }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <button v-if="!isPortal" class="btn btn-sm rounded-pill px-3 xx-small fw-bold shadow-none" 
                                    :class="activeChat.ai_paused == 1 ? 'btn-outline-success' : 'btn-outline-danger'"
                                    @click="toggleAi(selectedPhone, activeChat.ai_paused)">
                                <vue-feather :type="activeChat.ai_paused == 1 ? 'play' : 'pause'" size="12" class="me-1"></vue-feather>
                                {{ activeChat.ai_paused == 1 ? 'Aktifkan AI' : 'Jeda AI' }}
                            </button>
                            <button @click="showChatSearch = !showChatSearch" class="btn btn-icon-v2 btn-sm rounded-circle shadow-sm ms-2" :class="{ 'active': showChatSearch }" title="Cari Pesan">
                                <vue-feather type="search" size="14"></vue-feather>
                            </button>
                            <button @click="openReminderModal" class="btn btn-icon-v2 btn-sm rounded-circle shadow-sm ms-1 text-warning" title="Pengingat / Follow Up">
                                <vue-feather type="clock" size="14"></vue-feather>
                            </button>
                            <button @click="showInfoSidebar = !showInfoSidebar" class="btn btn-icon-v2 btn-sm rounded-circle shadow-sm ms-1" :class="{ 'active': showInfoSidebar }" title="Info Detail">
                                <vue-feather type="info" size="14"></vue-feather>
                            </button>
                            <button @click="toggleFullscreen" class="btn btn-icon-v2 btn-sm rounded-circle shadow-sm ms-1" :class="{ 'active': isFullscreen }" title="Layar Penuh">
                                <vue-feather :type="isFullscreen ? 'minimize' : 'maximize'" size="14"></vue-feather>
                            </button>
                        </div>
                    </div>

                    <!-- Chat Search Bar -->
                    <div v-if="showChatSearch" class="px-3 py-2 bg-white border-bottom shadow-sm z-1" style="animation: slideDown 0.2s ease-out;">
                        <div class="input-group input-group-sm rounded-pill overflow-hidden border bg-light">
                            <span class="input-group-text border-0 bg-transparent ps-3">
                                <vue-feather type="search" size="14" class="text-muted"></vue-feather>
                            </span>
                            <input type="text" v-model="chatSearchQuery" class="form-control border-0 bg-transparent py-1 shadow-none" placeholder="Ketik kata kunci untuk mencari pesan..." autofocus>
                            <button v-if="chatSearchQuery" @click="chatSearchQuery = ''" class="btn btn-sm btn-link text-muted border-0 shadow-none text-decoration-none pe-3 d-flex align-items-center">
                                <vue-feather type="x" size="14"></vue-feather>
                            </button>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div class="chat-messages-container flex-grow-1 overflow-auto p-4 bg-chat-pattern">
                        <template v-for="(msgs, date) in groupedMessages" :key="date">
                            <div class="d-flex justify-content-center my-3 position-relative">
                                <span class="badge bg-white text-muted border px-3 py-1 rounded-pill shadow-sm" style="font-size: 10px; font-weight: 600; letter-spacing: 0.5px;">{{ date }}</span>
                            </div>
                            <div v-for="(msg, index) in msgs" :key="msg.id || index" 
                                class="message-row mb-3 d-flex"
                                :class="msg.from_me === 'Y' ? 'justify-content-end' : 'justify-content-start'">
                                <div class="message-bubble shadow-sm" :class="msg.from_me === 'Y' ? 'sent' : 'received'">
                                    <div class="message-text small" style="white-space: pre-wrap;">{{ msg.message }}</div>
                                    <div class="message-meta d-flex align-items-center justify-content-end mt-1">
                                        <span class="xxx-small opacity-50 me-1" style="font-size: 9px;">{{ msg.formatted_date }}</span>
                                        <template v-if="msg.from_me === 'Y'">
                                            <div class="d-inline-flex align-items-center ms-1">
                                                <vue-feather v-if="msg.status === 'pending' || !msg.status" type="clock" size="10" class="text-secondary opacity-50"></vue-feather>
                                                <vue-feather v-else-if="msg.status === 'failed'" type="alert-circle" size="11" class="text-danger"></vue-feather>
                                                <template v-else-if="msg.status === 'sent'">
                                                    <vue-feather type="check" size="12" class="text-secondary opacity-50"></vue-feather>
                                                </template>
                                                <template v-else-if="msg.status === 'delivered'">
                                                    <div class="position-relative d-inline-block" style="width: 16px; height: 12px;">
                                                        <vue-feather type="check" size="12" class="text-secondary opacity-50 position-absolute" style="left: 0;"></vue-feather>
                                                        <vue-feather type="check" size="12" class="text-secondary opacity-50 position-absolute" style="left: 4px;"></vue-feather>
                                                    </div>
                                                </template>
                                                <template v-else-if="msg.status === 'read'">
                                                    <div class="position-relative d-inline-block" style="width: 16px; height: 12px;">
                                                        <vue-feather type="check" size="12" class="text-primary position-absolute" style="left: 0; stroke-width: 3px;"></vue-feather>
                                                        <vue-feather type="check" size="12" class="text-primary position-absolute" style="left: 4px; stroke-width: 3px;"></vue-feather>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Chat Footer -->
                    <div class="chat-footer p-3 bg-light-subtle z-2 border-top shadow-sm">
                        <template v-if="!is24hWindowOpen">
                            <div class="bg-white rounded-4 shadow-sm border p-3 text-center d-flex flex-column align-items-center justify-content-center" style="min-height: 80px;">
                                <div class="d-flex align-items-center text-warning mb-2">
                                    <vue-feather type="alert-triangle" size="20" class="me-2"></vue-feather>
                                    <h6 class="fw-bold mb-0 text-dark">Sesi 24 Jam Telah Berakhir (Aturan Meta)</h6>
                                </div>
                                <p class="text-muted xxx-small mb-3 px-md-5">Sesuai aturan resmi WhatsApp (Meta), sesi obrolan bebas 24-jam hanya terbuka jika <b>pelanggan merespons/membalas</b> pesan Anda. Karena pelanggan ini belum merespons dalam 24 jam terakhir, Anda wajib mengirimkan <b>Template resmi</b> untuk memancing balasan mereka.</p>
                                <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow hover-scale d-flex align-items-center transition-all" @click="openMetaTemplateModal">
                                    <vue-feather type="message-square" size="16" class="me-2"></vue-feather> Kirim Template & Buka Sesi
                                </button>
                            </div>
                        </template>
                        <form v-else @submit.prevent="sendMessage" class="bg-white rounded-pill shadow-sm border p-1 d-flex align-items-center position-relative">
                            
                            <!-- Quick Replies -->
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-icon-v2 btn-sm text-muted rounded-circle shadow-none ms-1 hover-scale" data-bs-toggle="dropdown" title="Balasan Cepat">
                                    <vue-feather type="zap" size="18"></vue-feather>
                                </button>
                                <div class="dropdown-menu shadow-lg border-0 rounded-4 p-2 mb-2" style="min-width: 280px; bottom: 120%;">
                                    <h6 class="dropdown-header text-uppercase xxx-small fw-bold text-muted border-bottom mb-2 pb-2">Balasan Cepat (Template)</h6>
                                    <div class="quick-reply-list overflow-auto" style="max-height: 200px;">
                                        <a v-for="temp in templates" :key="temp.id" 
                                           class="dropdown-item py-2 rounded-3 mb-1 transition-all" 
                                           href="javascript:void(0)" 
                                           @click="useTemplate(temp.content)">
                                            <div class="fw-bold xx-small text-dark">{{ temp.name }}</div>
                                            <div class="text-muted xxx-small text-truncate">{{ temp.content }}</div>
                                        </a>
                                        <div v-if="!templates || templates.length === 0" class="p-3 text-center text-muted xxx-small">Belum ada template.</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Emoji -->
                            <div class="dropdown dropup">
                                <button type="button" class="btn btn-icon-v2 btn-sm text-muted rounded-circle shadow-none ms-1 hover-scale" data-bs-toggle="dropdown" title="Emoji">
                                    <vue-feather type="smile" size="18"></vue-feather>
                                </button>
                                <div class="dropdown-menu shadow border-0 rounded-4 p-2 mb-2" style="bottom: 120%;">
                                    <div class="d-flex flex-wrap gap-2" style="max-width: 180px;">
                                        <span v-for="emoji in commonEmojis" :key="emoji" @click="insertEmoji(emoji)" class="cursor-pointer p-1 fs-5 hover-scale transition-all">{{ emoji }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- File Attach -->
                            <button type="button" @click="triggerFileInput" class="btn btn-icon-v2 btn-sm text-muted rounded-circle shadow-none ms-1 hover-scale" title="Lampirkan File">
                                <vue-feather v-if="!isUploading" type="paperclip" size="18"></vue-feather>
                                <span v-else class="spinner-border spinner-border-sm text-primary"></span>
                            </button>
                            <input type="file" ref="fileInput" @change="handleFileUpload" class="d-none">

                            <input type="text" v-model="message" class="form-control border-0 bg-transparent px-3 py-2 shadow-none flex-grow-1" placeholder="Tulis pesan Anda di sini...">
                            
                            <button type="submit" class="btn btn-primary rounded-circle shadow-sm transition-all d-flex align-items-center justify-content-center me-1" :disabled="!message.trim()" style="width: 38px; height: 38px; min-width: 38px;">
                                <vue-feather type="send" size="16" style="margin-left: -2px;"></vue-feather>
                            </button>
                        </form>
                    </div>
                </template>

                <!-- Empty State -->
                <div v-else class="flex-grow-1 d-flex align-items-center justify-content-center bg-white">
                    <div class="text-center p-5">
                        <div class="empty-state-illustration mb-4">
                            <div class="pulse-ring"></div>
                            <img :src="'/assets/img/aiwhat2.jpg'" alt="Inbox" style="width: 100px; opacity: 0.9;" class="rounded-3 shadow-sm">
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Pusat Pesan AiWhat</h4>
                        <p class="text-muted small">Pilih percakapan dari daftar di sebelah kiri <br>untuk mulai membalas pelanggan Anda.</p>
                        <div class="mt-4 xxx-small text-muted">
                            <vue-feather type="lock" size="10" class="me-1"></vue-feather> Terenkripsi Secara Aman
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Info Sidebar -->
            <div v-if="selectedPhone && activeChat && showInfoSidebar" class="info-sidebar-panel border-start bg-white d-flex flex-column animate-slide-in"
                 :class="{ 'mobile-overlay': true }">
                <div class="p-4 text-center border-bottom bg-light-subtle position-relative">
                    <button @click="showInfoSidebar = false" class="btn-close-abs"><vue-feather type="x" size="14"></vue-feather></button>
                    <div class="info-avatar-large mx-auto mb-3 shadow-sm rounded-circle d-flex align-items-center justify-content-center bg-primary text-white h1 fw-bold">
                        {{ (activeChat.contact_name || activeChat.name || activeChat.phone).charAt(0).toUpperCase() }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ activeChat.contact_name || activeChat.name || activeChat.phone }}</h5>
                    <p class="text-muted small mb-3">{{ selectedPhone }}</p>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <span v-if="activeChat.category" class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill xx-small">
                            {{ activeChat.category }}
                        </span>
                        <span v-else class="text-muted xxx-small italic">Belum ada kategori</span>
                    </div>
                </div>

                <div class="flex-grow-1 overflow-auto custom-scrollbar p-4">
                    <div class="info-section mb-4">
                        <label class="xxx-small fw-bold text-muted text-uppercase tracking-wider mb-2 d-block">Catatan CRM</label>
                        <textarea v-model="contactNote" @blur="saveNote" class="form-control border-0 bg-light rounded-4 p-3 xx-small" rows="5" placeholder="Tulis catatan penting pelanggan..."></textarea>
                        <p class="xxx-small text-muted mt-2">Catatan ini tersinkron otomatis ke sistem CRM.</p>
                    </div>

                    <div class="info-section">
                        <label class="xxx-small fw-bold text-muted text-uppercase tracking-wider mb-2 d-block">Kontrol Keamanan</label>
                        <div class="d-grid gap-2">
                            <button @click="deleteChat(selectedPhone)" class="btn btn-outline-danger btn-sm text-start py-2 px-3 rounded-4 border-light-subtle shadow-none">
                                <vue-feather type="trash-2" size="14" class="me-2"></vue-feather>
                                <span class="xx-small fw-bold">Hapus Seluruh Chat</span>
                            </button>
                            <button class="btn btn-outline-dark btn-sm text-start py-2 px-3 rounded-4 border-light-subtle shadow-none opacity-50 cursor-not-allowed">
                                <vue-feather type="slash" size="14" class="me-2"></vue-feather>
                                <span class="xx-small fw-bold">Blokir Nomor (Coming Soon)</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-4 border-top bg-light-subtle">
                    <div class="d-flex align-items-center justify-content-center xxx-small text-muted opacity-50">
                        <vue-feather type="calendar" size="12" class="me-2"></vue-feather>
                        Terakhir dihubungi: {{ activeChat.formatted_date }}
                    </div>
                </div>
                </div>
            </div>

            <!-- Reminder Modal -->
            <div v-if="showReminderModal" class="modal fade show d-block" tabindex="-1" style="z-index: 1055;">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="modal-header bg-warning-subtle border-0">
                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center">
                                <vue-feather type="clock" size="16" class="me-2 text-warning"></vue-feather> Atur Pengingat
                            </h6>
                            <button type="button" class="btn-close shadow-none" @click="showReminderModal = false"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label xx-small fw-bold text-muted">Kapan Anda ingin diingatkan?</label>
                                <input type="datetime-local" class="form-control form-control-sm rounded-3 shadow-sm border-secondary-subtle" v-model="reminderTime">
                            </div>
                            <div class="mb-3">
                                <label class="form-label xx-small fw-bold text-muted">Catatan (Opsional)</label>
                                <textarea class="form-control form-control-sm rounded-3 shadow-sm border-secondary-subtle" rows="2" placeholder="Misal: Follow up penawaran" v-model="reminderNote"></textarea>
                            </div>
                            <button @click="setReminder" class="btn btn-warning w-100 rounded-pill fw-bold text-dark shadow-sm py-2" style="font-size: 13px;">
                                Simpan Pengingat
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Meta Template Modal -->
    <div class="modal fade custom-modal" :class="{ show: showMetaTemplateModal }" :style="{ display: showMetaTemplateModal ? 'block' : 'none' }" tabindex="-1" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-premium rounded-4 overflow-hidden">
                <div class="modal-header bg-light-subtle border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <vue-feather type="message-square" size="18" class="me-2 text-primary"></vue-feather> Kirim Meta Template
                    </h5>
                    <button type="button" class="btn-close shadow-none" @click="showMetaTemplateModal = false"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="small text-muted mb-4">Sesi bebas obrolan telah tertutup karena pelanggan belum merespons pesan Anda selama lebih dari 24 jam. Pilih Template resmi Meta di bawah ini untuk memancing balasan dan membuka kembali sesi.</p>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold small text-uppercase tracking-wider">Pilih Template</label>
                        <div class="input-group input-group-sm mb-2 rounded-3 overflow-hidden border bg-light shadow-sm">
                            <span class="input-group-text border-0 bg-transparent ps-3">
                                <vue-feather type="search" size="14" class="text-muted"></vue-feather>
                            </span>
                            <input type="text" v-model="metaTemplateSearch" class="form-control border-0 bg-transparent py-2 shadow-none" placeholder="Ketik untuk mencari (contoh: tdw)...">
                            <button v-if="metaTemplateSearch" @click="metaTemplateSearch = ''" type="button" class="btn btn-sm btn-link text-muted border-0 shadow-none text-decoration-none pe-3 d-flex align-items-center">
                                <vue-feather type="x" size="14"></vue-feather>
                            </button>
                        </div>
                        <select v-model="selectedMetaTemplate" class="form-select form-select-lg rounded-3 shadow-none border-light-subtle bg-light small">
                            <option value="">-- Pilih Template --</option>
                            <option v-for="temp in filteredMetaTemplates" :key="temp.id" :value="temp.name">{{ temp.name }} ({{ temp.language }})</option>
                        </select>
                        <div v-if="!metaTemplates || metaTemplates.length === 0" class="text-danger small mt-2 d-flex align-items-center">
                            <vue-feather type="alert-circle" size="14" class="me-1"></vue-feather> Belum ada template Meta. Anda harus membuat template di menu Template.
                        </div>
                    </div>
                    <div class="alert bg-warning-subtle text-warning-emphasis border-0 rounded-4 d-flex align-items-start p-3 mb-0 shadow-sm">
                        <vue-feather type="info" size="18" class="me-2 flex-shrink-0 mt-1"></vue-feather>
                        <div class="small">
                            <strong>Informasi Biaya:</strong> Mengirim template akan <strong class="text-danger">memotong saldo portal</strong> sesuai dengan tarif biaya per pesan yang berlaku. Riwayat potongan dapat dilihat di menu Riwayat Transaksi.
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light-subtle border-top px-4 py-3">
                    <button type="button" class="btn btn-white rounded-pill px-4 shadow-sm border text-muted fw-bold" @click="showMetaTemplateModal = false">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 shadow-premium fw-bold d-flex align-items-center" @click="sendMetaTemplate" :disabled="!selectedMetaTemplate || isSendingTemplate">
                        <span v-if="!isSendingTemplate"><vue-feather type="send" size="16" class="me-2"></vue-feather> Kirim & Potong Saldo</span>
                        <span v-else class="d-flex align-items-center"><span class="spinner-border spinner-border-sm me-2"></span> Mengirim...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Backdrop -->
    <div v-if="showReminderModal || showMetaTemplateModal" class="modal-backdrop fade show opacity-50" style="z-index: 1050;"></div>

    </component>
</template>

<style scoped>
.bg-chat-pattern {
    background-color: #efeae2;
    background-image: url('/assets/img/wa-pattern.png');
    background-repeat: repeat;
    background-size: 400px;
}
.chat-container {
    height: calc(100vh - 70px);
    margin: -10px -15px -25px -15px; 
}
.chat-container.crm-mode {
    height: calc(100vh - 100px) !important;
    margin: 0 !important;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Panel Widths */
.chat-list-panel {
    width: 360px;
    min-width: 360px;
    transition: all 0.3s ease;
}

.info-sidebar-panel {
    width: 320px;
    min-width: 320px;
    z-index: 100;
}

.chat-container.chat-fullscreen {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    max-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    z-index: 99999 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    border: none !important;
    background: #ffffff;
}

@media (max-width: 767.98px) {
    .chat-container {
        height: calc(100vh - 60px);
        margin: 0;
    }
    .chat-container.crm-mode {
        height: calc(100vh - 80px) !important;
        margin: 0 !important;
    }
    .chat-list-panel, .info-sidebar-panel {
        width: 100% !important;
        min-width: 100% !important;
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
    }
    .mobile-overlay {
        z-index: 1000;
    }
    .chat-header {
        padding: 10px 15px !important;
    }
}

/* Chat Item */
.chat-item { 
    border-bottom: 1px solid transparent;
    border-left: 3px solid transparent;
}
.chat-item:hover { 
    background: #f8fafc;
    transform: translateX(4px);
}
.chat-item.active { 
    background: #eff6ff !important;
    border-left: 3px solid #3b82f6 !important;
}

.avatar-premium {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 16px;
    transition: all 0.3s;
}

/* Dynamic Gradients for Avatars */
.avatar-gradient-0 { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
.avatar-gradient-1 { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.avatar-gradient-2 { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }
.avatar-gradient-3 { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
.avatar-gradient-4 { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }

.chat-item:hover .avatar-premium {
    transform: scale(1.05) rotate(5deg);
}

/* AI Status Pulse */
.ai-status-pulse {
    position: absolute; bottom: -2px; right: -2px;
    width: 12px; height: 12px; background: #8b5cf6;
    border: 2px solid white; border-radius: 50%;
    box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7);
    animation: pulse-purple 2s infinite;
}

@keyframes pulse-purple {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(139, 92, 246, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(139, 92, 246, 0); }
}

.badge-subtle-premium {
    font-size: 9px;
    padding: 2px 8px;
    background: rgba(59, 130, 246, 0.08);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.15);
    border-radius: 100px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}

.shadow-premium-sm {
    box-shadow: 0 4px 15px -3px rgba(59, 130, 246, 0.2) !important;
}

/* Filter Buttons */
.filter-btn {
    border: 1px solid #f1f5f9;
    background: #f8fafc;
    padding: 5px 14px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    transition: all 0.3s;
}
.filter-btn:hover { background: #e2e8f0; color: #1e293b; }
.filter-btn.active { background: #3b82f6; color: white; border-color: #3b82f6; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); }

/* Chat List Header Glassmorphism */
.chat-list-panel .bg-light-subtle {
    background: rgba(255, 255, 255, 0.8) !important;
    backdrop-filter: blur(10px);
    z-index: 10;
}

.search-box .input-group {
    transition: all 0.3s;
}
.search-box .input-group:focus-within {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    border-color: #3b82f6 !important;
}

/* Animations */
.animate-slide-in { animation: slideIn 0.3s ease-out; }
@keyframes slideIn { from { transform: translateX(100%); } to { transform: translateX(0); } }

/* Pulse Ring Animation for Empty State */
.pulse-ring {
    position: absolute; width: 120px; height: 120px; border-radius: 50%;
    background: rgba(59, 130, 246, 0.1); animation: pulse 2s infinite;
}
@keyframes pulse { 0% { transform: scale(0.8); opacity: 1; } 100% { transform: scale(1.5); opacity: 0; } }
.empty-state-illustration { position: relative; display: flex; align-items: center; justify-content: center; }

/* Micro interactions */
.hover-translate-y:hover { transform: translateY(-2px); }
.spin-anim:hover vue-feather { animation: spin 0.8s ease-in-out; }
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.05); border-radius: 10px; }

.message-bubble {
    max-width: 75%;
    padding: 10px 14px;
    border-radius: 16px;
    position: relative;
    border: 1px solid rgba(0,0,0,0.02);
}

.message-bubble.sent {
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    color: #0369a1;
    border-bottom-right-radius: 4px;
}
.message-bubble.sent .message-text {
    color: #0c4a6e;
}

.message-bubble.received {
    background: #ffffff;
    color: #334155;
    border-bottom-left-radius: 4px;
    border: 1px solid rgba(0,0,0,0.05);
}

.message-text {
    line-height: 1.5;
    word-break: break-word;
}
</style>
