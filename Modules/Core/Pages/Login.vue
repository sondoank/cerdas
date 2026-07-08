<template>
  <div class="main-wrapper ecosystem-login">
    <div class="row g-0 min-vh-100">
      <!-- Left Side: Ecosystem Showcase -->
      <div class="col-lg-7 d-none d-lg-flex align-items-center justify-content-center bg-obsidian overflow-hidden position-relative">
        <div class="glow-sphere-1"></div>
        <div class="glow-sphere-2"></div>
        
        <div class="z-index-10 px-5 text-center" data-aos="fade-right">
          <div class="mb-5">
            <img :src="'/assets/img/new-logo-aiwhat.png'" alt="Logo" class="login-logo-main" />
          </div>
          <h2 class="display-5 fw-extrabold text-white mb-4">The All-in-One <br><span class="text-indigo">Business Super App</span></h2>
          <p class="text-white-50 lead mb-5 mx-auto" style="max-width: 500px;">Tingkatkan efisiensi bisnis Anda dengan 15+ modul terintegrasi. Dari Automasi WhatsApp, Kasir POS, Finance, hingga Manajemen HRD dalam satu ekosistem yang lebih cepat dan cerdas.</p>
          
          <div class="row g-4 text-start">
            <div class="col-4">
              <div class="mini-pillar-card amber">
                <i class="fab fa-whatsapp mb-2"></i>
                <div class="xxxx-small fw-bold">CRM & MARKETING</div>
              </div>
            </div>
            <div class="col-4">
              <div class="mini-pillar-card emerald">
                <i class="fas fa-cash-register mb-2"></i>
                <div class="xxxx-small fw-bold">FINANCE & POS</div>
              </div>
            </div>
            <div class="col-4">
              <div class="mini-pillar-card blue">
                <i class="fas fa-users-cog mb-2"></i>
                <div class="xxxx-small fw-bold">HR & OPERATIONS</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Side: Login Form -->
      <div class="col-lg-5 d-flex align-items-center justify-content-center bg-dark-deep p-4 p-md-5">
        <div class="login-box-premium w-100" style="max-width: 450px;">
          <div class="d-lg-none text-center mb-4">
            <img :src="'/assets/img/new-logo-aiwhat.png'" alt="Logo" style="max-width: 150px;" />
          </div>
          
          <h3 class="fw-bold text-white mb-1">Welcome Back</h3>
          <p class="text-white-50 x-small mb-4">Silakan masuk ke portal ekosistem Anda.</p>

          <form @submit.prevent="submitForm" class="login-form-custom">
            <div class="mb-3">
              <label class="form-label-custom">Email or Username</label>
              <div class="input-group-premium">
                <i class="far fa-envelope icon"></i>
                <input
                  type="text"
                  class="form-control-premium"
                  v-model="form.email_or_username"
                  placeholder="name@example.com"
                  :class="{ 'is-invalid': form.errors.email_or_username }"
                />
              </div>
              <div class="invalid-feedback d-block mt-1 xxxx-small" v-if="form.errors.email_or_username">
                {{ form.errors.email_or_username }}
              </div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label-custom mb-0">Password</label>
                <a class="text-indigo text-decoration-none xxxx-small fw-bold" href="/forgot-password">Forgot?</a>
              </div>
              <div class="input-group-premium">
                <i class="fas fa-lock icon"></i>
                <input
                  :type="showPassword ? 'text' : 'password'"
                  class="form-control-premium"
                  v-model="form.password"
                  placeholder="••••••••"
                  :class="{ 'is-invalid': form.errors.password }"
                />
                <span @click="toggleShow" class="password-toggle">
                  <i :class="showPassword ? 'fas fa-eye' : 'fas fa-eye-slash'"></i>
                </span>
              </div>
              <div class="invalid-feedback d-block mt-1 xxxx-small" v-if="form.errors.password">
                {{ form.errors.password }}
              </div>
            </div>

            <button class="btn btn-indigo-gradient w-100 py-3 fw-bold mb-4" type="submit" :disabled="form.processing">
              <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
              {{ form.processing ? 'Signing in...' : 'Sign In' }}
            </button>

            <div class="divider-premium mb-4">
              <span>Or continue with</span>
            </div>

            <a href="/login/google" class="btn btn-google-premium w-100 py-2 mb-4">
              <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" class="me-2" style="width: 18px;">
              Google Account
            </a>

            <div class="text-center">
              <p class="text-white-50 x-small">
                Don't have an account yet? 
                <a href="/register" class="text-indigo fw-bold text-decoration-none">Register</a>
              </p>
            </div>
          </form>

          <div class="mt-5 text-center">
            <p class="xxxx-small text-white-50 tracking-widest text-uppercase">Powered by AiWhat Ecosystem</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<!-- /Main Wrapper -->
<script setup>
import { ref, computed, onMounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import * as Yup from "yup";
import axios from "axios";

const showPassword = ref(false);

const csrfToken = ref("");

onMounted(() => {
  axios.get("/sanctum/csrf-cookie").then(() => {
    csrfToken.value = document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content");
    form._token = csrfToken.value;
  });
});

const toggleShow = () => {
  showPassword.value = !showPassword.value;
};

const schema = Yup.object({
  email_or_username: Yup.string().required("Email or Username is required"),
  password: Yup.string().required("Password is required"),
});

const buttonLabel = computed(() => (showPassword.value ? "Hide" : "Show"));

const form = useForm({
  email_or_username: "",
  password: "",
  _token: "",
});

const submitForm = () => {
  form.post("/login", {
    onError: (errors) => {
      Swal.fire({
        title: "Error!",
        text: errors.response.data.message,
        icon: "error",
        confirmButtonText: "OK",
      });
    },
  });
};
</script>

<style scoped>
.ecosystem-login {
  min-height: 100vh;
  font-family: 'Plus Jakarta Sans', sans-serif;
  overflow: hidden;
}

.bg-obsidian {
  background: #0f172a;
  position: relative;
}

.bg-dark-deep {
  background: #0b0f19;
}

/* Glow Effects */
.glow-sphere-1 {
  position: absolute; width: 400px; height: 400px;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
  top: -100px; left: -100px;
}
.glow-sphere-2 {
  position: absolute; width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
  bottom: -150px; right: -100px;
}

.z-index-10 { z-index: 10; }

.login-logo-main {
  max-width: 180px;
  filter: drop-shadow(0 0 10px rgba(255,255,255,0.2));
}

.text-indigo { color: #6366f1 !important; }

/* Mini Pillar Cards */
.mini-pillar-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.05);
  border-radius: 16px;
  padding: 15px;
  text-align: center;
  transition: all 0.3s;
}
.mini-pillar-card i { font-size: 20px; display: block; }
.mini-pillar-card.amber { color: #f59e0b; }
.mini-pillar-card.emerald { color: #10b981; }
.mini-pillar-card.blue { color: #3b82f6; }
.mini-pillar-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.06); }

/* Form Elements */
.form-label-custom {
  font-size: 0.75rem;
  font-weight: 600;
  color: #94a3b8;
  margin-bottom: 8px;
  display: block;
}

.input-group-premium {
  position: relative;
  display: flex;
  align-items: center;
}

.input-group-premium .icon {
  position: absolute;
  left: 15px;
  color: #475569;
  font-size: 14px;
}

.form-control-premium {
  width: 100%;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 12px 15px 12px 45px;
  color: white;
  font-size: 0.85rem;
  transition: all 0.3s;
}

.form-control-premium:focus {
  background: rgba(255,255,255,0.05);
  border-color: #6366f1;
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
  outline: none;
}

.password-toggle {
  position: absolute;
  right: 15px;
  color: #475569;
  cursor: pointer;
  transition: color 0.3s;
}
.password-toggle:hover { color: #6366f1; }

.btn-indigo-gradient {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  border: none;
  border-radius: 12px;
  color: white;
  transition: all 0.3s;
}
.btn-indigo-gradient:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4); }

.divider-premium {
  display: flex;
  align-items: center;
  text-align: center;
  color: #475569;
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.divider-premium::before, .divider-premium::after {
  content: '';
  flex: 1;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}
.divider-premium span { padding: 0 15px; }

.btn-google-premium {
  background: white;
  border-radius: 12px;
  color: #1e293b;
  font-weight: 700;
  font-size: 0.85rem;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s;
}
.btn-google-premium:hover { background: #f1f5f9; transform: translateY(-2px); }

.tracking-widest { letter-spacing: 0.2em; }
.xxxx-small { font-size: 0.65rem; }
</style>
