
<template>
    <title>AiWhat.in</title>
    <div class="header header-one modern-header shadow-sm border-bottom">
        <!-- Logo Section -->
        <div class="header-left modern-header-left">
            <Link href="/dashboard/" class="logo logo-normal">
                <img src="@assets/logo/logo-preview.png" alt="Logo" class="logo-img" />
            </Link>
        </div>

        <!-- Sidebar Toggle -->
        <a href="javascript:void(0);" id="toggle_btn" @click="toggleSidebar" class="modern-toggle-btn d-none d-lg-inline-flex">
            <i :class="isSidebarMini ? 'fas fa-outdent' : 'fas fa-indent'"></i>
        </a>

        <!-- Mobile Menu Toggle -->
        <a class="mobile_btn" id="mobile_btn" @click="toggleSidebar1">
            <i class="fas fa-outdent"></i>
        </a>

        <div class="sidebar-overlay" :class="{ 'opened': isMobileMenuOpen }" @click="closeSidebar"></div>

        <!-- Header Menu -->
        <ul class="nav nav-tabs user-menu align-items-center ms-auto">
            <!-- AI Dropdown for Mobile -->
            <li class="nav-item dropdown d-lg-none me-2" v-if="$page.props.has_device">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle modern-lang-badge px-2" data-bs-toggle="dropdown">
                    <i class="fas fa-robot me-1"></i> AI
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 m-0 p-3" style="min-width: 200px;">
                    <div class="d-flex flex-column gap-3">
                        <!-- ASISTEN CHAT -->
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-13 text-secondary">Asisten Chat</span>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" role="switch" :checked="$page.props.ai_status" @change="toggleGlobalAi($event.target.checked)">
                            </div>
                        </div>
                        <!-- INFO KATALOG -->
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-13 text-secondary">Info Katalog</span>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" role="switch" :checked="$page.props.ads_status" @change="toggleGlobalAds($event.target.checked)">
                            </div>
                        </div>
                        <!-- LIHAT MEDIA -->
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-13 text-secondary">Lihat Media</span>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" role="switch" :checked="$page.props.media_status" @change="toggleGlobalMedia($event.target.checked)">
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- AI Status Toggles (Desktop) -->
            <li class="nav-item d-none d-lg-flex align-items-center gap-2 me-2 header-ai-toggles" v-if="$page.props.has_device">
                <!-- ASISTEN CHAT -->
                <div class="modern-ai-toggle d-flex flex-column align-items-center px-1 rounded-3">
                    <span class="fw-black text-uppercase label-ai mb-0" :class="$page.props.ai_status ? 'text-success' : 'text-white-50'">ASISTEN CHAT</span>
                    <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                        <input class="form-check-input m-0" type="checkbox" role="switch" :checked="$page.props.ai_status" @change="toggleGlobalAi($event.target.checked)">
                        <span class="status-text ms-1 fw-bold">{{ $page.props.ai_status ? 'ON' : 'OFF' }}</span>
                    </div>
                </div>

                <!-- INFO KATALOG -->
                <div class="modern-ai-toggle d-flex flex-column align-items-center px-1 rounded-3">
                    <span class="fw-black text-uppercase label-ai mb-0" :class="$page.props.ads_status ? 'text-info-custom' : 'text-white-50'">INFO KATALOG</span>
                    <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                        <input class="form-check-input m-0" type="checkbox" role="switch" :checked="$page.props.ads_status" @change="toggleGlobalAds($event.target.checked)">
                        <span class="status-text ms-1 fw-bold">{{ $page.props.ads_status ? 'ON' : 'OFF' }}</span>
                    </div>
                </div>

                <!-- LIHAT MEDIA -->
                <div class="modern-ai-toggle d-flex flex-column align-items-center px-1 rounded-3">
                    <span class="fw-black text-uppercase label-ai mb-0" :class="$page.props.media_status ? 'text-warning' : 'text-white-50'">LIHAT MEDIA</span>
                    <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                        <input class="form-check-input m-0" type="checkbox" role="switch" :checked="$page.props.media_status" @change="toggleGlobalMedia($event.target.checked)">
                        <span class="status-text ms-1 fw-bold">{{ $page.props.media_status ? 'ON' : 'OFF' }}</span>
                    </div>
                </div>
            </li>

            <!-- Tutorial Button -->
            <li class="nav-item me-2 d-flex align-items-center">
                <button @click="openTutorial" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 shadow-sm d-flex align-items-center" style="border-width: 1.5px; font-weight: 600;" title="Tutorial">
                    <i class="fas fa-play-circle"></i> <span class="d-none d-md-inline ms-1">Tutorial</span>
                </button>
            </li>

            <!-- Language Switcher -->
            <li class="nav-item dropdown me-2">
                <a href="javascript:void(0)" class="nav-link dropdown-toggle modern-lang-badge" data-bs-toggle="dropdown" data-bs-display="static">
                    <i class="fas fa-globe me-1"></i>
                    <span>{{ $page.props.locale === 'id' ? 'ID' : 'EN' }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 m-0 animate-slide-in" style="min-width: 120px;">
                    <a class="dropdown-item d-flex align-items-center px-3 py-2" href="/set-locale/id">
                        <span class="me-2">🇮🇩</span>
                        <span>Indonesia</span>
                        <i v-if="$page.props.locale === 'id'" class="fas fa-check ms-auto text-success fs-10"></i>
                    </a>
                    <a class="dropdown-item d-flex align-items-center px-3 py-2" href="/set-locale/en">
                        <span class="me-2">🇺🇸</span>
                        <span>English</span>
                        <i v-if="$page.props.locale === 'en'" class="fas fa-check ms-auto text-success fs-10"></i>
                    </a>
                </div>
            </li>

            <!-- User Menu -->
            <li class="nav-item dropdown main-drop">
                <a href="javascript:void(0)" class="user-link nav-link d-flex align-items-center px-2 gap-1" data-bs-toggle="dropdown" data-bs-display="static">
                    <span class="user-img position-relative">
                        <img :src="userAvatar" alt="avatar" class="rounded-circle profile-img-nav" />
                    </span>
                    <div class="user-info text-end d-none d-sm-block">
                        <h6 class="mb-0 fw-bold user-display-name text-truncate" style="max-width: 80px;">{{ $page.props?.auth?.name ?? "User" }}</h6>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 m-0 animate-slide-in">
                    <div class="dropdown-header p-3 border-bottom d-sm-none text-center">
                        <h6 class="mb-0 font-weight-bold">{{ $page.props?.auth?.name }}</h6>
                    </div>
                    <Link class="dropdown-item d-flex align-items-center px-3 py-2-5" href="/profile">
                        <i class="feather feather-user me-2 text-primary"></i>
                        <span>My Profile</span>
                    </Link>
                    <div class="dropdown-divider m-0"></div>
                    <Link class="dropdown-item d-flex align-items-center px-3 py-2-5 text-danger" href="/logout" @click="logout">
                        <i class="feather feather-power me-2"></i>
                        <span>Logout</span>
                    </Link>
                </div>
            </li>
        </ul>
    </div>
    <FloatingTutorial />
</template>

<script>
import { Link } from "@inertiajs/vue3";
import axios from "axios";
import Swal from "sweetalert2";
import { tutorialState } from '@/Store/tutorial';
import FloatingTutorial from '@/Components/FloatingTutorial.vue';

export default {
    components: {
        Link,
        FloatingTutorial
    },
    data() {
        return {
            isMobileMenuOpen: false,
            isSidebarMini: false
        };
    },

    mounted() {
        if (localStorage.getItem("lang") === null) {
            localStorage.setItem("lang", "id");
        } else {
            this.$i18n.locale = localStorage.getItem("lang");
            const langEl = document.getElementById("_lang");
            if(langEl) langEl.innerHTML = localStorage.getItem("lang") === "id" ? "<span>ID</span>" : "<span>EN</span>";
        }

        this.isSidebarMini = document.body.classList.contains("mini-sidebar");

        document.addEventListener("mouseover", this.handleMouseOver);
        window.addEventListener("mobile-sidebar-close", this.closeSidebar);
    },

    beforeUnmount() {
        document.removeEventListener("mouseover", this.handleMouseOver);
        window.removeEventListener("mobile-sidebar-close", this.closeSidebar);
    },

    methods: {
        handleMouseOver(event) {
            event.stopPropagation();
            var body = document.body;
            var toggleBtn = document.getElementById("toggle_btn");
            var subdropUL = document.getElementsByClassName("subdrop");

            if (body.classList.contains("mini-sidebar") && toggleBtn && toggleBtn.style.display !== "none") {
                var target = event.target.closest(".sidebar");
                if (target) {
                    body.classList.add("expand-menu");
                    for (var i = 0; i < subdropUL.length; i++) {
                        var ul = subdropUL[i].nextElementSibling;
                        if (ul) ul.style.display = "block";
                    }
                } else {
                    body.classList.remove("expand-menu");
                    for (var i = 0; i < subdropUL.length; i++) {
                        var ul = subdropUL[i].nextElementSibling;
                        if (ul) ul.style.display = "none";
                    }
                }
                event.preventDefault();
            }
        },
        toggleSidebar1() {
            this.isMobileMenuOpen = !this.isMobileMenuOpen;
            document.body.classList.toggle("slide-nav");
        },
        closeSidebar() {
            this.isMobileMenuOpen = false;
            document.body.classList.remove("slide-nav");
        },
        toggleSidebar() {
            document.body.classList.toggle("mini-sidebar");
            this.isSidebarMini = document.body.classList.contains("mini-sidebar");
        },
        initFullScreen() {
            if (!document.fullscreenElement && !document.mozFullScreenElement && !document.webkitFullscreenElement) {
                if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                } else if (document.documentElement.mozRequestFullScreen) {
                    document.documentElement.mozRequestFullScreen();
                } else if (document.documentElement.webkitRequestFullscreen) {
                    document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
                }
            } else {
                if (document.cancelFullScreen) {
                    document.cancelFullScreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitCancelFullScreen) {
                    document.webkitCancelFullScreen();
                }
            }
        },
        logout() {
            localStorage.removeItem("user");
            window.location.href = "/logout";
        },
        changeLang(lang) {
            localStorage.setItem("lang", lang);
            this.$i18n.locale = lang;
            const langEl = document.getElementById("_lang");
            if(langEl) langEl.innerHTML = lang === "id" ? "<span>ID</span>" : "<span>EN</span>";
        },
        async toggleGlobalAi(isChecked) {
            try {
                const response = await axios.post("/update-all-ai", {
                    ai: isChecked ? 1 : 0,
                });

                if (response.status === 200) {
                    this.$inertia.reload({ preserveScroll: true });
                } else {
                    alert(response.data.message);
                }
            } catch (error) {
                console.error('Error updating AI status:', error);
            }
        },
        async toggleGlobalAds(isChecked) {
            try {
                const response = await axios.post("/update-all-ads", {
                    active: isChecked ? 1 : 0,
                });

                if (response.status === 200) {
                    this.$inertia.reload({ preserveScroll: true });
                } else {
                    alert(response.data.message);
                }
            } catch (error) {
                console.error('Error updating ADS status:', error);
            }
        },
        async toggleGlobalMedia(isChecked) {
            try {
                const response = await axios.post("/update-all-media", {
                    active: isChecked ? 1 : 0,
                });

                if (response.status === 200) {
                    this.$inertia.reload({ preserveScroll: true });
                } else {
                    alert(response.data.message);
                }
            } catch (error) {
                console.error('Error updating Media status:', error);
            }
        },
        showHelp(type) {
            let title = "";
            let text = "";
            let icon = "info";

            if (type === "ai") {
                title = "Asisten Chat (Master AI)";
                text = "Saklar utama untuk mengaktifkan/menonaktifkan seluruh sistem AI pembalas chat di semua nomor Anda secara sekaligus.";
            } else if (type === "ads") {
                title = "Info Katalog";
                text = "Memberikan izin kepada AI untuk membaca data produk/layanan Anda sehingga AI bisa menjawab pertanyaan seputar katalog jualan Anda.";
            } else if (type === "media") {
                title = "Lihat Media";
                text = "Mengaktifkan kemampuan AI untuk memproses dan menanggapi file media (foto, video, suara) yang dikirim oleh pelanggan.";
            }

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonText: "Mengerti",
                confirmButtonColor: "#3b82f6",
                customClass: {
                    container: 'my-swal'
                }
            });
        },
        openTutorial() {
            tutorialState.open();
        }
    },

    computed: {
        userAvatar() {
            return this.$page.props?.auth?.avatar
                ? `/storage/${this.$page.props.auth.avatar}`
                : "/assets/img/av.jpg";
        },
    },
};
</script>

<style>
/* Global Styles for Mobile Navigation */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1004;
    backdrop-filter: blur(2px);
    transition: opacity 0.3s ease;
}

.sidebar-overlay.opened {
    display: block;
}
</style>

<style scoped>
.modern-header {
    background: #0f172a !important;
    height: 60px;
    display: flex;
    align-items: center;
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 1002;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

.modern-header-left {
    width: 250px;
    height: 60px;
    display: flex;
    align-items: center;
    padding: 0 24px;
    background: transparent;
    transition: all 0.4s ease;
}

.mini-sidebar .modern-header-left {
    width: 80px;
    padding: 0;
    justify-content: center;
}

.logo-img {
    height: 32px;
    width: auto;
    filter: drop-shadow(0 0 8px rgba(255,255,255,0.1));
}

.logo-img-small {
    height: 32px;
    width: auto;
    background: transparent;
    padding: 2px;
    border-radius: 6px;
}

.logo.logo-small-icon {
    display: none;
}

.mini-sidebar .logo.logo-normal {
    display: none;
}

.mini-sidebar .logo.logo-small-icon {
    display: block;
}

.modern-toggle-btn, #toggle_btn {
    color: rgba(255, 255, 255, 0.6) !important;
    font-size: 20px !important;
    width: 40px !important;
    height: 40px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 10px !important;
    margin-left: 10px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.05) !important;
    transition: all 0.3s ease !important;
    float: none !important;
    box-shadow: none !important;
    outline: none !important;
}

@media (max-width: 991.98px) {
    #toggle_btn {
        display: none !important;
    }
}

.modern-toggle-btn:hover, #toggle_btn:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    transform: scale(1.05) !important;
}

.modern-toggle-btn i, #toggle_btn i {
    transition: all 0.4s ease;
}

.icon-link {
    color: rgba(255, 255, 255, 0.65);
    font-size: 18px;
    padding: 10px !important;
    transition: all 0.2s;
    opacity: 0.8;
}

.icon-link:hover {
    color: #ffffff;
    opacity: 1;
    transform: scale(1.1);
}

.modern-lang-badge {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    padding: 5px 12px !important;
    font-size: 10.5px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.9) !important;
    margin-right: 18px;
    transition: all 0.2s;
    letter-spacing: 0.5px;
}

.modern-lang-badge:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    color: #fff !important;
    transform: translateY(-1px);
}

.user-link {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 50px;
    padding: 4px 5px 4px 18px !important;
    transition: all 0.25s;
    margin-right: 10px;
}

.user-link:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.user-display-name {
    font-size: 13.5px;
    color: #ffffff;
    font-weight: 600;
    letter-spacing: -0.1px;
}

.ls-1 { letter-spacing: 0.8px; }
.fs-11 { font-size: 10px; opacity: 0.7; color: rgba(255, 255, 255, 0.9); }

.profile-img-nav {
    width: 32px;
    height: 32px;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
}

.status-indicator {
    width: 10px;
    height: 10px;
    border: 1.5px solid #0f172a;
    border-radius: 50%;
    position: absolute;
    bottom: -1px;
    right: -1px;
    box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.2);
}

.status-indicator.online {
    background: #10b981;
}

.animate-slide-in {
    animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-8px) scale(0.96); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.py-2-5 { padding-top: 10px !important; padding-bottom: 10px !important; }

.dropdown-menu {
    border-radius: 12px;
    padding: 8px;
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    margin-top: 8px !important;
}

.dropdown-item {
    border-radius: 8px;
    padding: 8px 12px !important;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.7);
}

.dropdown-item i {
    font-size: 16px;
    width: 22px;
    text-align: center;
    opacity: 0.7;
}

.dropdown-item:hover {
    background-color: rgba(255, 255, 255, 0.05);
    color: #ffffff;
}

.dropdown-item:hover i {
    opacity: 1;
}

.dropdown-divider {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.modern-ai-toggle {
    background: transparent !important;
    border: none !important;
    padding: 0 10px !important;
}

.label-ai {
    letter-spacing: 0.8px;
    font-size: 8px;
    font-weight: 800;
}

.info-icon {
    font-size: 8px;
    opacity: 0.5;
    transition: opacity 0.2s;
}

.info-icon:hover {
    opacity: 1;
}

.text-info-custom {
    color: #a78bfa !important;
}

.status-text {
    font-size: 9px;
    color: rgba(255, 255, 255, 0.8);
    min-width: 18px;
}

.modern-ai-toggle .form-check-input {
    width: 24px;
    height: 12px;
    cursor: pointer;
    background-color: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.2);
}

.modern-ai-toggle .form-check-input:checked {
    background-color: #10b981;
    border-color: #10b981;
    box-shadow: 0 0 8px rgba(16, 185, 129, 0.4);
}

/* Consolidated Mobile Adaptations */
@media (max-width: 991.98px) {
    .modern-header {
        height: 60px !important;
        padding: 0 10px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: #0f172a !important;
    }

    .header-left.modern-header-left {
        display: flex !important;
        align-items: center !important;
        width: auto !important;
        height: auto !important;
        padding: 0 !important;
        margin: 0 0 0 10px !important;
        position: static !important;
        transform: none !important;
        order: 2 !important;
        z-index: 1001 !important;
    }

    /* Hide logo if screen is very narrow to avoid any overlap */
    @media (max-width: 380px) {
        .header-left.modern-header-left {
            display: none !important;
        }
    }

    .logo-img {
        height: 26px !important;
    }

    .mobile_btn {
        order: 1 !important;
        width: 38px !important;
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 !important;
        position: relative !important;
        z-index: 1005 !important;
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 8px !important;
        color: #ffffff !important;
    }

    .mobile_btn i {
        color: #ffffff !important;
        font-size: 18px !important;
    }

    .user-menu {
        order: 3 !important;
        margin-left: auto !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 0 !important;
        width: auto !important;
        border: none !important;
        z-index: 1005 !important;
    }

    .nav-item {
        margin: 0 !important;
    }

    .user-link {
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        border: none !important;
    }

    .profile-img-nav {
        width: 32px !important;
        height: 32px !important;
        border-width: 1.5px !important;
    }

    .modern-lang-badge {
        margin: 0 !important;
        padding: 5px 10px !important;
        font-size: 11px !important;
        background: rgba(255, 255, 255, 0.1) !important;
    }

    /* Reset any previous bar if still hanging around */
    .header-ai-toggles {
        position: static !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
    }
}
</style>


