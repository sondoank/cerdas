<script setup>
import { ref, onMounted, computed, provide } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import VueFeather from 'vue-feather';
import ExpiredPopup from '@/Components/ExpiredPopup.vue';

const page = usePage();
const user = computed(() => page.props.auth || {});
const stats = computed(() => page.props.global_stats || { remaining_credit: 0 });

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID').format(value || 0);
};

// Map unique identifiers to prevent multiple active menus
const menuItems = computed(() => {
    const items = [
        { id: 'dash',     title: 'Dashboard',      icon: 'grid',           route: 'client.portal.dashboard' },
        { id: 'chat',     title: 'Percakapan',      icon: 'message-square', route: 'chat' },
        { id: 'contacts', title: 'Kontak',           icon: 'users',          route: 'client.portal.contacts' },
        { id: 'history',  title: 'Riwayat Blast',   icon: 'clock',          route: 'client.portal.campaign.history' },
        { id: 'templates',title: 'Template',         icon: 'layout',         route: 'client.portal.templates' },
        { id: 'otp',      title: 'Pengaturan OTP',  icon: 'shield',         route: 'client.portal.otp.settings' },
        { id: 'profile',  title: 'Profil',           icon: 'user',           route: 'client.portal.profile' },
    ];
    
    return items;
});

const adminMenuItems = [
    { id: 'admin-clients', title: 'Manajemen Client', icon: 'users', route: 'admin.portal.clients' },
    { id: 'admin-stats', title: 'Statistik Portal', icon: 'bar-chart-2', route: 'admin.portal.stats' },
];

const isDarkMode = ref(localStorage.getItem('theme') === 'dark');
const isSidebarCollapsed = ref(localStorage.getItem('sidebar_collapsed') === 'true');
const isBalanceCardHidden = ref(localStorage.getItem('balance_card_hidden') !== 'false');
const toggleBalanceCardVisibility = () => {
    isBalanceCardHidden.value = !isBalanceCardHidden.value;
    localStorage.setItem('balance_card_hidden', isBalanceCardHidden.value);
};
const isMobileMenuOpen = ref(false);
const showTour = ref(false);
const tourStep = ref(0);
const toasts = ref([]);

const toggleSidebar = () => {
    isSidebarCollapsed.value = !isSidebarCollapsed.value;
    localStorage.setItem('sidebar_collapsed', isSidebarCollapsed.value);
};

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const toggleDarkMode = () => {
    isDarkMode.value = !isDarkMode.value;
    localStorage.setItem('theme', isDarkMode.value ? 'dark' : 'light');
    applyTheme();
};

const showToast = (message, type = 'success') => {
    const id = Date.now();
    toasts.value.push({ id, message, type });
    setTimeout(() => {
        toasts.value = toasts.value.filter(t => t.id !== id);
    }, 4000);
};

const startTour = () => {
    showTour.value = true;
    tourStep.value = 1;
};

const nextTour = () => {
    if (tourStep.value < 4) tourStep.value++;
    else {
        showTour.value = false;
        localStorage.setItem('tour_completed', 'true');
    }
};

const applyTheme = () => {
    if (isDarkMode.value) {
        document.documentElement.classList.add('dark-mode');
    } else {
        document.documentElement.classList.remove('dark-mode');
    }
};

// Helper for translation
const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

onMounted(() => {
    applyTheme();
    
    // Auto start tour for first time users
    if (!localStorage.getItem('tour_completed')) {
        setTimeout(() => startTour(), 1500);
    }
});

// Provide globally for child components
provide('showToast', showToast);
provide('startTour', startTour);

</script>

<template>
    <div class="d-flex overflow-hidden font-inter main-wrapper-premium" style="height: 100vh; width: 100vw;">
        <!-- Mobile Backdrop -->
        <div v-if="isMobileMenuOpen" @click="isMobileMenuOpen = false" class="mobile-backdrop d-lg-none"></div>

        <!-- Sidebar Premium Collapsible -->
        <aside 
            class="modern-sidebar text-white d-lg-flex flex-column" 
            :class="{ 'collapsed': isSidebarCollapsed, 'mobile-open': isMobileMenuOpen }"
        >
            <!-- Header Logo Area -->
            <div class="p-3 mb-2 sidebar-header d-flex align-items-center" :class="{ 'justify-content-center': isSidebarCollapsed }">
                <div class="logo-container d-flex align-items-center bg-white bg-opacity-10 rounded-pill border border-white border-opacity-10 shadow-sm overflow-hidden transition-all duration-300" :style="isSidebarCollapsed ? 'width: 44px; padding: 6px !important;' : 'width: 100%; padding: 8px;'">
                    <img :src="'/assets/img/aiwhat2.jpg'" alt="AiWhat" style="height: 28px; width: 28px;" class="rounded-circle shadow-sm flex-shrink-0">
                    <div v-if="!isSidebarCollapsed" class="pe-2 transition-all duration-300 logo-text ms-2">
                        <div class="fw-bold text-white tracking-tight" style="font-size: 13px; line-height: 1.1;">Portal Aiwhat</div>
                        <div class="text-white-50 uppercase tracking-widest" style="font-size: 7px; font-weight: 700;">Client</div>
                    </div>
                </div>
            </div>
            
            <!-- Balance Card -->
            <Transition name="fade-slide">
                <div v-if="!isBalanceCardHidden" class="px-3 mb-2 sidebar-balance-area">
                    <div class="balance-card rounded-4 position-relative shadow-sm transition-all duration-300" :class="isSidebarCollapsed ? 'p-2 text-center' : 'p-3'">
                        <div class="position-relative z-1">
                            <div class="d-flex justify-content-between align-items-center mb-1 custom-tooltip-down" :class="{ 'justify-content-center': isSidebarCollapsed }" :data-tooltip="__('Sisa saldo kredit Anda.')">
                                <div v-if="!isSidebarCollapsed" class="small text-white-50 fw-medium balance-label" style="font-size: 11px;">{{ __('Saldo') }}</div>
                                <div class="wallet-icon-bg" :class="{ 'm-0': isSidebarCollapsed }">
                                    <vue-feather type="credit-card" size="14"></vue-feather>
                                </div>
                            </div>
                            <div v-if="!isSidebarCollapsed" class="h4 fw-bold mb-2 text-white balance-amount d-flex align-items-center">
                                <span>Rp {{ formatCurrency(stats.remaining_credit) }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <Link v-if="false" :href="route('topup.index')" class="btn btn-topup-slim w-100 rounded-pill d-flex align-items-center justify-content-center text-decoration-none p-1">
                                    <vue-feather type="plus-circle" size="12"></vue-feather>
                                    <span v-if="!isSidebarCollapsed" class="fw-bold text-uppercase tracking-wider balance-btn-text ms-1" style="font-size: 10px;">{{ __('Topup') }}</span>
                                </Link>
                                <Link v-if="!isSidebarCollapsed" :href="route('client.portal.transactions')" class="text-white-50 text-decoration-none d-flex align-items-center x-small hover-white" style="font-size: 11px;">
                                    <vue-feather type="clock" size="12" class="me-1"></vue-feather>
                                    {{ __('Riwayat') }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>

            <!-- Section Title -->
            <div v-if="!isSidebarCollapsed" class="px-4 mb-2 section-label-area fade-in">
                <div class="sidebar-section-label">{{ __('DASHBOARD') }}</div>
            </div>
            <!-- Navigation -->
            <div class="flex-grow-1 overflow-auto custom-scrollbar transition-all duration-300" :class="{ 'overflow-x-hidden': isSidebarCollapsed }">
                <nav class="nav flex-column">
                    <Link 
                        v-for="item in menuItems" 
                        :key="item.id"
                        :href="route(item.route)"
                        class="nav-link-v2 custom-tooltip"
                        :data-tooltip="isSidebarCollapsed ? __(item.title) : ''"
                        :class="{ 'active': route().current(item.route), 'justify-content-center': isSidebarCollapsed }"
                    >
                        <div v-if="!isSidebarCollapsed" class="nav-indicator"></div>
                        <div class="icon-wrap-v2 d-flex align-items-center justify-content-center" :class="{ 'me-0': isSidebarCollapsed, 'me-3': !isSidebarCollapsed, 'active-icon-box': isSidebarCollapsed && route().current(item.route) }">
                            <vue-feather :type="item.icon" size="20"></vue-feather>
                        </div>
                        <span v-if="!isSidebarCollapsed" class="menu-label-v2 fade-in">{{ __(item.title) }}</span>
                    </Link>

                    <!-- Admin Section -->
                    <template v-if="user.role_id === 1 && !isSidebarCollapsed">
                        <div class="px-4 mt-4 mb-2 fade-in">
                            <div class="sidebar-section-label">ADMINISTRASI</div>
                        </div>
                    </template>

                    <template v-if="user.role_id === 1">
                        <Link 
                            v-for="item in adminMenuItems" 
                            :key="item.id"
                            :href="route(item.route)"
                            class="nav-link-v2 custom-tooltip"
                            :data-tooltip="isSidebarCollapsed ? __(item.title) : ''"
                            :class="{ 'active': route().current(item.route), 'justify-content-center': isSidebarCollapsed }"
                        >
                            <div v-if="!isSidebarCollapsed" class="nav-indicator"></div>
                            <div class="icon-wrap-v2 d-flex align-items-center justify-content-center" :class="{ 'me-0': isSidebarCollapsed, 'me-3': !isSidebarCollapsed, 'active-icon-box': isSidebarCollapsed && route().current(item.route) }">
                                <vue-feather :type="item.icon" size="20"></vue-feather>
                            </div>
                            <span v-if="!isSidebarCollapsed" class="menu-label-v2 fade-in">{{ __(item.title) }}</span>
                        </Link>
                    </template>
                </nav>
            </div>

            <!-- Footer Area -->
            <div class="p-3 border-top border-white border-opacity-5">
                <Link 
                    href="/logout" 
                    method="post" 
                    as="button" 
                    class="logout-link-premium w-100 border-0 mb-3 transition-all"
                    :class="isSidebarCollapsed ? 'justify-content-center p-2' : 'p-3'"
                >
                    <div class="icon-wrap-logout" :class="{ 'm-0': isSidebarCollapsed, 'me-3': !isSidebarCollapsed }">
                        <vue-feather type="log-out" size="18"></vue-feather>
                    </div>
                    <span v-if="!isSidebarCollapsed" class="menu-label-v2 fade-in">{{ __('Keluar') }}</span>
                </Link>

                <div v-if="!isSidebarCollapsed" class="text-center fade-in">
                    <Link :href="route('legal.terms')" class="text-white-50 text-decoration-none xxxx-small hover-text-white transition-all">
                        {{ __('Terms & Conditions') }}
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Main Content Scrollable Area -->
        <main class="flex-grow-1 d-flex flex-column overflow-hidden main-content-area" style="height: 100vh;">
            <!-- Navbar Modern Premium (Sticky at top of Main) -->
            <header class="navbar-v2 py-2 px-1 px-md-4 shadow-premium-lg" style="background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.08) !important; z-index: 1050; flex-shrink: 0;">
                <div class="container-fluid d-flex align-items-center px-0">
                    <!-- Toggle Sidebar Button (Desktop) -->
                    <button @click="toggleSidebar" class="btn-icon-premium border-0 rounded-3 d-none d-lg-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; background: rgba(255,255,255,0.05); color: white;">
                        <vue-feather :type="isSidebarCollapsed ? 'chevron-right' : 'menu'" size="18"></vue-feather>
                    </button>

                    <!-- Mobile View Toggle -->
                    <div class="d-lg-none d-flex align-items-center me-auto">
                        <button @click="toggleMobileMenu" class="btn-icon-premium border-0 rounded-3 d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px; background: rgba(255,255,255,0.05); color: white;">
                            <vue-feather type="menu" size="18"></vue-feather>
                        </button>
                        <div class="logo-box-v2 me-2 shadow-glow-blue" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <vue-feather type="zap" size="12" class="text-white"></vue-feather>
                        </div>
                        <span class="fw-bold text-white small mb-0 tracking-tight">AiWhat</span>
                    </div>
                    
                    <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
                        <!-- Wallet Card Toggle Button -->
                        <button @click="toggleBalanceCardVisibility" class="btn-icon-premium border-0 rounded-circle d-flex align-items-center justify-content-center custom-tooltip me-1" :data-tooltip="isBalanceCardHidden ? __('Tampilkan Dompet Saldo') : __('Sembunyikan Dompet Saldo')" style="width: 38px; height: 38px; background: rgba(255,255,255,0.05); color: #60a5fa; transition: all 0.3s ease;">
                            <vue-feather :type="isBalanceCardHidden ? 'credit-card' : 'eye-off'" size="18"></vue-feather>
                        </button>

                        <!-- Dark Mode Toggle Premium -->
                        <button @click="toggleDarkMode" class="btn-icon-premium border-0 rounded-circle d-flex align-items-center justify-content-center custom-tooltip" :data-tooltip="isDarkMode ? __('Mode Terang') : __('Mode Malam')" style="width: 38px; height: 38px; background: rgba(255,255,255,0.05); color: #fbbf24; transition: all 0.3s ease;">
                            <vue-feather :type="isDarkMode ? 'sun' : 'moon'" size="18"></vue-feather>
                        </button>

                        <!-- Language Switcher Premium -->
                        <div class="dropdown">
                            <button class="btn-navbar-premium dropdown-toggle border-0 rounded-pill d-flex align-items-center px-3 py-1 text-white" type="button" data-bs-toggle="dropdown" style="background: rgba(255,255,255,0.08); transition: all 0.3s ease;">
                                <vue-feather type="globe" size="14" class="me-2 text-info-glow"></vue-feather>
                                <span class="fw-bold small tracking-wider">{{ $page.props.locale === 'id' ? 'ID' : 'EN' }}</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 m-0 p-2 glass-dropdown" style="border-radius: 15px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                                <a class="dropdown-item rounded-3 d-flex align-items-center mb-1 py-2" href="/set-locale/id">
                                    <div class="dot-status me-2" :class="$page.props.locale === 'id' ? 'bg-primary shadow-glow-blue' : 'bg-light'"></div>
                                    <span class="small fw-medium">Bahasa Indonesia</span>
                                </a>
                                <a class="dropdown-item rounded-3 d-flex align-items-center py-2" href="/set-locale/en">
                                    <div class="dot-status me-2" :class="$page.props.locale === 'en' ? 'bg-primary shadow-glow-blue' : 'bg-light'"></div>
                                    <span class="small fw-medium">English (US)</span>
                                </a>
                            </div>
                        </div>

                        <!-- Server Status Glowing -->
                        <div class="status-badge-premium d-none d-md-flex align-items-center px-3 py-1 rounded-pill custom-tooltip" :data-tooltip="__('Seluruh sistem beroperasi dengan normal.')" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);">
                            <span class="status-dot-pulse me-2"></span>
                            <span class="xxxx-small fw-bold text-emerald text-uppercase tracking-widest">{{ __('Server Online') }}</span>
                        </div>

                        <!-- Notification Bell -->
                        <button class="btn-icon-premium position-relative border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-center me-1 custom-tooltip" :data-tooltip="__('Pemberitahuan Sistem')" style="width: 38px; height: 38px; background: rgba(255,255,255,0.05); color: #cbd5e1; transition: all 0.3s ease;">
                            <vue-feather type="bell" size="18"></vue-feather>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle shadow-glow-red" style="margin-top: 5px; margin-left: -5px;"></span>
                        </button>

                        <!-- Profile Badge Dropdown -->
                        <div class="dropdown">
                            <button class="btn-profile-badge d-flex align-items-center border-0 p-1 rounded-pill" type="button" data-bs-toggle="dropdown" style="background: rgba(255,255,255,0.08); transition: all 0.3s ease;">
                                <div class="avatar-nav-v2 me-lg-2 shadow-glow-blue">
                                    {{ user?.name?.charAt(0) || 'U' }}
                                </div>
                                <div class="d-none d-lg-block text-start me-2 pe-1">
                                    <div class="fw-bold text-white small leading-tight">{{ user?.name || 'User' }}</div>
                                    <div class="text-white-50 xxxx-small tracking-wider text-uppercase">{{ user.role_id === 1 ? 'Administrator' : 'Client' }}</div>
                                </div>
                                <vue-feather type="chevron-down" size="12" class="text-white-50 me-2 d-none d-lg-block"></vue-feather>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-premium-lg border-0 m-0 mt-2 p-2 glass-dropdown" style="border-radius: 15px; width: 200px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                                <div class="px-3 py-2 border-bottom border-light mb-2 d-lg-none">
                                    <div class="fw-bold text-dark small">{{ user?.name }}</div>
                                    <div class="text-muted xxxx-small">{{ user?.email }}</div>
                                </div>
                                <Link class="dropdown-item rounded-3 d-flex align-items-center py-2 mb-1" :href="route('client.portal.profile')">
                                    <vue-feather type="user" size="14" class="me-2 text-primary"></vue-feather>
                                    <span class="small fw-medium">{{ __('Profil Saya') }}</span>
                                </Link>
                                <div class="dropdown-divider opacity-50"></div>
                                <Link class="dropdown-item rounded-3 d-flex align-items-center py-2 text-danger" href="/logout" method="post" as="button">
                                    <vue-feather type="log-out" size="14" class="me-2"></vue-feather>
                                    <span class="small fw-medium">{{ __('Keluar') }}</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area (This is the ONLY part that scrolls) -->
            <div class="pt-2 pt-md-3 px-1 px-md-4 pb-5 flex-grow-1 overflow-auto custom-scrollbar-v2 content-slot-area">
                <slot />
            </div>

            <!-- Toast Container -->
            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
                <div v-for="toast in toasts" :key="toast.id" class="toast-premium show mb-2 slide-in-right" :class="'toast-' + toast.type">
                    <div class="d-flex align-items-center p-3">
                        <vue-feather :type="toast.type === 'success' ? 'check-circle' : 'alert-circle'" size="18" class="me-3"></vue-feather>
                        <div class="fw-medium small">{{ toast.message }}</div>
                    </div>
                </div>
            </div>

            <!-- Guided Tour Overlay -->
            <div v-if="showTour" class="tour-overlay d-flex align-items-center justify-content-center">
                <div class="tour-card p-4 rounded-4 shadow-lg scale-in">
                    <div class="text-center mb-3">
                        <div class="tour-step-dot mb-2 mx-auto">{{ tourStep }}/4</div>
                        <h5 class="fw-bold text-dark">{{ 
                            tourStep === 1 ? __('Selamat Datang!') : 
                            tourStep === 2 ? __('Monitoring Real-time') :
                            tourStep === 3 ? __('Manajemen Saldo') : __('Bantuan & Support')
                        }}</h5>
                    </div>
                    <p class="text-muted small text-center px-2">
                        {{ 
                            tourStep === 1 ? __('Mari kita jelajahi fitur-fitur premium di portal baru Anda.') : 
                            tourStep === 2 ? __('Pantau statistik pengiriman Anda langsung dari dashboard utama.') :
                            tourStep === 3 ? __('Kelola saldo kredit dan topup dengan mudah melalui sidebar.') : 
                            __('Butuh bantuan? Tim support kami siap melayani Anda kapan saja.')
                        }}
                    </p>
                    <div class="d-flex gap-2 mt-4">
                        <button @click="showTour = false; localStorage.setItem('tour_completed', 'true')" class="btn btn-light rounded-pill px-4 flex-grow-1 small fw-bold">{{ __('Lewati') }}</button>
                        <button @click="nextTour" class="btn btn-primary rounded-pill px-4 flex-grow-1 small fw-bold">
                            {{ tourStep === 4 ? __('Selesai') : __('Lanjut') }}
                        </button>
                    </div>
                </div>
            </div>
        </main>
        <ExpiredPopup />
    </div>
</template>

<style scoped>
.modern-sidebar {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.05) !important;
    width: 280px;
    min-width: 280px;
    height: 100vh;
    position: relative;
    z-index: 1100;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    overflow-x: visible !important;
    overflow-y: auto;
    scrollbar-width: none; /* Hide scrollbar Firefox */
    -ms-overflow-style: none; /* Hide scrollbar IE/Edge */
}

.modern-sidebar::-webkit-scrollbar,
.collapsed .custom-scrollbar::-webkit-scrollbar {
    display: none !important;
}

.modern-sidebar.collapsed, 
.collapsed .custom-scrollbar {
    scrollbar-width: none !important;
    -ms-overflow-style: none !important;
    overflow-x: hidden !important;
}

.modern-sidebar.collapsed .custom-tooltip::after {
    /* Ensure tooltips still work despite overflow hidden on parent */
    /* We will use a more robust positioning if needed, but let's try hiding the scrollbar first */
}

.modern-sidebar.collapsed {
    width: 80px;
    min-width: 80px;
}

.sidebar-header {
    position: relative;
}

.collapsed-text {
    width: 0;
    opacity: 0;
    visibility: hidden;
    margin: 0 !important;
    overflow: hidden;
}

.collapsed-balance {
    padding-left: 8px !important;
    padding-right: 8px !important;
}

.fade-in {
    animation: fadeIn 0.3s ease forwards;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.balance-label, .balance-amount, .balance-btn-text, .logo-text, .sidebar-section-label {
    transition: all 0.2s ease;
}

@media (max-width: 991.98px) {
    .modern-sidebar {
        position: fixed;
        left: -280px;
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        width: 280px !important;
        min-width: 280px !important;
        z-index: 2000;
        box-shadow: none !important; /* Kill ghost shadow when closed */
    }
    .modern-sidebar.mobile-open {
        left: 0;
        box-shadow: 15px 0 30px rgba(0,0,0,0.5) !important; /* Only show shadow when open */
    }
    .mobile-close-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: auto;
    }
    .main-content-area {
        width: 100%;
    }
}

/* Mobile Overlay */
.mobile-backdrop {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1900;
    animation: fadeIn 0.3s ease;
}

.bg-light-gray {
    background: #f8fafc;
}

.bg-premium-gradient {
    background: #f1f5f9;
    position: relative;
    min-height: 100%;
}

/* Force Hide Back Button if it exists */
.xx-small.fw-bold.text-uppercase, 
Link[href*="dashboard"],
a[href*="dashboard"] span {
    display: none !important;
}

.bg-premium-gradient::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; height: 300px;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.03) 0%, rgba(15, 23, 42, 0) 100%);
    pointer-events: none;
}

.custom-scrollbar-v2::-webkit-scrollbar { width: 6px; }
.custom-scrollbar-v2::-webkit-scrollbar-track { background: rgba(0,0,0,0.02); }
.custom-scrollbar-v2::-webkit-scrollbar-thumb { background: rgba(15, 23, 42, 0.1); border-radius: 10px; }

/* Header & Marketplace */
.marketplace-tab {
    background: #3b82f6;
    color: white;
    border-bottom-left-radius: 12px;
}

.logo-pill {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.sidebar-section-label {
    font-size: 10px;
    font-weight: 800;
    color: #64748b;
    letter-spacing: 0.1em;
}

/* Balance Card */
.balance-card {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #1e40af 100%);
    box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.wallet-icon-bg {
    background: rgba(255, 255, 255, 0.15);
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.btn-topup-slim {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 6px 0;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.btn-topup-slim:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-1px);
}

/* Navigation Links V2 */
.nav-link-v2 {
    display: flex;
    align-items: center;
    padding: 12px 24px;
    color: #94a3b8 !important;
    text-decoration: none !important;
    transition: all 0.3s ease;
    position: relative;
}

.nav-indicator {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 0;
    background: #8b5cf6; /* Purple indicator */
    border-top-right-radius: 4px;
    border-bottom-right-radius: 4px;
    transition: all 0.3s ease;
}

.icon-wrap-v2 {
    color: #64748b;
    transition: all 0.3s ease;
}

.menu-label-v2 {
    font-weight: 500;
    font-size: 14px;
}

.nav-link-v2:hover {
    background: rgba(255, 255, 255, 0.02);
    color: #f1f5f9 !important;
}

/* Active State V2 */
.nav-link-v2.active {
    background: rgba(139, 92, 246, 0.08);
    color: #c084fc !important;
}

.active-icon-box {
    background: rgba(139, 92, 246, 0.2) !important;
    color: #c084fc !important;
    box-shadow: 0 0 15px rgba(139, 92, 246, 0.3);
}

.collapsed .nav-link-v2 {
    padding: 12px 0 !important;
    width: 100%;
}

.collapsed .icon-wrap-v2 {
    color: #94a3b8;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.collapsed .nav-link-v2.active .icon-wrap-v2 {
    background: rgba(139, 92, 246, 0.15);
    color: #c084fc;
}

.nav-link-v2.active .nav-indicator {
    height: 32px;
    background: #a78bfa;
    box-shadow: 0 0 15px rgba(167, 139, 250, 0.6);
}

.nav-link-v2.active .icon-wrap-v2 {
    color: #a78bfa;
}

.badge-soon {
    background: #1e1b4b;
    color: #a78bfa;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 600;
}

/* Footer & Utils */
.account-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.avatar-premium {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    color: white;
    font-size: 14px;
}

.logout-link-premium {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    background: rgba(239, 68, 68, 0.05);
    color: #fca5a5 !important;
    border-radius: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.logout-link-premium:hover {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171 !important;
    transform: translateX(4px);
}

.icon-wrap-logout {
    color: inherit;
    display: flex;
    align-items: center;
}

.x-small { font-size: 11px; }
.hover-bg-white-5:hover { background: rgba(255, 255, 255, 0.05); }

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }

/* Navbar V2 */
.navbar-v2 {
    background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
}

.logo-box-v2 {
    background: #3b82f6;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.status-badge-v2 {
    background: #f0fdf4;
    color: #166534;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
}

.status-dot-v2 {
    width: 6px;
    height: 6px;
    background: #22c55e;
    border-radius: 50%;
    margin-right: 8px;
}

.shadow-premium-lg { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
.shadow-glow-blue { box-shadow: 0 0 15px rgba(59, 130, 246, 0.5); }
.shadow-glow-red { box-shadow: 0 0 10px rgba(239, 68, 68, 0.6); }
.text-info-glow { color: #38bdf8; filter: drop-shadow(0 0 5px rgba(56, 189, 248, 0.5)); }
.text-emerald { color: #10b981; }

.status-dot-pulse {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    position: relative;
}

.status-dot-pulse::after {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: #10b981;
    border-radius: 50%;
    animation: pulse-emerald 2s infinite;
}

@keyframes pulse-emerald {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(3); opacity: 0; }
}

.btn-navbar-premium:hover {
    background: rgba(255,255,255,0.15) !important;
    transform: translateY(-1px);
}

.btn-icon-premium:hover {
    background: rgba(255,255,255,0.12) !important;
    color: white !important;
    transform: scale(1.05);
}

.dot-status {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.glass-dropdown .dropdown-item:hover {
    background: rgba(59, 130, 246, 0.08);
    color: #2563eb;
}

.btn-profile-badge:hover {
    background: rgba(255, 255, 255, 0.15) !important;
}

.avatar-nav-v2 {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 14px;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.leading-tight { line-height: 1.25; }
.hover-text-white:hover { color: white !important; }
.transition-all { transition: all 0.3s ease; }
.xxxx-small { font-size: 9px; }

/* HOVER GLOW ANIMATIONS */
.card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

/* SHIMMER LOADING EFFECT */
@keyframes shimmer {
    0% { background-position: -468px 0; }
    100% { background-position: 468px 0; }
}

.shimmer {
    background: linear-gradient(to right, #eeeeee 8%, #dddddd 18%, #eeeeee 33%);
    background-size: 800px 104px;
    animation: shimmer 1.5s linear infinite forwards;
}

/* TOAST PREMIUM */
.toast-premium {
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    min-width: 280px;
    border-left: 4px solid #3b82f6;
    overflow: hidden;
}

.toast-success { border-left-color: #10b981; color: #065f46; }
.toast-error { border-left-color: #ef4444; color: #7f1d1d; }

/* TOUR OVERLAY */
.tour-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(5px);
    z-index: 10000;
}

.tour-card {
    background: white;
    width: 320px;
    border: 1px solid rgba(255,255,255,0.2);
}

.tour-step-dot {
    background: #3b82f6;
    color: white;
    width: 40px;
    height: 24px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ANIMATIONS */
.slide-in-right {
    animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.scale-in {
    animation: scaleIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes scaleIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* GLOBAL PREMIUM TOOLTIP */
.custom-tooltip {
    position: relative;
    cursor: help;
}

.custom-tooltip::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%) translateY(10px);
    background: rgba(15, 23, 42, 0.95);
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.4;
    white-space: pre-wrap;
    width: max-content;
    max-width: 200px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    z-index: 10000;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.custom-tooltip:hover::after {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0); /* Corrected centering */
}

/* Fix Ghost Shadow: Hide tooltip when data-tooltip is empty */
.custom-tooltip[data-tooltip=""]::after,
.custom-tooltip:not([data-tooltip])::after {
    display: none !important;
}

/* Tooltip yang muncul ke BAWAH - untuk elemen di bagian atas sidebar */
.custom-tooltip-down {
    position: relative;
    cursor: help;
}

.custom-tooltip-down::after {
    content: attr(data-tooltip);
    position: absolute;
    top: 125%;
    left: 50%;
    transform: translateX(-50%) translateY(-10px);
    background: rgba(15, 23, 42, 0.95);
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.4;
    white-space: pre-wrap;
    width: max-content;
    max-width: 200px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    z-index: 99999;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.custom-tooltip-down:hover::after {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}

.custom-tooltip-down[data-tooltip=""]::after,
.custom-tooltip-down:not([data-tooltip])::after {
    display: none !important;
}

.collapsed .custom-tooltip::after {
    left: 85px; /* Position tooltip to the right of sidebar */
    bottom: auto;
    top: 50%;
    transform: translateX(-10px) translateY(-50%);
}

.collapsed .custom-tooltip:hover::after {
    transform: translateX(0) translateY(-50%);
}

.dark-mode .custom-tooltip::after {
    background: rgba(255, 255, 255, 0.95);
    color: #0f172a;
}
</style>

<style>
/* GLOBAL THEME ENGINE - NON SCOPED */
:root {
    --bg-main: #f8fafc;
    --bg-content: #f1f5f9;
    --card-bg: #ffffff;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --border-color: rgba(0,0,0,0.05);
}

.dark-mode {
    --bg-main: #0b0f19;
    --bg-content: #0f172a;
    --card-bg: rgba(30, 41, 59, 0.7);
    --text-main: #f8fafc;
    --text-muted: #94a3b8;
    --border-color: rgba(255, 255, 255, 0.06);
}

/* Base Overrides */
.main-wrapper-premium { background-color: var(--bg-main) !important; transition: background 0.4s ease; }
.main-content-area { background-color: var(--bg-content) !important; transition: background 0.4s ease; }
.content-slot-area { background-color: var(--bg-content) !important; }

/* GLOBAL MOBILE OPTIMIZATION - PREMIUM FULL-BLEED (CONSISTENT) */
@media (max-width: 767.98px) {
    .content-slot-area {
        padding-left: 15px !important; /* Provide breathing room for titles/text */
        padding-right: 15px !important;
        padding-top: 15px !important;
    }
    
    .container, .container-fluid {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
        --bs-gutter-x: 0 !important;
    }
    
    .row > * {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    /* Navbar Mobile Padding */
    .navbar-v2 {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    /* --- Global Mobile Normalization (Full-Bleed Strategy) --- */
    /* Reset container padding to allow cards to touch edges */
    .container-fluid.px-0, 
    .container-fluid.px-4,
    .container-fluid {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    /* Ensure Headings and descriptive text still have safe padding */
    .px-4:not(.card-body), 
    .px-3:not(.card-body),
    .mb-4.px-4,
    .mb-4.px-3 {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    /* Target ALL Card Variants for Negative Margin */
    .card, 
    .card-premium-glass, 
    .card-premium-glass-emerald, 
    .card-premium-glass-indigo, 
    .card-premium-glass-purple,
    .campaign-card {
        margin-left: -15px !important;
        margin-right: -15px !important;
        margin-bottom: 15px !important;
        width: calc(100% + 30px) !important;
        border-radius: 0 !important;
        border-left: none !important;
        border-right: none !important;
        box-shadow: none !important;
    }

    /* Maintain internal card padding for readability */
    .card-body, .table-responsive {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    /* Fix Horizontal Tabs Overflow */
    .nav-tabs-wrapper,
    .target-tabs-premium {
        display: flex !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 15px !important;
        padding-right: 15px !important;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    
    .nav-tabs-wrapper::-webkit-scrollbar,
    .target-tabs-premium::-webkit-scrollbar {
        display: none;
    }

    .tab-btn, .tab-btn-premium {
        flex: 0 0 auto !important;
    }
}

.dark-mode body { background-color: var(--bg-main) !important; color: var(--text-main) !important; }

/* Components - Premium Glassmorphism */
.dark-mode .card:not([style*="linear-gradient"]) {
    background-color: var(--card-bg) !important;
    backdrop-filter: blur(12px) !important;
    border: 1px solid var(--border-color) !important;
    color: var(--text-main) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2) !important;
}

.dark-mode .navbar-v2 {
    background: rgba(15, 23, 42, 0.8) !important;
    backdrop-filter: blur(15px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

/* Handle Subtle Backgrounds (Service Summary cards & Module specific cards) */
.dark-mode .bg-light, 
.dark-mode .bg-light-subtle,
.dark-mode .bg-primary-subtle,
.dark-mode .bg-success-subtle,
.dark-mode .bg-info-subtle,
.dark-mode .bg-warning-subtle,
.dark-mode .bg-indigo-soft,
.dark-mode .bg-emerald-soft,
.dark-mode .bg-blue-soft,
.dark-mode .bg-amber-soft,
.dark-mode .bg-gradient-purple-soft,
.dark-mode .bg-white {
    background: rgba(30, 41, 59, 0.7) !important;
    background-image: none !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #f1f5f9 !important;
}

.dark-mode .feature-card-premium {
    background-color: rgba(30, 41, 59, 0.8) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.dark-mode .text-dark, 
.dark-mode .h1, .dark-mode .h2, .dark-mode .h3, .dark-mode .h4, .dark-mode .h5, .dark-mode .h6,
.dark-mode h1, .dark-mode h2, .dark-mode h3, .dark-mode h4, .dark-mode h5, .dark-mode h6 {
    color: #f8fafc !important;
}

.dark-mode .text-muted, .dark-mode .small.text-muted, .dark-mode .text-purple-dark, .dark-mode .text-indigo, .dark-mode .text-emerald, .dark-mode .text-blue {
    color: #94a3b8 !important;
}

.dark-mode .border, .dark-mode .border-bottom, .dark-mode .border-top, .dark-mode .border-start, .dark-mode .border-end,
.dark-mode .border-indigo-subtle, .dark-mode .border-emerald-subtle, .dark-mode .border-blue-subtle {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

/* Navigation & Tabs Inconsistency Fix */
.dark-mode .nav-pills .nav-link:not(.active),
.dark-mode .nav-tabs .nav-link:not(.active) {
    color: #94a3b8 !important;
    background-color: rgba(255, 255, 255, 0.03) !important;
}

.dark-mode .nav-pills .nav-link.active,
.dark-mode .nav-tabs .nav-link.active {
    background-color: #3b82f6 !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3) !important;
}

.dark-mode .form-control, .dark-mode .form-select, .dark-mode textarea {
    background-color: #020617 !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}

/* Card Badge & Icons */
.dark-mode .badge-official {
    background-color: #1e293b !important;
    color: #f8fafc !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}

.dark-mode .icon-feat-v2, .dark-mode .icon-stat-wrap {
    background-color: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

/* Tables in Dark Mode */
.dark-mode .table {
    color: #cbd5e1 !important;
    background-color: transparent !important;
}
.dark-mode .table thead th {
    background-color: #020617 !important;
    color: #94a3b8 !important;
    border-bottom-color: #334155 !important;
}
.dark-mode .table td {
    border-bottom-color: rgba(255, 255, 255, 0.05) !important;
}

/* Shimmer Dark */
.dark-mode .shimmer {
    background: linear-gradient(to right, #1e293b 8%, #334155 18%, #1e293b 33%) !important;
}

.dark-mode .toast-premium {
    background: rgba(30, 41, 59, 0.95) !important;
    backdrop-filter: blur(10px);
    color: white !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

/* Modal Dark Mode - Premium Obsidian */
.dark-mode .modal-content {
    background-color: #0f172a !important;
    background-image: radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.05) 0, transparent 50%), radial-gradient(at 50% 0%, rgba(139, 92, 246, 0.05) 0, transparent 50%) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    color: #f1f5f9 !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
}

.dark-mode .modal-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    background-color: transparent !important;
}

.dark-mode .modal-footer {
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    background-color: transparent !important;
}

.dark-mode .modal-title {
    color: #f8fafc !important;
    font-weight: 700 !important;
}

.dark-mode label {
    color: #cbd5e1 !important;
    font-weight: 600 !important;
}

.dark-mode .btn-close {
    filter: invert(1) grayscale(100%) brightness(200%) !important;
}

.dark-mode .modal-body {
    background-color: transparent !important;
}

/* Smooth Fade-Slide Transition for Sidebar Balance Card */
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    max-height: 150px;
    opacity: 1;
    overflow: hidden;
}
.fade-slide-enter-from,
.fade-slide-leave-to {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
    margin-bottom: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}
</style>
