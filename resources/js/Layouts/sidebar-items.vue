<template>
    <ul class="sidebar-vertical" v-if="sideBarData && sideBarData.length > 0">
        <!-- [NEW] Credit Balance Card (Show for Premium Tiers & Admin) -->
        <Transition name="fade-slide">
            <li class="px-2 mb-3 mt-2" v-if="!isBalanceCardHidden && ($page.props.auth?.role_id === 1 || $page.props.auth?.produk === 'Office' || $page.props.auth?.produk === 'Corporate' || $page.props.auth?.email === 'sehatbahagiacinta@gmail.com' || $page.props.auth?.email === 'geraikitakita@gmail.com' || $page.props.auth?.email === 'fxacademyid@gmail.com' || $page.props.auth?.email === 'lisonahmad@gmail.com' || $page.props.auth?.email === 'bchnilamongan@gmail.com' || $page.props.auth?.email === 'toserbapodomoro@gmail.com') && $page.props.auth?.credit_balance !== undefined">
                <div class="credit-card p-3 rounded-3 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-white opacity-75 small fw-medium">{{ __('Saldo System') }}</span>
                        <div class="credit-icon">
                            <i class="fas fa-wallet text-white"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <h4 class="text-white mb-0 fw-bold">Rp {{ formatCurrency($page.props.auth?.credit_balance) }}</h4>
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <router-link to="/topup" class="text-white text-decoration-none x-small fw-bold border border-white border-opacity-25 px-2 py-1 rounded">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('TOPUP') }}
                        </router-link>
                        <router-link to="/billing-history" class="text-white-50 text-decoration-none x-small hover-white">
                            <i class="fas fa-history me-1"></i> {{ __('Riwayat') }}
                        </router-link>
                    </div>
                </div>
            </li>
        </Transition>

        <!-- Section: MAIN MENU -->
        <li class="menu-title modern-menu-title d-flex justify-content-between align-items-center" v-if="$page.props.auth?.role_id === 1 || hasMainItems" style="padding-right: 20px !important;">
            <span>{{ __('MAIN MENU') }}</span>
            <button type="button" @click="toggleBalanceCard" class="btn btn-link p-0 border-0 shadow-none d-flex align-items-center hover-white-icon" style="background: transparent; color: #94a3b8; transition: all 0.2s ease;" :title="isBalanceCardHidden ? 'Tampilkan Saldo' : 'Sembunyikan Saldo'">
                <i class="fas" :class="isBalanceCardHidden ? 'fa-eye-slash' : 'fa-eye'" style="font-size: 13px;"></i>
            </button>
        </li>

        <!-- Main Menus (Excluding ADMIN) -->
        <template v-for="item in processedSideBarData.main" :key="'main-' + item.title">
            <li v-if="item.title && item.title !== 'Main Menu'" class="menu-title modern-menu-title">
                <span>{{ item.title }}</span>
            </li>
            <template v-for="menu in item.menu" :key="menu.menuValue">
                <li v-if="!menu.hasSubRoute && menu.view !== false" :class="{ 'active': currentPath === menu.route }">
                    <router-link :to="menu.route" class="modern-menu-link">
                        <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                        <span>{{ $t(menu.menuValue) }}</span>
                        <span v-if="menu.changeLogVersion" class="badge bg-primary rounded-pill badge-new">v2.0</span>
                    </router-link>
                </li>
                
                <li class="submenu" v-else-if="menu.view !== false">
                    <div v-if="$page.props.auth?.role_id === 1 || $page.props.auth?.exp_date > now()">
                        <a href="javascript:void(0)" @click="expandSubMenus(menu)"
                            class="modern-menu-link"
                            :class="{ 
                                subdrop: menu.showSubRoute, 
                                active: route_array[1] === menu.active_link || isMenuParentActive(menu)
                            }">
                            <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                            <span>{{ $t(menu.menuValue) }}</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="modern-submenu" :class="{ 'd-block': menu.showSubRoute, 'd-none': !menu.showSubRoute }">
                            <li v-for="subMenu in menu.subMenus" :key="subMenu.menuValue"
                                :class="{ active: isSubMenuActive(subMenu) }">
                                <router-link :to="subMenu.route" class="modern-submenu-link" :class="{ active: isSubMenuActive(subMenu) }">
                                    <span class="submenu-dot"></span>
                                    <span>{{ $t(subMenu.menuValue) }}</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </template>
        </template>

        <!-- APK Mobile Agen - ditampilkan via MenuHelpers di grup TOOLS -->

        <!-- SEO & Marketplace Section -->
        <template v-if="$page.props.auth?.access_seo ?? false">
            <li class="menu-title modern-menu-title">
                <span>{{ __('SEO & MARKETPLACE') }}</span>
            </li>
            <li>
                <a href="/sso/generate" class="modern-menu-link text-info fw-bold">
                    <i class="feather feather-globe text-info"></i>
                    <span>SEO & Marketplace</span>
                    <span class="badge bg-info rounded-pill badge-new">New App</span>
                </a>
            </li>

            <!-- SOCIAL MEDIA MANAGEMENT -->
            <template v-if="$page.props.auth?.access_sosial_media ?? false">
                <li class="submenu">
                    <a href="javascript:void(0)" @click="expandSubMenus(socialMediaMenu)"
                        class="modern-menu-link"
                        :class="{ 
                            subdrop: socialMediaMenu.showSubRoute, 
                            active: currentPath.includes('/social-media-panel') 
                        }">
                        <i :class="'feather feather-' + socialMediaMenu.icon"></i>
                        <span>{{ socialMediaMenu.menuValue }}</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="modern-submenu" :class="{ 'd-block': socialMediaMenu.showSubRoute, 'd-none': !socialMediaMenu.showSubRoute }">
                        <li v-for="subMenu in socialMediaMenu.subMenus" :key="subMenu.menuValue"
                            :class="{ active: currentPath === subMenu.route }">
                            <router-link :to="subMenu.route" class="modern-submenu-link" :class="{ active: currentPath === subMenu.route }">
                                <span class="submenu-dot"></span>
                                <span>{{ subMenu.menuValue }}</span>
                            </router-link>
                        </li>
                    </ul>
                </li>
            </template>

            <!-- LOCAL SEO & REVIEW -->
            <template v-if="$page.props.auth?.access_local_seo ?? false">
                <li class="submenu">
                    <a href="javascript:void(0)" @click="expandSubMenus(localSeoMenu)"
                        class="modern-menu-link"
                        :class="{ 
                            subdrop: localSeoMenu.showSubRoute, 
                            active: currentPath.includes('/local-seo') 
                        }">
                        <i :class="'feather feather-' + localSeoMenu.icon"></i>
                        <span>{{ localSeoMenu.menuValue }}</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="modern-submenu" :class="{ 'd-block': localSeoMenu.showSubRoute, 'd-none': !localSeoMenu.showSubRoute }">
                        <li v-for="subMenu in localSeoMenu.subMenus" :key="subMenu.menuValue"
                            :class="{ active: currentPath === subMenu.route }">
                            <router-link :to="subMenu.route" class="modern-submenu-link" :class="{ active: currentPath === subMenu.route }">
                                <span class="submenu-dot"></span>
                                <span>{{ subMenu.menuValue }}</span>
                            </router-link>
                        </li>
                    </ul>
                </li>
            </template>
        </template>



        <!-- ACCOUNT SETTINGS (ditampilkan setelah SEO & MARKETPLACE) -->
        <template v-for="item in processedSideBarData.account" :key="'account-' + item.title">
            <li class="menu-title modern-menu-title">
                <span>{{ item.title }}</span>
            </li>
            <template v-for="menu in item.menu" :key="'acc-' + menu.menuValue">
                <li v-if="!menu.hasSubRoute && menu.view !== false" :class="{ 'active': currentPath === menu.route }">
                    <router-link :to="menu.route" class="modern-menu-link">
                        <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                        <span>{{ $t(menu.menuValue) }}</span>
                    </router-link>
                </li>
                <li class="submenu" v-else-if="menu.view !== false">
                    <div v-if="$page.props.auth?.role_id === 1 || $page.props.auth?.exp_date > now()">
                        <a href="javascript:void(0)" @click="expandSubMenus(menu)"
                            class="modern-menu-link"
                            :class="{ subdrop: menu.showSubRoute, active: route_array[1] === menu.active_link || isMenuParentActive(menu) }">
                            <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                            <span>{{ $t(menu.menuValue) }}</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="modern-submenu" :class="{ 'd-block': menu.showSubRoute, 'd-none': !menu.showSubRoute }">
                            <li v-for="subMenu in menu.subMenus" :key="subMenu.menuValue"
                                :class="{ active: currentPath === subMenu.active_link }">
                                <router-link :to="subMenu.route" class="modern-submenu-link" :class="{ active: currentPath === subMenu.route }">
                                    <span class="submenu-dot"></span>
                                    <span>{{ $t(subMenu.menuValue) }}</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </template>
        </template>

        <!-- ADMIN Menu Section -->
        <template v-for="item in processedSideBarData.admin" :key="'admin-grp-' + item.title">
            <li class="menu-title modern-menu-title" v-if="$page.props.auth?.role_id === 1">
                <span>{{ item.title.toLowerCase().includes('main') ? 'ADMIN TOOLS' : item.title }}</span>
            </li>
            <template v-for="menu in item.menu" :key="'admin-' + menu.menuValue">
                <!-- Direct link menu (separateRoute, no subMenus) -->
                <li v-if="!menu.hasSubRoute && menu.view !== false" :class="{ 'active': currentPath === menu.route }">
                    <router-link :to="menu.route" class="modern-menu-link"
                        v-if="$page.props.auth?.role_id === 1">
                        <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                        <span>{{ $t(menu.menuValue) }}</span>
                    </router-link>
                </li>
                <!-- Expandable parent menu (has subMenus) -->
                <li class="submenu" v-else-if="menu.view !== false">
                    <div v-if="$page.props.auth?.role_id === 1 || $page.props.auth?.exp_date > now()">
                        <a href="javascript:void(0)" @click="expandSubMenus(menu)"
                            class="modern-menu-link"
                            :class="{ 
                                subdrop: menu.showSubRoute, 
                                active: route_array[1] === menu.active_link || isMenuParentActive(menu)
                            }">
                            <i :class="'feather feather-' + menu.icon" :style="menu.icon_color ? `color: ${menu.icon_color} !important;` : ''"></i>
                            <span>{{ $t(menu.menuValue) }}</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="modern-submenu" :class="{ 'd-block': menu.showSubRoute, 'd-none': !menu.showSubRoute }">
                            <li v-for="subMenu in menu.subMenus" :key="subMenu.menuValue"
                                :class="{ active: currentPath === subMenu.active_link }">
                                <router-link :to="subMenu.route" class="modern-submenu-link" :class="{ active: currentPath === subMenu.route }">
                                    <span class="submenu-dot"></span>
                                    <span>{{ $t(subMenu.menuValue) }}</span>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>
            </template>
        </template>

        <!-- Separate Logo Out at the very end -->
        <li>
            <router-link to="/logout" class="modern-menu-link text-logout">
                <i class="feather feather-power"></i>
                <span>{{ __('Log Out') }}</span>
            </router-link>
        </li>

        <!-- Spacer + Terms & Conditions Footer -->
        <li class="sidebar-footer-spacer"></li>
        <li class="sidebar-footer">
            <div class="sidebar-footer-inner">
                <a href="/terms-and-conditions" target="_blank" class="sidebar-footer-link">Terms &amp; Conditions</a>
                <span class="sidebar-footer-divider">·</span>
                <a href="/privacy-policy" target="_blank" class="sidebar-footer-link">Privacy Policy</a>
                <span class="sidebar-footer-divider">·</span>
                <span class="sidebar-footer-copy">© {{ new Date().getFullYear() }} AiWhat.in</span>
            </div>
        </li>
    </ul>
    <div v-else class="p-4 text-center text-muted">
        <small>Loading menu...</small>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
    components: {
        Link,
    },
    data() {
        return {
            isBalanceCardHidden: localStorage.getItem('balance_card_hidden') !== 'false',
            sideBarData: [],
            route_array: [],
            multilevel: [false, false, false],
            prod: false,
            socialMediaMenu: {
                menuValue: "Sosial Media Manajemen",
                hasSubRoute: true,
                showSubRoute: false,
                icon: "share-2",
                active_link: "sm_panel",
                subMenus: [
                    { menuValue: "Dashboard Penjadwalan", route: "/social-media-panel/dashboard", active_link: "/social-media-panel/dashboard" },
                    { menuValue: "Akun Terhubung", route: "/social-media-panel/accounts", active_link: "/social-media-panel/accounts" },
                    { menuValue: "Buat Konten & Jadwal", route: "/social-media-panel/posts/create", active_link: "/social-media-panel/posts/create" },
                    { menuValue: "Kalender Konten", route: "/social-media-panel/calendar", active_link: "/social-media-panel/calendar" },
                ]
            },
            localSeoMenu: {
                menuValue: "Local SEO & Review",
                hasSubRoute: true,
                showSubRoute: false,
                icon: "map-pin",
                active_link: "local-seo",
                subMenus: [
                    { menuValue: "Profil Google Business", route: "/local-seo/profile", active_link: "/local-seo/profile" },
                    { menuValue: "Postingan Google Maps", route: "/local-seo/posts", active_link: "/local-seo/posts" },
                    { menuValue: "Monitoring Review", route: "/local-seo/reviews", active_link: "/local-seo/reviews" },
                    { menuValue: "Wawasan Bisnis", route: "/local-seo/insights", active_link: "/local-seo/insights" },
                ]
            },

        };
    },
    computed: {
        currentPath() {
            return this.$page.url;
        },

        processedSideBarData() {
            if (!this.sideBarData) return { main: [], account: [], admin: [] };
            
            let main = [];
            let account = [];
            let admin = [];

            this.sideBarData.forEach(item => {
                let mainItems = [];
                let adminItems = [];

                if (item.menu) {
                    item.menu.forEach(menu => {
                        if (menu.view === false) return;
                        
                        // Hide Upgrade Paket menu
                        if (menu.menuValue && (menu.menuValue.toLowerCase() === 'upgrade paket' || menu.menuValue.toLowerCase() === 'upgrade paket')) return;
                        
                        if (menu.menuValue === 'ADMIN' || (item.title && item.title.toLowerCase().includes('admin'))) {
                            adminItems.push(menu);
                        } else {
                            mainItems.push(menu);
                        }
                    });
                }

                // Pisahkan ACCOUNT SETTINGS dari main agar bisa dirender setelah SEO & MARKETPLACE
                if (item.title && item.title === 'ACCOUNT SETTINGS') {
                    if (mainItems.length > 0) {
                        account.push({ ...item, menu: mainItems });
                    }
                } else {
                    if (mainItems.length > 0) {
                        main.push({ ...item, menu: mainItems });
                    }
                }
                if (adminItems.length > 0) {
                    admin.push({ ...item, menu: adminItems });
                }
            });

            return { main, account, admin };
        },
        hasMainItems() {
            return this.processedSideBarData.main.length > 0;
        }
    },
    methods: {
        toggleBalanceCard() {
            this.isBalanceCardHidden = !this.isBalanceCardHidden;
            localStorage.setItem('balance_card_hidden', this.isBalanceCardHidden);
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value || 0);
        },
        expandSubMenus(menu) {
            if (!this.sideBarData) return;
            this.sideBarData.forEach((item) => {
                if (item.menu) {
                    item.menu.forEach((subMenu) => {
                        if (subMenu !== menu) {
                            subMenu.showSubRoute = false;
                        }
                    });
                }
            });
            // Also reset manual menus
            if (this.socialMediaMenu !== menu) this.socialMediaMenu.showSubRoute = false;
            if (this.localSeoMenu !== menu) this.localSeoMenu.showSubRoute = false;


            menu.showSubRoute = !menu.showSubRoute;
        },

        now() {
            const date = new Date();
            return date.toLocaleString("sv-SE", {
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
                hour12: false
            }).replace(",", "");
        },
        isSubMenuActive(sub) {
            const currentPath = this.currentPath;
            // Exact match dengan route (yang menyertakan semua params termasuk context)
            if (currentPath === sub.route) return true;

            const currentBasePath = currentPath.split('?')[0];
            const subBasePath = (sub.route || '').split('?')[0];
            if (currentBasePath !== subBasePath) return false;

            // Base path sama: bandingkan tab DAN context
            const currentParams = new URLSearchParams(currentPath.split('?')[1] || '');
            const subRouteParams = new URLSearchParams((sub.route || '').split('?')[1] || '');
            const currentTab = currentParams.get('tab');
            const currentContext = currentParams.get('context');
            const subTab = subRouteParams.get('tab');
            const subContext = subRouteParams.get('context');

            return currentTab === subTab && currentContext === subContext;
        },
        isMenuParentActive(menu) {
            if (menu.active_link && this.route_array[1] === menu.active_link) {
                return true;
            }
            if (menu.hasSubRoute && menu.subMenus) {
                const currentPath = this.currentPath;
                const currentBasePath = currentPath.split('?')[0];
                const currentParams = new URLSearchParams(currentPath.split('?')[1] || '');
                const currentTab = currentParams.get('tab');
                const currentContext = currentParams.get('context');

                return menu.subMenus.some(sub => {
                    // Hanya gunakan sub.route untuk exact match (bukan active_link yang bisa ambigu)
                    if (currentPath === sub.route) return true;

                    const subBasePath = (sub.route || '').split('?')[0];
                    const subActiveBasePath = (sub.active_link || '').split('?')[0];

                    if (currentBasePath === subBasePath || currentBasePath === subActiveBasePath) {
                        const subRouteParams = new URLSearchParams((sub.route || '').split('?')[1] || '');
                        const subActiveParams = new URLSearchParams((sub.active_link || '').split('?')[1] || '');
                        const subRouteTab = subRouteParams.get('tab');
                        const subActiveTab = subActiveParams.get('tab');
                        const subRouteContext = subRouteParams.get('context');

                        const tabMatches = currentTab && (currentTab === subRouteTab || currentTab === subActiveTab);
                        if (!tabMatches) return false;

                        // Context harus sama: Absensi (context=absensi) vs HRD (context=null)
                        if (subRouteContext !== currentContext) return false;

                        return true;
                    }

                    return (sub.route !== '/' && currentPath.startsWith(sub.route));
                });
            }
            return false;
        },
        autoExpandActiveMenus() {
            const currentPath = this.currentPath;
            const currentBasePath = currentPath.split('?')[0]; // e.g. '/attendance'
            const currentParams = new URLSearchParams(currentPath.split('?')[1] || '');
            const currentTab = currentParams.get('tab'); // e.g. 'live'
            const routeFirstSegment = this.route_array[1];

            // 1. Auto-expand userMenus from database/helpers
            if (this.sideBarData && this.sideBarData.length > 0) {
                this.sideBarData.forEach(item => {
                    if (item.menu) {
                        item.menu.forEach(menu => {
                            if (menu.hasSubRoute && menu.subMenus) {
                                const hasActiveChild = menu.subMenus.some(sub => {
                                    // PENTING: Gunakan HANYA sub.route untuk exact match (bukan active_link)
                                    // active_link sering tidak menyertakan semua params (misal: context=absensi)
                                    // sehingga bisa menyebabkan false positive pada menu yang berbeda
                                    if (currentPath === sub.route) return true;

                                    const subBasePath = (sub.route || '').split('?')[0];
                                    const subActiveBasePath = (sub.active_link || '').split('?')[0];

                                    // Jika base path sama, bandingkan tab DAN context
                                    // Mencegah menu Absensi (context=absensi) dan HRD (tanpa context)
                                    // saling membuka saat tab-nya kebetulan sama (misal: tab=templates)
                                    if (currentBasePath === subBasePath || currentBasePath === subActiveBasePath) {
                                        const subRouteParams = new URLSearchParams((sub.route || '').split('?')[1] || '');
                                        const subActiveParams = new URLSearchParams((sub.active_link || '').split('?')[1] || '');
                                        const subRouteTab = subRouteParams.get('tab');
                                        const subActiveTab = subActiveParams.get('tab');
                                        // Gunakan context dari route (bukan active_link) sebagai sumber utama
                                        const subRouteContext = subRouteParams.get('context');
                                        const currentContext = currentParams.get('context');

                                        // Tab harus cocok
                                        const tabMatches = currentTab && (currentTab === subRouteTab || currentTab === subActiveTab);
                                        if (!tabMatches) return false;

                                        // Context harus sama persis (null === null, atau 'absensi' === 'absensi')
                                        // Ini memisahkan menu Absensi (context=absensi) dari HRD (context=null)
                                        if (subRouteContext !== currentContext) return false;

                                        return true;
                                    }

                                    return (sub.route !== '/' && currentPath.startsWith(sub.route));
                                });

                                if (hasActiveChild || routeFirstSegment === menu.active_link) {
                                    menu.showSubRoute = true;
                                }
                            }
                        });
                    }
                });
            }

            // 2. Auto-expand manual menus (Social Media and Local SEO)
            if (this.socialMediaMenu && this.socialMediaMenu.subMenus) {
                const hasActiveSM = this.socialMediaMenu.subMenus.some(sub => {
                    return currentPath === sub.route || currentPath === sub.active_link || currentPath.startsWith(sub.route);
                });
                if (hasActiveSM || currentPath.includes('/social-media-panel')) {
                    this.socialMediaMenu.showSubRoute = true;
                }
            }

            if (this.localSeoMenu && this.localSeoMenu.subMenus) {
                const hasActiveSeo = this.localSeoMenu.subMenus.some(sub => {
                    return currentPath === sub.route || currentPath === sub.active_link || currentPath.startsWith(sub.route);
                });
                if (hasActiveSeo || currentPath.includes('/local-seo')) {
                    this.localSeoMenu.showSubRoute = true;
                }
            }


        },
    },
    watch: {
        // Re-expand submenu saat URL berubah karena navigasi Inertia (tanpa reload halaman)
        '$page.url'(newUrl) {
            this.route_array = newUrl.split('?')[0].split('/') || [];
            this.$nextTick(() => {
                this.autoExpandActiveMenus();
            });
        },
        // Re-sync data menu jika props berubah (misalnya setelah login/switch akun)
        '$page.props.userMenus'(newMenus) {
            this.sideBarData = newMenus || [];
            this.$nextTick(() => {
                this.route_array = this.$page.url.split('?')[0].split('/') || [];
                this.autoExpandActiveMenus();
            });
        },
    },
    mounted() {
        if (!this.$page.props.auth) return;
        this.sideBarData = this.$page.props.userMenus || [];
        // Strip query string before splitting to ensure route_array[1] === 'attendance' not 'attendance?tab=settings'
        this.route_array = this.$page.url.split('?')[0].split('/') || [];
        this.autoExpandActiveMenus();
    },
};
</script>

<style scoped>
.sidebar-vertical {
    padding: 0;
    margin: 0;
    padding-bottom: 20px;
    overflow-x: hidden !important;
}

.modern-menu-title {
    color: #94a3b8 !important;
    text-transform: uppercase;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 1.5px;
    padding: 15px 20px 8px !important;
    opacity: 0.8;
}

.modern-menu-link {
    padding: 10px 15px !important;
    color: #cbd5e1 !important;
    display: flex !important;
    align-items: center;
    transition: all 0.2s ease;
    border-radius: 0 50px 50px 0;
    margin: 1px 0;
    text-decoration: none !important;
    overflow-x: hidden;
}

.modern-menu-link i {
    font-size: 18px;
    margin-right: 15px;
    width: 20px;
    text-align: center;
    color: #94a3b8;
}

.modern-menu-link:hover {
    background: rgba(255, 255, 255, 0.05) !important;
    color: #ffffff !important;
}

.modern-menu-link:hover i {
    color: #3b82f6;
}

li.active .modern-menu-link, 
.modern-menu-link.active {
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.05) 100%) !important;
    color: #3b82f6 !important;
    border-left: 3px solid #3b82f6 !important;
    font-weight: 600;
}

li.active .modern-menu-link i,
.modern-menu-link.active i {
    color: #3b82f6 !important;
}

/* Submenu Styling */
.modern-submenu {
    background: rgba(15, 23, 42, 0.4) !important;
    list-style: none;
    padding: 5px 0 5px 10px !important;
    margin: 5px 10px 5px 20px !important;
    border-radius: 12px;
    border-left: 1px solid rgba(255, 255, 255, 0.05);
    overflow-x: hidden;
}

.modern-submenu-link {
    color: #94a3b8 !important;
    padding: 10px 15px !important;
    display: flex !important;
    align-items: center;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none !important;
    transition: all 0.3s ease;
    background: transparent !important;
    border-radius: 8px;
}

.submenu-dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #475569;
    margin-right: 12px;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.modern-submenu-link:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.03) !important;
}

.modern-submenu-link.active {
    color: #60a5fa !important;
    background: rgba(59, 130, 246, 0.08) !important;
    font-weight: 600;
}

.modern-submenu-link.active .submenu-dot {
    background: #60a5fa;
    box-shadow: 0 0 10px rgba(96, 165, 250, 0.8), 0 0 20px rgba(96, 165, 250, 0.4);
    transform: scale(1.5);
}

.badge-new {
    font-size: 10px;
    padding: 3px 8px;
    margin-left: 8px;
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
}

.text-logout:hover {
    background: rgba(239, 68, 68, 0.08) !important;
    color: #ef4444 !important;
}

.text-logout:hover i {
    color: #ef4444;
}

/* Sidebar Footer: Spacer + Terms & Conditions */
.sidebar-footer-spacer {
    height: 24px;
    list-style: none;
}

.sidebar-footer {
    list-style: none;
    padding: 12px 12px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.sidebar-footer-inner {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 4px 6px;
    text-align: center;
}

.sidebar-footer-link {
    font-size: 9px;
    color: #3d4e63 !important;
    text-decoration: none;
    font-weight: 500;
    flex-shrink: 1;
    min-width: 0;
}

.sidebar-footer-divider {
    font-size: 9px;
    color: #2d3d50;
    flex-shrink: 0;
}

.sidebar-footer-copy {
    font-size: 9px;
    color: #2d3d50;
    flex-shrink: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
}

.menu-arrow {
    margin-left: auto;
    transition: transform 0.3s;
}

.subdrop .menu-arrow {
    transform: rotate(90deg);
}

/* Credit Card Style - Premium Obsidian Gold */
.credit-card {
    width: 100%;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(245, 158, 11, 0.25) !important;
    box-shadow: 0 10px 20px -5px rgba(245, 158, 11, 0.15) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.credit-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.05) 0%, transparent 70%);
    pointer-events: none;
}

.credit-card:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 20px 30px -5px rgba(245, 158, 11, 0.25) !important;
    border-color: rgba(245, 158, 11, 0.5) !important;
}

.credit-icon {
    background: rgba(245, 158, 11, 0.15) !important;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.credit-icon i {
    color: #f59e0b !important;
}

</style>

<style>
.hover-white:hover {
    color: #ffffff !important;
}

.x-small {
    font-size: 10px;
}

/* Global style to target body classes correctly */
.mini-sidebar:not(.expand-menu) .credit-card {
    padding: 12px 6px !important;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    margin: 0 auto;
    width: 44px;
}

.mini-sidebar:not(.expand-menu) .credit-card span,
.mini-sidebar:not(.expand-menu) .credit-card h4,
.mini-sidebar:not(.expand-menu) .credit-card .x-small {
    display: none !important;
}

.mini-sidebar:not(.expand-menu) .credit-card .credit-icon {
    margin: 0 !important;
}

.mini-sidebar:not(.expand-menu) .credit-card .credit-icon i {
    font-size: 18px;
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

.hover-white-icon:hover {
    color: #ffffff !important;
}
</style>

