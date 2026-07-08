<template>
  <Head title="Pendaftaran Akun Baru | AIWhat" />

  <div class="register-obsidian-wrapper min-vh-100 d-flex flex-column align-items-center justify-content-center font-jakarta py-3 py-md-4">
    <!-- Glow Background Spheres -->
    <div class="glow-sphere sphere-pink"></div>
    <div class="glow-sphere sphere-cyan"></div>
    <div class="glow-sphere sphere-purple"></div>

    <div class="container z-index-10 my-auto">
      <div class="row justify-content-center">
        <div class="col-12 col-xl-10" data-aos="fade-up">
          
          <!-- Logo & Header Section (ATAS) -->
          <div class="text-center mb-4">
            <img :src="'/assets/img/new-logo-aiwhat.png'" alt="AIWhat" class="brand-logo mx-auto mb-2" />
            <h3 class="fw-extrabold text-white mb-1 tracking-tight">
              Otomasi Bisnis dengan <span class="text-gradient-purple">AI CS Terbaru</span>
            </h3>
            <p class="text-purple-light px-4 x-small max-w-xl mx-auto mb-0 fw-medium">
              Solusi all-in-one untuk automasi sistem manajemen, pengelolaan pelanggan, dan operasional bisnis harian yang lebih praktis.
            </p>
          </div>

          <!-- Glass Form Card (BAWAH - Slate Glassmorphism, 1000px Max Width) -->
          <div class="glass-form-card shadow-premium border-glass rounded-5 p-4">
            <!-- Header Card -->
            <div v-if="!showManualPayment" class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom-light">
              <div class="d-flex align-items-center gap-2">
                <div class="badge-icon-wrapper rounded-3 me-1">
                  <vue-feather type="user-plus" size="16" class="text-purple"></vue-feather>
                </div>
                <h6 class="text-white fw-bold mb-0">Formulir Pendaftaran Akun</h6>
              </div>
              <span class="badge badge-purple-soft text-purple uppercase tracking-widest font-extrabold px-3 py-1-5 rounded-pill x-small">OFFICE TIER</span>
            </div>
            <div v-else class="d-flex align-items-center justify-content-center mb-3 pb-2 border-bottom-light text-center">
              <h6 class="text-white fw-bold mb-0">Selesaikan Pembayaran Anda</h6>
            </div>

            <!-- Manual Payment Section -->
            <div v-if="showManualPayment" class="manual-payment-container slide-in mx-auto" style="max-width: 400px;">
              
              <div class="payment-header text-center mb-3">
                <div class="icon-wrapper mb-2 mx-auto bg-purple-soft rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 1px solid rgba(139, 92, 246, 0.3);">
                  <vue-feather type="check" size="24" class="text-purple"></vue-feather>
                </div>
                <h5 class="text-white fw-bold mb-1">Pendaftaran Berhasil!</h5>
                <p class="text-white-50 small mb-0">Selesaikan pembayaran untuk aktivasi</p>
              </div>
              
              <div class="amount-card bg-dark-glass border-glass rounded-4 p-3 text-center mb-3 position-relative overflow-hidden shadow-premium">
                <div class="glow-sphere sphere-purple" style="width: 100px; height: 100px; opacity: 0.3; top: -50px; right: -50px; filter: blur(40px); pointer-events: none;"></div>
                <span class="text-white-50 uppercase tracking-widest x-small fw-bold d-block mb-1">TOTAL TAGIHAN</span>
                <h3 class="text-white fw-extrabold mb-0 d-flex align-items-center justify-content-center gap-1">
                  <span class="fs-6 text-purple-light fw-medium">Rp</span> {{ formatPrice(finalPrice) }}
                </h3>
              </div>

              <div class="qris-card bg-white p-2 rounded-4 shadow-lg mx-auto mb-3 hover-lift" style="max-width: 280px;">
                <img :src="'/images/qris_sony_crm.png'" alt="QRIS Sony CRM" class="img-fluid rounded-3 w-100" />
              </div>

              <div class="instruction-box bg-purple-soft border border-purple border-opacity-25 rounded-3 p-2 d-flex align-items-start gap-2 mb-3 text-start">
                <vue-feather type="info" size="16" class="text-purple-light flex-shrink-0 mt-1"></vue-feather>
                <p class="text-white-50 x-small mb-0 lh-base">
                  Harap <strong class="text-white">konfirmasi bukti pembayaran</strong> via WA agar akun Anda segera aktif.
                </p>
              </div>

              <a href="https://wa.me/6281228060666?text=Halo%20Admin,%20saya%20sudah%20melakukan%20pembayaran%20untuk%20pendaftaran%20akun%20AIWhat.%20Berikut%20bukti%20transfernya." target="_blank" class="btn btn-wa rounded-pill w-100 d-flex align-items-center justify-content-center gap-2 py-2 mb-3 fw-bold shadow-premium hover-lift text-white" style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border: none; font-size: 14px;">
                <i class="fab fa-whatsapp fs-5"></i>
                Konfirmasi ke WA 081228060666
              </a>

              <div class="text-center">
                <a href="/login" class="text-white-50 hover-white text-decoration-none x-small d-inline-flex align-items-center gap-1 transition-all">
                  <vue-feather type="arrow-left" size="12"></vue-feather>
                  Kembali ke Halaman Login
                </a>
              </div>
            </div>

            <!-- Form -->
            <form v-if="!showManualPayment" @submit.prevent="submit" class="premium-form">
              
              <!-- SECTION 1: DATA AKUN (Horizontal Layout) -->
              <div class="row g-3 mb-4 pb-4 border-bottom-light">
                <div class="col-md-4">
                  <label class="form-label-premium">NAMA LENGKAP</label>
                  <div class="input-group-premium">
                    <vue-feather type="user" size="16" class="icon"></vue-feather>
                    <input v-model="form.name" type="text" class="input-field" placeholder="Nama lengkap Anda..." required autofocus>
                  </div>
                  <div v-if="errors.name" class="error-msg">{{ errors.name[0] }}</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label-premium">EMAIL AKTIF</label>
                  <div class="input-group-premium">
                    <vue-feather type="mail" size="16" class="icon"></vue-feather>
                    <input v-model="form.email" type="email" class="input-field" placeholder="nama@email.com" required>
                  </div>
                  <div v-if="errors.email" class="error-msg">{{ errors.email[0] }}</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label-premium">NOMOR WHATSAPP (AKTIF)</label>
                  <div class="input-group-premium">
                    <vue-feather type="phone" size="16" class="icon"></vue-feather>
                    <input v-model="form.phone" type="text" class="input-field" placeholder="Contoh: 628123456789" required>
                  </div>
                  <div v-if="errors.phone" class="error-msg">{{ errors.phone[0] }}</div>
                </div>
              </div>

              <!-- SECTION 2: PILIHAN PAKET (Side-by-Side) -->
              <div class="mb-4">
                <label class="form-label-premium mb-2">PILIH PAKET LANGGANAN</label>
                <div class="row g-3">
                  <!-- Monthly Package (3 Months Min) -->
                  <div class="col-md-6">
                    <div class="pricing-selector-card d-flex align-items-center justify-content-between" :class="{ 'active': form.package === 'monthly' }" @click="selectPackage('monthly')">
                      <div class="d-flex align-items-center gap-3">
                        <div class="custom-radio-button" :class="{ 'checked': form.package === 'monthly' }"></div>
                        <div>
                          <h6 class="text-white fw-bold mb-0 small">Paket Bisnis (3 Bulan)</h6>
                          <p class="text-white-50 xx-small mb-0">Total bayar di awal Rp 750.000</p>
                        </div>
                      </div>
                      <div class="text-end">
                        <span class="pricing-card-amount d-block" style="line-height: 1;">Rp 250rb</span>
                        <span class="text-white-50 xx-small">/bulan</span>
                      </div>
                    </div>
                  </div>

                  <!-- Annual Package -->
                  <div class="col-md-6">
                    <div class="pricing-selector-card d-flex align-items-center justify-content-between" :class="{ 'active': form.package === 'yearly' }" @click="selectPackage('yearly')">
                      <div class="d-flex align-items-center gap-3">
                        <div class="custom-radio-button" :class="{ 'checked': form.package === 'yearly' }"></div>
                        <div>
                          <h6 class="text-white fw-bold mb-0 small d-flex align-items-center gap-2">
                            Paket Pro (1 Tahun)
                            <span class="badge-saving-pill">Hemat 18%</span>
                          </h6>
                          <p class="text-white-50 xx-small mb-0">Pilihan terbaik untuk 12 bulan penuh</p>
                        </div>
                      </div>
                      <span class="pricing-card-amount">Rp 2,45jt</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- SECTION 3: VOUCHER, TOTAL & BUTTON DAFTAR -->
              <div class="row g-3 align-items-end">
                <!-- Voucher Code -->
                <div v-if="form.package === 'yearly'" class="col-md-4 position-relative">
                  <label class="form-label-premium">KODE VOUCHER (OPSIONAL)</label>
                  <div class="input-group voucher-input-group">
                    <input v-model="voucherCode" type="text" class="input-field no-icon voucher-input" placeholder="Masukkan kode promo..." :disabled="voucherApplied">
                    <button type="button" class="btn btn-apply" :disabled="!voucherCode || checkingVoucher || voucherApplied" @click="checkVoucher">
                      <span v-if="checkingVoucher" class="spinner-border spinner-border-sm"></span>
                      <span v-else-if="voucherApplied"><vue-feather type="check" size="14" class="text-success"></vue-feather></span>
                      <span v-else>TERAPKAN</span>
                    </button>
                  </div>
                  <div v-if="voucherMessage" class="voucher-msg" :class="voucherApplied ? 'text-success' : 'text-danger'">
                    {{ voucherMessage }}
                  </div>
                  <div class="position-absolute" style="bottom: -24px; right: 12px;">
                    <a href="https://wa.me/6281228060666?text=Halo%20Admin,%20saya%20ingin%20bertanya%20mengenai%20KODE%20Voucher%20pendaftaran%20AIWhat." target="_blank" class="text-purple-light hover-white text-decoration-none x-small d-inline-flex align-items-center gap-1 transition-all">
                      <vue-feather type="help-circle" size="12"></vue-feather>
                      Tanya KODE Voucher
                    </a>
                  </div>
                </div>

                <!-- Total Payment Summary -->
                <div :class="form.package === 'yearly' ? 'col-md-4' : 'col-md-6'">
                  <label class="form-label-premium">TOTAL BAYAR</label>
                  <div class="pricing-summary-card d-flex justify-content-between align-items-center px-3">
                    <span class="summary-label">TOTAL AKHIR</span>
                    <span class="summary-price">Rp {{ formatPrice(finalPrice) }}</span>
                  </div>
                </div>

                <!-- Pay & Register Button -->
                <div :class="form.package === 'yearly' ? 'col-md-4' : 'col-md-6'">
                  <label class="form-label-premium">&nbsp;</label>
                  <button type="submit" class="btn btn-premium-purple w-100 d-flex align-items-center justify-content-center" :disabled="processing">
                    <span v-if="processing" class="spinner-border spinner-border-sm me-2"></span>
                    DAFTAR & BAYAR <vue-feather type="arrow-right" size="16" class="ms-2"></vue-feather>
                  </button>
                </div>
              </div>
              
            </form>

            <!-- CARD FOOTER (Horizontal Row) -->
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between mt-4 pt-3 border-top-light gap-2">
              <p class="text-white-50 x-small mb-0">Sudah memiliki akun? <Link href="/login" class="text-purple fw-bold text-decoration-none hover-glow">Login ke Dashboard</Link></p>
              
              <a href="/auth/google?type=standard" class="btn btn-google-glass py-2 px-3 rounded-pill fw-bold d-inline-flex align-items-center gap-2 x-small">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" style="width: 14px;">
                Daftar via Google Account
              </a>
            </div>

          </div>
          
          <!-- Copyright Info Footer -->
          <div class="text-center mt-4 opacity-50 hover-opacity-100 transition-all">
            <p class="text-white-50 xx-small mb-0">&copy; {{ new Date().getFullYear() }} AIWhat. All rights reserved &bull; <a href="#" class="text-white text-decoration-none">Ketentuan Layanan</a> &bull; <a href="#" class="text-white text-decoration-none">Kebijakan Privasi</a></p>
          </div>
          
        </div>
      </div>
    </div>

    <!-- Floating WhatsApp CS Button -->
    <a href="https://wa.me/6281228060666?text=Halo%20Admin%20AIWhat,%20saya%20butuh%20bantuan%20pendaftaran" target="_blank" class="floating-wa-btn d-flex align-items-center justify-content-center" title="Hubungi Customer Service">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white" class="bi bi-whatsapp" viewBox="0 0 16 16">
        <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c-.003 1.396.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.005-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
      </svg>
    </a>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import vueFeather from 'vue-feather';
import axios from 'axios';

const form = ref({
  name: '',
  email: '',
  phone: '',
  package: 'monthly', // default monthly
  referral: '',
  kode_diskon: ''
});

const processing = ref(false);
const errors = ref({});
const showManualPayment = ref(false);
const voucherCode = ref('');
const checkingVoucher = ref(false);
const voucherApplied = ref(false);
const voucherMessage = ref('');
const discountAmount = ref(0);

// Base Prices
const prices = {
  monthly: 750000,
  yearly: 2450000
};

const finalPrice = computed(() => {
  const basePrice = prices[form.value.package];
  return Math.max(0, basePrice - discountAmount.value);
});

onMounted(() => {
  // Read referral code from query params
  const urlParams = new URLSearchParams(window.location.search);
  const refCode = urlParams.get('ref') || urlParams.get('kode');
  if (refCode) {
    form.value.referral = refCode;
  }
});

const selectPackage = (pkg) => {
  form.value.package = pkg;
  if (pkg === 'monthly') {
    // Reset voucher jika memilih bulanan
    voucherCode.value = '';
    voucherApplied.value = false;
    discountAmount.value = 0;
    form.value.kode_diskon = '';
    voucherMessage.value = '';
  } else {
    // Revalidasi voucher jika beralih ke tahunan
    if (voucherCode.value) {
      checkVoucher();
    }
  }
};

const checkVoucher = async () => {
  if (!voucherCode.value) return;
  
  // Voucher hanya diperbolehkan untuk paket tahunan
  if (form.value.package !== 'yearly') {
    voucherMessage.value = 'Kupon hanya dapat digunakan untuk Paket Pro (Tahunan).';
    voucherApplied.value = false;
    discountAmount.value = 0;
    form.value.kode_diskon = '';
    return;
  }
  
  checkingVoucher.value = true;
  voucherMessage.value = '';
  
  try {
    const response = await axios.post(route('order.check-diskon'), {
      kode: voucherCode.value,
      email: form.value.email || null, // Pass email to check duplication
      package: form.value.package
    });
    
    if (response.data.success) {
      discountAmount.value = response.data.total_diskon;
      voucherApplied.value = true;
      form.value.kode_diskon = voucherCode.value;
      voucherMessage.value = `Kupon aktif! Potongan Rp ${formatPrice(discountAmount.value)}`;
    }
  } catch (err) {
    voucherApplied.value = false;
    discountAmount.value = 0;
    form.value.kode_diskon = '';
    
    if (err.response && err.response.data && err.response.data.message) {
      voucherMessage.value = err.response.data.message;
    } else {
      voucherMessage.value = 'Voucher tidak valid.';
    }
  } finally {
    checkingVoucher.value = false;
  }
};

const formatPrice = (val) => {
  return new Intl.NumberFormat('id-ID').format(val);
};

const submit = async () => {
  errors.value = {};
  processing.value = true;
  
  try {
    const response = await axios.post('/register', form.value);
    
    if (response.data.success) {
      // Bypassing Midtrans and showing manual payment verification page
      showManualPayment.value = true;
    }
  } catch (err) {
    if (err.response && err.response.status === 422) {
      errors.value = err.response.data.errors || { general: [err.response.data.message] };
    } else if (err.response && err.response.data && err.response.data.message) {
      Swal.fire({
        title: 'Registrasi Gagal',
        text: err.response.data.message,
        icon: 'error'
      });
    } else {
      Swal.fire({
        title: 'Registrasi Gagal',
        text: 'Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.',
        icon: 'error'
      });
    }
  } finally {
    processing.value = false;
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }

.register-obsidian-wrapper {
  background: radial-gradient(circle at 50% 50%, #20133c 0%, #0d081e 60%, #05030c 100%);
  position: relative;
  overflow: hidden;
}

@media (min-width: 992px) {
  .register-obsidian-wrapper {
    height: 100vh;
    overflow: hidden;
  }
}

/* Glow Background Effects */
.glow-sphere {
  position: absolute;
  border-radius: 50%;
  filter: blur(140px);
  z-index: 1;
  pointer-events: none;
  opacity: 0.8;
  animation: float-glow 12s ease-in-out infinite alternate;
}
.sphere-pink {
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(244, 63, 94, 0.25) 0%, transparent 70%);
  top: -100px; left: -100px;
}
.sphere-cyan {
  width: 600px; height: 600px;
  background: radial-gradient(circle, rgba(6, 182, 212, 0.22) 0%, transparent 70%);
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  animation-duration: 16s;
}
.sphere-purple {
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(168, 85, 247, 0.28) 0%, transparent 70%);
  bottom: -100px; right: -100px;
  animation-duration: 14s;
}

@keyframes float-glow {
  0% { transform: translate(0, 0) scale(1); }
  100% { transform: translate(-15px, -15px) scale(1.06); }
}

.z-index-10 { z-index: 10; position: relative; }

.brand-logo {
  height: 54px;
  width: auto;
}

.text-purple-light {
  color: #e9d5ff !important;
}

.text-gradient-purple {
  background: linear-gradient(135deg, #f472b6 0%, #c084fc 50%, #8b5cf6 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Glass Form Card */
.glass-form-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(25px);
  -webkit-backdrop-filter: blur(25px);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-top: 1px solid rgba(255, 255, 255, 0.22);
  border-left: 1px solid rgba(255, 255, 255, 0.22);
  max-width: 1000px;
  margin: 0 auto;
  box-shadow: 
    inset 0 1px 1px rgba(255, 255, 255, 0.1),
    0 25px 60px -12px rgba(0, 0, 0, 0.55), 
    0 0 40px rgba(168, 85, 247, 0.08);
}

.border-bottom-light {
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.badge-icon-wrapper {
  background: rgba(168, 85, 247, 0.2);
  padding: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(168, 85, 247, 0.35);
  box-shadow: 0 0 10px rgba(168, 85, 247, 0.2);
}

/* Badges */
.badge-purple-soft {
  background: linear-gradient(135deg, rgba(168, 85, 247, 0.25) 0%, rgba(236, 72, 153, 0.25) 100%);
  border: 1px solid rgba(168, 85, 247, 0.4);
  color: #f3e8ff !important;
  font-size: 0.65rem;
  letter-spacing: 0.08em;
  padding: 5px 12px;
}
.text-purple { color: #d8b4fe !important; }

/* Form Elements */
.form-label-premium {
  font-size: 0.68rem;
  font-weight: 700;
  color: rgba(255, 255, 255, 0.68);
  margin-bottom: 8px;
  display: block;
  letter-spacing: 0.05em;
}

.input-group-premium {
  position: relative;
  display: flex;
  align-items: center;
  width: 100%;
}

.input-group-premium .icon {
  position: absolute;
  left: 14px;
  color: rgba(255, 255, 255, 0.45);
  transition: color 0.3s ease;
  pointer-events: none;
}

.input-field {
  width: 100%;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 12px;
  padding: 10px 14px 10px 42px;
  color: #ffffff;
  font-size: 0.88rem;
  transition: all 0.25s ease;
  height: 44px;
}

.input-field.no-icon {
  padding-left: 14px;
}

.input-field:focus {
  background: rgba(255, 255, 255, 0.08);
  border-color: #c084fc;
  box-shadow: 0 0 15px rgba(168, 85, 247, 0.25);
  outline: none;
}

.input-field:focus + .icon {
  color: #c084fc;
}

.password-toggle {
  position: absolute;
  right: 14px;
  color: rgba(255, 255, 255, 0.45);
  cursor: pointer;
  display: flex;
  align-items: center;
}
.password-toggle:hover { color: white; }

.error-msg {
  color: #f87171;
  font-size: 0.72rem;
  margin-top: 3px;
}

/* Pricing Selector Cards */
.pricing-selector-card {
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 16px;
  padding: 12px 16px;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}

.pricing-selector-card:hover {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(168, 85, 247, 0.4);
  transform: translateY(-2px);
}

.pricing-selector-card.active {
  background: rgba(168, 85, 247, 0.12);
  border-color: #c084fc;
  box-shadow: 0 8px 25px rgba(168, 85, 247, 0.2);
}

.custom-radio-button {
  width: 18px; height: 18px;
  border-radius: 50%;
  border: 2px solid rgba(255, 255, 255, 0.35);
  position: relative;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.pricing-selector-card.active .custom-radio-button {
  border-color: #c084fc;
  background: rgba(168, 85, 247, 0.2);
}

.custom-radio-button.checked::after {
  content: '';
  position: absolute;
  width: 8px; height: 8px;
  background: #ffffff;
  border-radius: 50%;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  box-shadow: 0 0 8px #c084fc;
}

.pricing-card-amount {
  font-weight: 800;
  font-size: 1.15rem;
  background: linear-gradient(135deg, #ffffff 0%, #c084fc 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  flex-shrink: 0;
}

.pricing-selector-card.active .pricing-card-amount {
  background: linear-gradient(135deg, #ffffff 0%, #f472b6 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

.badge-saving-pill {
  background: rgba(236, 72, 153, 0.2);
  border: 1px solid rgba(236, 72, 153, 0.45);
  color: #fbcfe8;
  font-size: 0.58rem;
  font-weight: 800;
  padding: 2px 6px;
  border-radius: 6px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  display: inline-block;
  line-height: 1;
}

/* Voucher / Total Area */
.voucher-input-group {
  display: flex;
  width: 100%;
}
.voucher-input {
  border-top-right-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  height: 44px !important;
  flex: 1;
}
.btn-apply {
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  height: 44px !important;
  background: rgba(139, 92, 246, 0.2);
  color: #e9d5ff;
  border: 1px solid rgba(139, 92, 246, 0.35);
  border-left: none !important;
  padding: 0 16px;
  font-size: 0.75rem;
  font-weight: 800;
  letter-spacing: 0.05em;
  transition: all 0.2s ease;
}
.btn-apply:hover:not(:disabled) {
  background: rgba(139, 92, 246, 0.4);
  color: #ffffff;
}
.btn-apply:disabled {
  opacity: 0.6;
}
.voucher-msg {
  font-size: 0.7rem;
  margin-top: 4px;
  position: absolute;
  bottom: -20px;
  left: 0;
  white-space: nowrap;
}

/* Summary Card */
.pricing-summary-card {
  height: 44px;
  background: rgba(139, 92, 246, 0.08);
  border: 1px solid rgba(139, 92, 246, 0.25);
  border-radius: 12px;
}
.pricing-summary-card .summary-label {
  font-size: 0.65rem;
  font-weight: 700;
  color: rgba(255, 255, 255, 0.55);
  letter-spacing: 0.05em;
}
.pricing-summary-card .summary-price {
  background: linear-gradient(135deg, #f472b6 0%, #c084fc 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 800;
  font-size: 1.15rem;
}

/* Submit Button */
.btn-premium-purple {
  height: 44px;
  background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);
  border: none;
  color: white;
  border-radius: 12px;
  font-size: 0.85rem;
  font-weight: 700;
  letter-spacing: 0.03em;
  box-shadow: 0 4px 15px rgba(124, 58, 237, 0.35);
  transition: all 0.25s ease;
}
.btn-premium-purple:hover:not(:disabled) {
  background: linear-gradient(135deg, #c084fc 0%, #8b5cf6 100%);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
}
.btn-premium-purple:disabled {
  opacity: 0.6;
  transform: none;
  box-shadow: none;
}

.btn-google-glass {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: white;
  transition: all 0.3s ease;
  height: 38px;
}
.btn-google-glass:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: rgba(255, 255, 255, 0.2);
}

.hover-glow:hover {
  text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
}

.transition-all { transition: all 0.3s ease; }
.x-small { font-size: 0.65rem; }
.xx-small { font-size: 0.6rem; }
.py-1-5 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
.leading-tight { line-height: 1.15; }

/* Floating WhatsApp Button */
.floating-wa-btn {
  position: fixed;
  bottom: 30px;
  right: 30px;
  width: 55px;
  height: 55px;
  background-color: #25D366;
  border-radius: 50%;
  box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
  z-index: 1000;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.floating-wa-btn:hover {
  transform: translateY(-5px) scale(1.05);
  box-shadow: 0 8px 25px rgba(37, 211, 102, 0.6);
  background-color: #128C7E;
}
</style>
