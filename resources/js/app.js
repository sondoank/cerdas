window.onerror = function(m,s,l,c,e) { alert("ERROR: " + m + "\n" + s + ":" + l); };
import { createApp, h } from "vue";
import { createInertiaApp, router } from "@inertiajs/vue3";
import { ZiggyVue } from "../../vendor/tightenco/ziggy";
import i18n from "./i18n";

import Antd from "ant-design-vue";
// import { ConfigProvider } from 'ant-design-vue';
import "ant-design-vue/dist/reset.css";
import FlagIcon from "vue-flag-icon";
import vSelect from "vue-select";
import DatePicker from "vue3-datepicker";
import Vue3Autocounter from "vue3-autocounter";
import Toaster from "@meforma/vue-toaster";
import VueSweetalert2 from "vue-sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";
import StarRating from "vue-star-rating";
import VueFeather from "vue-feather";
import VueEasyLightbox from "vue-easy-lightbox";
import "vue-cool-lightbox/dist/vue-cool-lightbox.min.css";
import VueFormWizard from "vue3-form-wizard";
import VueTelInput from "vue3-tel-input";
import "vue3-tel-input/dist/vue3-tel-input.css";
import VueApexCharts from 'vue3-apexcharts';

import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";
import "@fortawesome/fontawesome-free/css/fontawesome.min.css";
import "@fortawesome/fontawesome-free/css/all.min.css";
import "@assets/css/vue-form-wizard.css";
import "@assets/css/feather.css";
import "@assets/css/style.css";


import "vue-select/dist/vue-select.css";

import RouterLink from "@/Components/RouterLink.vue";
import MainHeader from "@/Layouts/header.vue";
import MainSidebar from "@/Layouts/sidebar.vue";
// 

// const modulePages = import.meta.glob("../../Modules/**/js/Pages/**/*.vue");

import "./pusher";
import axios from 'axios';

axios.defaults.withCredentials = true; // Pastikan session dikirim dalam request
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
import { createPinia } from 'pinia';

createInertiaApp({
    resolve: async (name) => {
        let isModule = name.split("::");
        if (isModule.length > 1) {
            const module = isModule[0];
            const pathTo = isModule[1];
            // Eagerly glob all module pages to ensure Vite picks them up
            const modulePages = import.meta.glob('../../Modules/*/Pages/**/*.vue');
            const key = `../../Modules/${module}/Pages/${pathTo}.vue`;

            if (modulePages[key]) {
                return (await modulePages[key]()).default;
            } else {
                // Try to find a case-insensitive match or match by ending path
                const matchingKey = Object.keys(modulePages).find(k => k.toLowerCase().endsWith(`/${module}/pages/${pathTo}.vue`.toLowerCase()));
                if (matchingKey) {
                    return (await modulePages[matchingKey]()).default;
                }
                console.error(`Module page not found: ${key}. Available keys:`, Object.keys(modulePages));
                throw new Error(`Page not found: ${name}`);
            }
        } else {
            // Glob all standard pages
            const pages = import.meta.glob('./Pages/**/*.vue');
            const key = `./Pages/${name}.vue`;

            if (pages[key]) {
                return (await pages[key]()).default;
            } else {
                console.error(`Page not found for: ${key}`);
                throw new Error(`Page not found: ${name}`);
            }
        }
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })
            // .use(ConfigProvider)
            .use(plugin)
            .use(i18n)
            .use(ZiggyVue)
            .use(Antd)
            .use(FlagIcon)
            .use(Toaster)
            .use(VueSweetalert2)
            .use(VueEasyLightbox)
            .use(VueFormWizard)
            .use(VueTelInput)
            .use(createPinia())
            .use(VueApexCharts)
            .component("router-link", RouterLink)
            .component("layout-header", MainHeader)
            .component("layout-sidebar", MainSidebar);
        app.config.errorHandler = function(err, vm, info) { alert("VUE ERROR: " + err.stack + "\nINFO: " + info); };

        // Sync i18n with Inertia locale
        if (props.initialPage.props.locale) {
            i18n.global.locale = props.initialPage.props.locale;
        }

        // Watch for changes in Inertia locale to sync vue-i18n
        app.mixin({
            watch: {
                '$page.props.locale': {
                    immediate: true,
                    handler(newLocale) {
                        if (newLocale && i18n.global.locale !== newLocale) {
                            i18n.global.locale = newLocale;
                            localStorage.setItem("lang", newLocale);
                        }
                    }
                }
            }
        });

        // Add global translation helper
        app.config.globalProperties.__ = function(key) {
            const translations = this.$page.props.translations || {};
            return translations[key] || key;
        };

        // Catch global Vue errors
        app.config.errorHandler = function(err, vm, info) {
            console.error('Vue Error:', err.message, err.stack);
            var el = document.getElementById("error-log");
            if (el) {
                el.style.display = "block";
                el.innerHTML += "<br><b>Vue Error:</b> " + err.message + " (" + info + ")";
            }
        };

        // Clean up Bootstrap modals on navigation
        router.on('navigate', () => {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        });

        app.mount(el);
    },
});
console.log('Cache buster 2026-07-01');
