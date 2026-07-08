<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Email Broadcast (Advanced)</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">Super Admin Tools / Email Broadcast</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="row">
                <!-- Data & Guideline Panel -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-chart-pie me-2"></i> Statistik Pengguna
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-secondary fw-semibold">Total Seluruh Email</span>
                                <span class="badge bg-primary rounded-pill px-3 py-2">{{ stats.all }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-secondary fw-semibold">User Aktif</span>
                                <span class="badge bg-success rounded-pill px-3 py-2">{{ stats.active }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary fw-semibold">User Expired</span>
                                <span class="badge bg-danger rounded-pill px-3 py-2">{{ stats.expired }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0" style="border-radius: 12px; background-color: #f8fafc;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-info me-2"></i> Panduan Variabel Dinamis</h6>
                            <p class="small text-muted mb-3">Anda dapat menggunakan kode variabel di bawah ini pada bagian <strong>Judul (Subject)</strong> maupun <strong>Isi Email (Body)</strong>. Sistem akan otomatis merekam data penerima jika datanya tersedia.</p>
                            
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2 d-flex justify-content-between">
                                    <code class="px-2 py-1 rounded bg-white border fw-bold text-dark">{sapaan}</code>
                                    <span class="text-muted w-75 ms-2">(Bapak/Ibu/Sdr)</span>
                                </li>
                                <li class="mb-2 d-flex justify-content-between">
                                    <code class="px-2 py-1 rounded bg-white border fw-bold text-dark">{panggilan}</code>
                                    <span class="text-muted w-75 ms-2">Panggilan akrab user</span>
                                </li>
                                <li class="mb-2 d-flex justify-content-between">
                                    <code class="px-2 py-1 rounded bg-white border fw-bold text-dark">{name}</code>
                                    <span class="text-muted w-75 ms-2">Nama lengkap pengguna</span>
                                </li>
                                <li class="mb-2 d-flex justify-content-between">
                                    <code class="px-2 py-1 rounded bg-white border fw-bold text-dark">{email}</code>
                                    <span class="text-muted w-75 ms-2">Alamat email pengguna</span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <code class="px-2 py-1 rounded bg-white border fw-bold text-dark">{phone}</code>
                                    <span class="text-muted w-75 ms-2">Nomor telepon/WA</span>
                                </li>
                            </ul>
                            
                            <div class="alert alert-info mt-3 p-2 small mb-0">
                                <b>Tips:</b> Variabel seperti sapaan/panggilan akan bekerja paling baik menggunakan metode input <b>Upload Excel</b> atau filter <b>Data Kontak CRM</b>.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Panel -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0" style="border-radius: 12px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-paper-plane me-2"></i> Buat Campaign Email Baru
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Flash Messages -->
                            <div v-if="$page.props.flash && $page.props.flash.success" class="alert alert-success mt-2 mb-4 rounded-3 border-0 shadow-sm">
                                <i class="fas fa-check-circle me-2"></i> {{ $page.props.flash.success }}
                            </div>
                            <div v-if="$page.props.flash && $page.props.flash.error" class="alert alert-danger mt-2 mb-4 rounded-3 border-0 shadow-sm">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ $page.props.flash.error }}
                            </div>

                            <form @submit.prevent="confirmSend">
                                
                                <div class="row">
                                    <!-- Pilih Metode -->
                                    <div class="col-md-5 form-group mb-4">
                                        <label class="fw-bold text-secondary mb-2">Metode <span class="text-danger">*</span></label>
                                        <select v-model="form.method" class="form-select form-control" required>
                                            <option value="" disabled>-- Pilih Metode --</option>
                                            <option value="manual">✍️ Manual (Ketik Email)</option>
                                            <option value="excel">📊 Upload Excel / CSV</option>
                                            <option value="kontak">👥 Kontak Database</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Dynamic Right Column depending on Method -->
                                    <div class="col-md-7 form-group mb-4">
                                        
                                        <!-- If Manual -->
                                        <div v-if="form.method === 'manual'">
                                            <label class="fw-bold text-secondary mb-2">Daftar Email Manual <span class="text-danger">*</span></label>
                                            <textarea 
                                                v-model="form.emails_manual" 
                                                class="form-control" 
                                                rows="3" 
                                                placeholder="pisahkan dengan koma atau baris baru..."
                                                :required="form.method === 'manual'"
                                            ></textarea>
                                            <small class="text-muted d-block mt-1">Contoh: <code>budi@gmail.com, andi@yahoo.com</code></small>
                                        </div>

                                        <!-- If Excel -->
                                        <div v-if="form.method === 'excel'">
                                            <label class="fw-bold text-secondary mb-2">Upload File (.xlsx / .csv) <span class="text-danger">*</span></label>
                                            <input 
                                                type="file" 
                                                class="form-control" 
                                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                                @change="handleFileUpload"
                                                :required="form.method === 'excel'"
                                            >
                                            <small class="text-muted d-block mt-1">
                                                Sistem akan membaca kolom Header: <span class="badge bg-light text-dark fw-normal border">email</span>, <span class="badge bg-light text-dark fw-normal border">name</span>, <span class="badge bg-light text-dark fw-normal border">sapaan</span>, <span class="badge bg-light text-dark fw-normal border">panggilan</span>, 
                                                <strong>serta semua kolom khusus</strong> lainnya di Excel Anda (misal: <code>{harga}</code>, <code>{jatuh_tempo}</code>).
                                            </small>
                                            <div class="text-danger small mt-1" v-if="form.errors.file_excel">{{ form.errors.file_excel }}</div>
                                        </div>

                                        <!-- If Kontak -->
                                        <div v-if="form.method === 'kontak'">
                                            <label class="fw-bold text-secondary mb-2">Pilih Filter Kontak Db <span class="text-danger">*</span></label>
                                            <select v-model="form.target" class="form-select form-control" :required="form.method === 'kontak'" :class="{ 'is-invalid': form.errors.target }">
                                                <option value="" disabled>-- Pilih Target Kampanye --</option>
                                                <optgroup label="Data CRM (Disarankan)">
                                                    <option value="data_kontak">📇 Seluruh Data Kontak CRM (Terlengkap)</option>
                                                </optgroup>
                                                <optgroup label="Data Pengguna Platform">
                                                    <option value="all">🌐 Seluruh Pengguna Platform ({{ stats.all }} akun)</option>
                                                    <option value="active">✅ Hanya User Aktif ({{ stats.active }} akun)</option>
                                                    <option value="expired">⏳ Hanya User Expired ({{ stats.expired }} akun)</option>
                                                </optgroup>
                                                <optgroup label="User Pengguna Paket">
                                                    <option v-for="paket in packages" :key="'pkg-'+paket" :value="paket">📦 Paket {{ paket }}</option>
                                                </optgroup>
                                            </select>
                                            <div class="invalid-feedback" v-if="form.errors.target">{{ form.errors.target }}</div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Template Selection -->
                                <div class="card bg-light border-0 mb-4" style="border-radius: 8px;">
                                    <div class="card-body p-3">
                                        <div class="row align-items-end">
                                            <div class="col-md-8">
                                                <label class="fw-bold text-secondary mb-2 small">Gunakan Template Tersimpan</label>
                                                <select v-model="selectedTemplateId" @change="loadTemplate" class="form-select form-select-sm">
                                                    <option value="">-- Buat Baru / Pilih Template --</option>
                                                    <option v-for="temp in templates" :key="temp.id" :value="temp.id">
                                                        📄 {{ temp.name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-4" v-if="selectedTemplateId">
                                                <button type="button" @click="confirmDeleteTemplate" class="btn btn-outline-danger btn-sm w-100">
                                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="fw-bold text-secondary mb-2">Judul Email (Subject) <span class="text-danger">*</span></label>
                                    <input type="text" v-model="form.subject" class="form-control" placeholder="Contoh: Halo {sapaan} {name}, ini penawaran untuk Anda!" required :class="{ 'is-invalid': form.errors.subject }">
                                    <div class="invalid-feedback" v-if="form.errors.subject">{{ form.errors.subject }}</div>
                                </div>

                                <!-- HTML Body Content -->
                                <div class="form-group mb-4">
                                    <label class="fw-bold text-secondary mb-2 d-flex justify-content-between align-items-center">
                                        <span>Isi Email (Body HTML) <span class="text-danger">*</span></span>
                                    </label>
                                    <textarea 
                                        v-model="form.body_html" 
                                        class="form-control" 
                                        rows="12" 
                                        placeholder="Ketik teks secara langsung, atau masukkan struktur/tag HTML seperti &#x3C;h1&#x3E;, &#x3C;p&#x3E;, atau kode *template* email lainnya..."
                                        required 
                                        :class="{ 'is-invalid': form.errors.body_html }"
                                        style="font-family: monospace; font-size: 13px; background-color: #fcfcfc;"
                                    ></textarea>
                                    <div class="invalid-feedback" v-if="form.errors.body_html">{{ form.errors.body_html }}</div>
                                    <div class="mt-3 p-3 bg-light rounded-3 border">
                                        <h6 class="fw-bold mb-2 small text-primary"><i class="fas fa-magic me-2"></i> Tips Variabel Dinamis</h6>
                                        <p class="mb-0 small text-secondary">
                                            Gunakan kurung kurawal untuk menyisipkan data otomatis:
                                            <code class="mx-1">{sapaan}</code> 
                                            <code class="mx-1">{name}</code> 
                                            <code class="mx-1">{panggilan}</code> 
                                            <code class="mx-1">{phone}</code> 
                                            <code class="mx-1">{email}</code>
                                            <br>
                                            <span v-if="form.method === 'excel'" class="text-success mt-1 d-block">
                                                <i class="fas fa-check-circle me-1"></i> <strong>Khusus Excel:</strong> Apapun nama kolom di file Anda (misal: <code>harga</code>, <code>jatuh_tempo</code>), dapat Anda tulis sebagai variabel <code>{harga}</code>, <code>{jatuh_tempo}</code> dll.
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Submit Section -->
                                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                    <button 
                                        type="button"
                                        @click="promptSaveTemplate"
                                        class="btn btn-outline-primary rounded-3 fw-bold px-4"
                                    >
                                        <i class="fas fa-save me-2"></i> {{ selectedTemplateId ? 'Update Template' : 'Simpan sbg Template' }}
                                    </button>

                                    <button 
                                        type="submit"
                                        class="btn btn-primary btn-lg rounded-3 fw-bold px-5 shadow-sm"
                                        :disabled="form.processing || !form.method"
                                        style="letter-spacing: 0.5px;"
                                    >
                                        <span v-if="form.processing">
                                            <i class="fas fa-spinner fa-spin me-2"></i> Memproses...
                                        </span>
                                        <span v-else>
                                            <i class="fas fa-paper-plane me-2"></i> Kirim Broadcast Sekarang
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import { useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";

export default {
    components: {
        MainLayout,
    },
    props: {
        stats: Object,
        packages: Array,
        templates: Array
    },
    data() {
        return {
            form: useForm({
                method: "",
                target: "",
                emails_manual: "",
                file_excel: null,
                subject: "",
                body_html: "Halo {sapaan} {name}, \n\n<p>Silakan ganti isi ini dengan konten promosi atau informasi Anda.</p>\n\nSalam Hangat,\nTim AiWhat"
            }),
            selectedTemplateId: "",
            templateName: ""
        };
    },
    methods: {
        handleFileUpload(event) {
            this.form.file_excel = event.target.files[0];
        },
        validateForm() {
             if(!this.form.subject || !this.form.body_html || !this.form.method) {
                return false;
             }
             if(this.form.method === 'manual' && !this.form.emails_manual) return false;
             if(this.form.method === 'excel' && !this.form.file_excel) return false;
             if(this.form.method === 'kontak' && !this.form.target) return false;
             return true;
        },
        confirmSend() {
            if(!this.validateForm()) {
                Swal.fire('Oops', 'Lengkapi semua isian form yang wajib diisi!', 'warning');
                return;
            }

            Swal.fire({
                title: "Konfirmasi Pengiriman Broadcast",
                html: `Pastikan semua format target sudah benar.<br><br>Sistem akan mendorong pengiriman ke <b>Background Job Scheduler</b> agar tidak menyebabkan <i>web freeze</i>.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3b82f6",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Masukkan ke Antrean!",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submitForm();
                }
            });
        },
        submitForm() {
            this.form.post('/super-admin/email-broadcast/send', {
                preserveScroll: true,
                forceFormData: true, // required for file upload
                onSuccess: () => {
                    Swal.fire({
                        title: "Selesai!",
                        text: "Tugas sukses dibaca dan dilempar ke Antrean Pengiriman.",
                        icon: "success"
                    });
                },
                onError: (errors) => {
                    console.log(errors);
                    Swal.fire({
                        title: "Terjadi Kesalahan",
                        text: "Mohon periksa form input Anda atau format Excel Anda (pastikan berekstensi csv/xlsx).",
                        icon: "error"
                    });
                }
            });
        },
        loadTemplate() {
            if (!this.selectedTemplateId) {
                this.form.subject = "";
                this.form.body_html = "Halo {sapaan} {name}, \n\n<p>Silakan ganti isi ini dengan konten promosi atau informasi Anda.</p>\n\nSalam Hangat,\nTim AiWhat";
                return;
            }
            const template = this.templates.find(t => t.id === this.selectedTemplateId);
            if (template) {
                this.form.subject = template.subject;
                this.form.body_html = template.body_html;
            }
        },
        promptSaveTemplate() {
            if (!this.form.subject || !this.form.body_html) {
                Swal.fire('Oops', 'Lengkapi Subject dan Body Email terlebih dahulu!', 'warning');
                return;
            }

            let currentName = "";
            if (this.selectedTemplateId) {
                const temp = this.templates.find(t => t.id === this.selectedTemplateId);
                currentName = temp ? temp.name : "";
            }

            Swal.fire({
                title: this.selectedTemplateId ? 'Update Template' : 'Simpan sebagai Template',
                input: 'text',
                inputLabel: 'Nama Template',
                inputValue: currentName,
                inputPlaceholder: 'Masukkan nama template...',
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Nama template harus diisi!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.saveTemplate(result.value);
                }
            });
        },
        saveTemplate(name) {
            const data = {
                id: this.selectedTemplateId,
                name: name,
                subject: this.form.subject,
                body_html: this.form.body_html
            };

            this.$inertia.post('/super-admin/email-templates/save', data, {
                onSuccess: (page) => {
                    Swal.fire('Berhasil', 'Template berhasil disimpan.', 'success');
                    // Reset selection if new
                    if (!this.selectedTemplateId) {
                        this.selectedTemplateId = "";
                    }
                }
            });
        },
        confirmDeleteTemplate() {
            Swal.fire({
                title: "Hapus Template?",
                text: "Tindakan ini tidak dapat dibatalkan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#ef4444",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteTemplate();
                }
            });
        },
        deleteTemplate() {
            this.$inertia.delete(`/super-admin/email-templates/${this.selectedTemplateId}`, {
                onSuccess: () => {
                    Swal.fire('Dihapus', 'Template telah dihapus.', 'success');
                    this.selectedTemplateId = "";
                    this.loadTemplate();
                }
            });
        }
    }
};
</script>

<style scoped>
.dashboard-modern {
    background-color: #f8f9fa;
    min-height: 100vh;
}
.text-gradient {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    padding: 10px 15px;
    transition: all 0.2s;
}
.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
</style>
