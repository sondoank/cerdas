<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { router, usePage, Head, Link } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { watch, ref } from 'vue';
import axios from 'axios';

defineOptions({ layout: MainLayout });

const page = usePage();

watch(() => page.props.flash, (flash) => {
    if (flash?.success) {
        Swal.fire({
            title: 'Berhasil',
            text: flash.success,
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
        });
    }
    if (flash?.error) {
        Swal.fire({
            title: 'Error',
            text: flash.error,
            icon: 'error'
        });
    }
}, { deep: true, immediate: true });

const props = defineProps({
    accounts: Array,
    availablePlatforms: Array
});

const connectPlatform = (platformId) => {
    if (platformId === 'facebook') {
        window.location.href = route('sm_panel.connect.facebook');
    } else if (platformId === 'linkedin') {
        window.location.href = route('sm_panel.connect.linkedin');
    } else if (platformId === 'telegram') {
        showTelegramModal.value = true;
    }
};

const showTelegramModal = ref(false);
const telegramForm = ref({
    bot_token: '',
    chat_id: ''
});

const showEditTelegramModal = ref(false);
const editTelegramForm = ref({
    id: null,
    bot_name: '',
    chat_id: ''
});

const editTelegramAccount = (account) => {
    editTelegramForm.value = {
        id: account.id,
        bot_name: account.account_name,
        chat_id: account.account_id || ''
    };
    showEditTelegramModal.value = true;
};

const updateTelegramChannel = async () => {
    try {
        const response = await axios.post(route('sm_panel.update-telegram-channel', editTelegramForm.value.id), {
            chat_id: editTelegramForm.value.chat_id
        });

        if (response.data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Channel ID berhasil diupdate!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            showEditTelegramModal.value = false;
            router.reload();
        }
    } catch (error) {
        Swal.fire({
            title: 'Error',
            text: error.response?.data?.message || 'Gagal update channel ID',
            icon: 'error'
        });
    }
};

const duplicateTelegramChannel = async () => {
    if (!editTelegramForm.value.chat_id) {
        Swal.fire({ title: 'Error', text: 'Channel ID tidak boleh kosong!', icon: 'error' });
        return;
    }
    
    try {
        const response = await axios.post(route('sm_panel.duplicate-telegram-channel', editTelegramForm.value.id), {
            chat_id: editTelegramForm.value.chat_id
        });

        if (response.data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Channel baru berhasil didaftarkan!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            showEditTelegramModal.value = false;
            router.reload();
        }
    } catch (error) {
        Swal.fire({
            title: 'Error',
            text: error.response?.data?.message || 'Gagal menambah channel',
            icon: 'error'
        });
    }
};

const connectTelegramBot = async () => {
    if (!telegramForm.value.bot_token) {
        Swal.fire({
            title: 'Error',
            text: 'Token bot tidak boleh kosong!',
            icon: 'error'
        });
        return;
    }

    try {
        const response = await axios.post(route('sm_panel.connect.telegram'), {
            bot_token: telegramForm.value.bot_token,
            chat_id: telegramForm.value.chat_id
        });

        if (response.data.success) {
            showTelegramModal.value = false;
            telegramForm.value = { bot_token: '', chat_id: '' };
            
            Swal.fire({
                title: 'Berhasil!',
                text: 'Bot Telegram berhasil terhubung!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });

            // Reload page to show new account
            router.reload();
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal',
            text: error.response?.data?.message || 'Terjadi kesalahan saat menghubungkan bot.',
            icon: 'error'
        });
    }
};

const copyCommand = (command) => {
    navigator.clipboard.writeText(command);
    Swal.fire({
        title: 'Tersalin!',
        text: 'Perintah berhasil disalin ke clipboard.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
};

const toggleAccount = (id) => {
    router.post(route('sm_panel.accounts.toggle', id), {}, {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil',
                text: 'Status akun berhasil diperbarui.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
};

const deleteAccount = (id) => {
    Swal.fire({
        title: 'Hapus Akun?',
        text: 'Anda harus menghubungkan kembali akun ini nanti.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('sm_panel.accounts.delete', id), {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Akun berhasil diputuskan.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
};
</script>

<template>
    <Head title="Kelola Akun Sosial Media" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Akun Sosial Media</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Social Media</li>
                            <li class="breadcrumb-item active">Pengaturan Akun</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <Link :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Connect New Accounts -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-0">Hubungkan Akun Baru</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div v-for="platform in availablePlatforms" :key="platform.id" class="col-md-3 col-6">
                            <div class="platform-card p-4 rounded-4 text-center cursor-pointer border-2 border" 
                                :class="platform.status === 'coming_soon' ? 'opacity-50 grayscale' : 'border-light hover-shadow'"
                                @click="platform.status !== 'coming_soon' && connectPlatform(platform.id)">
                                <div class="mb-3">
                                    <i :class="platform.icon" :style="{ color: platform.color, fontSize: '40px' }"></i>
                                </div>
                                <h6 class="fw-bold mb-1">{{ platform.name }}</h6>
                                <span v-if="platform.status === 'coming_soon'" class="badge bg-secondary rounded-pill">Segera Hadir</span>
                                <span v-else class="text-primary small">Hubungkan <i class="fas fa-chevron-right ms-1"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List of Connected Accounts -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-0">Akun Terhubung ({{ accounts.length }})</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive" v-if="accounts.length > 0">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Platform</th>
                                    <th>Informasi Akun</th>
                                    <th>Status Token</th>
                                    <th>Terakhir Sinkron</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="account in accounts" :key="account.id">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i :class="account.icon" :style="{ color: account.color, fontSize: '24px' }" class="me-2"></i>
                                            <span class="text-capitalize">{{ account.platform }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2" v-if="account.profile_picture">
                                                <img :src="account.profile_picture" class="rounded-circle" width="32" height="32">
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ account.account_name }}</div>
                                                <small class="text-muted">ID: {{ account.account_id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span v-if="account.is_expired" class="badge bg-danger rounded-pill">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Expired
                                        </span>
                                        <span v-else class="badge bg-success rounded-pill">
                                            Valid sampai {{ account.token_expires_at }}
                                        </span>
                                    </td>
                                    <td>{{ account.last_synced_at }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Edit button for Telegram only -->
                                            <button v-if="account.platform === 'telegram'" @click="editTelegramAccount(account)" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button @click="toggleAccount(account.id)" class="btn btn-sm" :class="account.is_active ? 'btn-outline-warning' : 'btn-outline-success'">
                                                {{ account.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                            <button @click="deleteAccount(account.id)" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="text-center py-5">
                        <div class="mb-3 text-muted opacity-25">
                            <i class="fas fa-link fa-4x"></i>
                        </div>
                        <h5 class="text-muted">Belum ada akun sosial media yang terhubung</h5>
                        <p class="text-muted">Hubungkan akun Anda untuk mulai mengotomatisasi postingan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Telegram Bot Connection Modal -->
    <div v-if="showTelegramModal" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-gradient-telegram text-white rounded-top-4">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">
                            <i class="fab fa-telegram me-2"></i>
                            Hubungkan Bot Telegram
                        </h5>
                        <small class="d-block">
                            <a href="/blog/cara-setup-telegram-bot" target="_blank" class="text-white text-decoration-underline">
                                <i class="fas fa-book-open me-1"></i>Lihat Panduan Lengkap
                            </a>
                        </small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" @click="showTelegramModal = false"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Step 1 -->
                    <div class="step-card mb-4 p-4 bg-light rounded-3">
                        <div class="d-flex align-items-start">
                            <div class="step-number me-3">1</div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-2">Buat Bot Telegram</h6>
                                <p class="text-muted mb-3">Klik tombol di bawah untuk membuka BotFather di Telegram:</p>
                                <a href="https://t.me/BotFather" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fab fa-telegram me-2"></i>Buka BotFather
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="step-card mb-4 p-4 bg-light rounded-3">
                        <div class="d-flex align-items-start">
                            <div class="step-number me-3">2</div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-2">Kirim Perintah Ini</h6>
                                <p class="text-muted mb-2">Copy dan paste perintah berikut ke BotFather:</p>
                                <div class="code-box p-3 bg-white rounded-2 border d-flex justify-content-between align-items-center">
                                    <code class="text-primary">/newbot</code>
                                    <button @click="copyCommand('/newbot')" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-copy me-1"></i>Copy
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Ikuti instruksi BotFather untuk memberi nama bot Anda
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="step-card mb-4 p-4 bg-light rounded-3">
                        <div class="d-flex align-items-start">
                            <div class="step-number me-3">3</div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-2">Masukkan Token Bot</h6>
                                <p class="text-muted mb-2">Setelah bot dibuat, BotFather akan memberikan Token. Copy dan paste di sini:</p>
                                <input 
                                    v-model="telegramForm.bot_token" 
                                    type="text" 
                                    class="form-control" 
                                    placeholder="123456789:ABCdefGHIjklMNOpqrsTUVwxyz"
                                />
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Token akan disimpan dengan aman (encrypted)
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Optional: Channel ID -->
                    <div class="step-card p-4 bg-light rounded-3">
                        <div class="d-flex align-items-start">
                            <div class="step-number me-3 bg-secondary">4</div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-2">Channel/Group ID <span class="badge bg-secondary">Opsional</span></h6>
                                <p class="text-muted mb-2">Jika sudah tahu ID Channel/Group, masukkan di sini (bisa diisi nanti):</p>
                                <input 
                                    v-model="telegramForm.chat_id" 
                                    type="text" 
                                    class="form-control" 
                                    placeholder="@channelname atau -100123456789"
                                />
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    Anda bisa mengatur ini nanti setelah bot terhubung
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary" @click="showTelegramModal = false">
                        Batal
                    </button>
                    <button type="button" class="btn btn-success" @click="connectTelegramBot">
                        <i class="fas fa-check me-2"></i>Hubungkan Bot
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Telegram Modal -->
    <div v-if="showEditTelegramModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-gradient-telegram text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fab fa-telegram me-2"></i>
                        Edit Channel Telegram
                    </h5>
                    <button type="button" class="btn-close btn-close-white" @click="showEditTelegramModal = false"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Bot Name</label>
                        <input type="text" class="form-control" :value="editTelegramForm.bot_name" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Channel/Group ID</label>
                        <input type="text" class="form-control" v-model="editTelegramForm.chat_id" placeholder="@channelname atau -1001234567890">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Public: @channelname | Private: -1001234567890
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary" @click="showEditTelegramModal = false">
                            Batal
                        </button>
                        <button type="button" class="btn btn-outline-success" @click="duplicateTelegramChannel">
                            <i class="fas fa-plus-circle me-1"></i>Simpan sebagai Channel Baru
                        </button>
                        <button type="button" class="btn btn-primary" @click="updateTelegramChannel">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.platform-card {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    background-color: #f8f9fa;
    border-color: #2563eb !important;
    transform: translateY(-5px);
}

.grayscale {
    filter: grayscale(1);
}

.rounded-4 {
    border-radius: 1rem !important;
}

.cursor-pointer {
    cursor: pointer;
}

/* Telegram Modal Styles */
.bg-gradient-telegram {
    background: linear-gradient(135deg, #0088cc, #00a0e9);
}

.step-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
    flex-shrink: 0;
}

.step-card {
    transition: all 0.3s ease;
}

.step-card:hover {
    transform: translateX(5px);
}

.code-box {
    font-family: 'Courier New', monospace;
}

.modal.show {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
</style>
