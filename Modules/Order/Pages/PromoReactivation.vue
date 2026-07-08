<template>
    <div class="promo-container">
        <!-- Floating shapes for aesthetic background -->
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>

        <div class="promo-card shadow-lg">
            <div class="card-header bg-gradient-premium text-center py-4 rounded-top border-0">
                <h1 class="font-weight-bold mb-0 text-white" style="letter-spacing: 2px; font-size: 2.5rem;">PELANGGAN SETIA</h1>
                <p class="mb-0 mt-2" style="font-size: 1.1rem; color: rgba(255,255,255,0.85);">Promo Re-Aktivasi Khusus AIWhat</p>
            </div>
            
            <div class="card-body p-5 bg-white position-relative overflow-hidden">
                <div class="text-center mb-4">
                    <h5 class="text-danger text-uppercase mb-3 font-weight-bold" style="letter-spacing: 1px;">Kesempatan Terbatas!</h5>
                    <div class="price-badge d-inline-block px-4 py-2 rounded-pill font-weight-bold text-dark bg-warning shadow-sm mb-3">
                        <i class="fas fa-clock mr-1"></i> Berlaku s/d 30 Maret 2026
                    </div>
                    <div class="price-display text-primary font-weight-bolder mb-2" style="font-size: 4rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                        <span style="font-size: 1.8rem; vertical-align: super; font-weight: 500;">Rp</span>900.000
                    </div>
                    <p class="lead text-dark font-weight-bold mb-1" style="font-size: 1.4rem;">Akses PENUH 1 Tahun (12 Bulan)</p>
                    <p class="text-muted" style="font-size: 1.05rem;">Kembali aktifkan layanan Auto-Reply & Broadcast Anda tanpa batas.</p>
                </div>

                <hr class="my-4" style="border-top: 2px dashed #eaeaea;">

                <div v-if="$page.props.flash.error" class="alert alert-danger shadow-sm border-0 border-left-danger rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ $page.props.flash.error }}
                </div>
                <div v-if="$page.props.flash.success" class="alert alert-success shadow-sm border-0 border-left-success rounded">
                    <i class="fas fa-check-circle mr-2"></i> {{ $page.props.flash.success }}
                </div>

                <form @submit.prevent="submitPromo" class="mt-4">
                    <div class="form-group mb-4">
                        <label for="emailInput" class="font-weight-bold text-dark mb-2" style="font-size: 1.1rem;">Masukkan Email Terdaftar Anda</label>
                        <div class="input-group input-group-lg shadow-sm rounded">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0 text-primary">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                            <input 
                                type="email" 
                                id="emailInput"
                                v-model="form.email" 
                                class="form-control border-left-0 bg-light" 
                                style="font-size: 1.1rem;"
                                placeholder="nama@email.com" 
                                required
                            >
                        </div>
                        <small class="form-text text-muted mt-2">
                            <i class="fas fa-info-circle mr-1"></i> Pastikan menggunakan email yang terhubung dengan akun Anda sebelumnya.
                        </small>
                    </div>

                    <button 
                        type="submit" 
                        class="btn btn-primary btn-lg shadow-lg mt-3 font-weight-bold btn-glow w-100"
                        style="border-radius: 50px; padding: 15px 0; font-size: 1.2rem;"
                        :disabled="isLoading"
                    >
                        <span v-if="isLoading">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Sedang Memproses...
                        </span>
                        <span v-else>
                            Lanjut Pembayaran <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </button>
                </form>

                <div class="mt-5 text-center">
                    <h4 class="font-weight-bold text-secondary" style="letter-spacing: 2px;">AIWhat</h4>
                    <p class="text-muted small mt-2">
                        <i class="fas fa-shield-alt mr-1 text-success"></i> Pembayaran Anda aman dan diproses secara instan oleh sistem pembayaran kami.
                    </p>
                </div>
            </div>
        </div>

        <!-- Snap Midtrans Container -->
        <div id="snap-midtrans"></div>
    </div>
</template>

<script>
export default {
    props: ['promoData', 'clientKey'],
    data() {
        return {
            form: this.$inertia.form({
                email: '',
            }),
            isLoading: false,
        };
    },
    methods: {
        submitPromo() {
            this.isLoading = true;
            this.form.post(route('promo.checkout'), {
                onSuccess: (page) => {
                    this.isLoading = false;
                    const responseData = page.props.flash.data;
                    if (responseData && responseData.snap_token) {
                        this.payWithMidtrans(responseData.snap_token);
                    }
                },
                onError: () => {
                    this.isLoading = false;
                }
            });
        },
        payWithMidtrans(snapToken) {
            if (typeof snap !== "undefined") {
                snap.pay(snapToken, {
                    onSuccess: function(result) {
                        console.log("Success:", result);
                        Swal.fire({
                            title: 'Pembayaran Berhasil!',
                            text: 'Akun Anda telah diaktifkan kembali. Cek email Anda untuk detail Invoice.',
                            icon: 'success',
                            confirmButtonText: 'Tutup'
                        });
                        // Opsional: Redirect ke halaman login 
                    },
                    onPending: function(result) {
                        console.log("Pending:", result);
                        Swal.fire('Menunggu Pembayaran', 'Segera selesaikan pembayaran Anda.', 'info');
                    },
                    onError: function(result) {
                        console.log("Error:", result);
                        Swal.fire('Gagal!', 'Terjadi kesalahan pada pembayaran Anda.', 'error');
                    },
                    onClose: function() {
                        console.log('User closed the popup without finishing the payment');
                    }
                });
            } else {
                Swal.fire("Error", "Sistem Pembayaran (Midtrans) belum siap. Silakan refresh halaman.", "error");
            }
        }
    },
    mounted() {
        const existingScript = document.querySelector('script[src="https://app.midtrans.com/snap/snap.js"]');
        if(!existingScript) {
            let script = document.createElement('script');
            script.src = "https://app.midtrans.com/snap/snap.js";
            script.setAttribute('data-client-key', this.clientKey);
            document.head.appendChild(script);
        }
    }
}
</script>

<style scoped>
.promo-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    position: relative;
    padding: 20px;
    overflow: hidden;
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

/* Force specific colors for our premium gradient to override framework defaults */
.bg-gradient-premium {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%) !important;
    background-color: #1e3c72 !important;
}

.promo-card {
    border-radius: 20px;
    border: none;
    max-width: 550px;
    width: 100%;
    z-index: 10;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.card-header {
    border-top-left-radius: 20px !important;
    border-top-right-radius: 20px !important;
}

.border-left-danger {
    border-left: 4px solid #dc3545 !important;
}

.border-left-success {
    border-left: 4px solid #28a745 !important;
}

.btn-glow {
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
    transition: all 0.3s ease;
    background: linear-gradient(to right, #0062E6, #33AEFF) !important;
    border: none;
}

.btn-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.6);
}

/* Form Styling */
.input-group-text {
    border: 1px solid #ced4da;
}
.form-control:focus {
    box-shadow: none;
    border-color: #80bdff;
}
.input-group:focus-within {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
}

/* Floating Shapes Background */
.shape {
    position: absolute;
    filter: blur(80px);
    z-index: 1;
    opacity: 0.6;
}
.shape-1 {
    top: -10%; left: -10%;
    width: 300px; height: 300px;
    background-color: #ff9a9e;
    border-radius: 50%;
}
.shape-2 {
    bottom: -10%; right: -5%;
    width: 400px; height: 400px;
    background-color: #a18cd1;
    border-radius: 50%;
}
.shape-3 {
    top: 30%; left: 60%;
    width: 250px; height: 250px;
    background-color: #fecfef;
    border-radius: 50%;
}

/* Utility constraints missing in some Bootstrap versions */
.w-100 {
    width: 100% !important;
}
</style>
