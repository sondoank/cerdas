<template>
    <div>
        <!-- Breadcrumbs / Title -->
        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title text-gradient">{{ __('CRM & WhatsApp Automation') }}</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">{{ __('Pusat Kendali') }}, <strong>{{ $page.props.auth.name }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="crm-tabs-container mb-4">
            <div class="crm-tabs shadow-sm">
                <button @click="navigate('/crm', 'overview')" class="tab-btn" :class="{ active: current === 'overview', loading: loadingTab === 'overview' }">
                    <i class="fas" :class="loadingTab === 'overview' ? 'fa-spinner fa-spin' : 'fa-chart-line'"></i> {{ __('Overview') }}
                </button>
                <button @click="navigate('/device', 'perangkat')" class="tab-btn" :class="{ active: current === 'perangkat', loading: loadingTab === 'perangkat' }">
                    <i class="fas" :class="loadingTab === 'perangkat' ? 'fa-spinner fa-spin' : 'fa-smartphone'"></i> {{ __('Perangkat') }}
                </button>
                <button @click="navigate('/crm/contact', 'kontak')" class="tab-btn" :class="{ active: current === 'kontak', loading: loadingTab === 'kontak' }">
                    <i class="fas" :class="loadingTab === 'kontak' ? 'fa-spinner fa-spin' : 'fa-address-book'"></i> {{ __('Kontak') }}
                </button>
                <button @click="navigate('/crm/blast', 'pesan')" class="tab-btn" :class="{ active: current === 'pesan', loading: loadingTab === 'pesan' }">
                    <i class="fas" :class="loadingTab === 'pesan' ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i> {{ __('Pesan') }}
                </button>
                <button @click="navigate('/crm/schedule', 'terjadwal')" class="tab-btn" :class="{ active: current === 'terjadwal', loading: loadingTab === 'terjadwal' }">
                    <i class="fas" :class="loadingTab === 'terjadwal' ? 'fa-spinner fa-spin' : 'fa-clock'"></i> {{ __('Terjadwal') }}
                </button>
                <button @click="navigate('/crm/continous', 'berkala')" class="tab-btn" :class="{ active: current === 'berkala', loading: loadingTab === 'berkala' }">
                    <i class="fas" :class="loadingTab === 'berkala' ? 'fa-spinner fa-spin' : 'fa-sync-alt'"></i> {{ __('Berkala') }}
                </button>
                <button @click="navigate('/crm/templates', 'templates')" class="tab-btn" :class="{ active: current === 'templates', loading: loadingTab === 'templates' }">
                    <i class="fas" :class="loadingTab === 'templates' ? 'fa-spinner fa-spin' : 'fa-file-alt'"></i> {{ __('Templates') }}
                </button>
                <button @click="navigate('/crm/logs', 'logs')" class="tab-btn" :class="{ active: current === 'logs', loading: loadingTab === 'logs' }">
                    <i class="fas" :class="loadingTab === 'logs' ? 'fa-spinner fa-spin' : 'fa-history'"></i> {{ __('Log Aktivitas') }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { router } from "@inertiajs/vue3";

export default {
    name: "CrmTabs",
    props: {
        current: {
            type: String,
            default: 'overview'
        }
    },
    data() {
        return {
            loadingTab: null
        };
    },
    methods: {
        navigate(url, tabName) {
            if (this.current === tabName) return;
            this.loadingTab = tabName;
            router.visit(url, {
                preserveScroll: true,
                onFinish: () => {
                    this.loadingTab = null;
                },
                onError: () => {
                    this.loadingTab = null;
                }
            });
        }
    }
}
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.crm-tabs-container {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    /* Hide scrollbar */
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none;  /* IE and Edge */
    margin-bottom: 25px;
}
.crm-tabs-container::-webkit-scrollbar {
    display: none; /* Chrome, Safari and Opera */
}

.crm-tabs {
    display: inline-flex;
    align-items: center;
    background: #1e293b;
    border-radius: 50px;
    padding: 6px;
    gap: 4px;
    min-width: 100%; /* Stretch to fill container */
}

.tab-btn {
    border: none;
    background: transparent;
    color: #94a3b8;
    padding: 10px 22px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    flex: 1; /* Stretch buttons evenly */
    cursor: pointer;
}

.tab-btn:hover {
    color: #f8fafc;
    background: rgba(255, 255, 255, 0.05);
}

.tab-btn.active {
    background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%);
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.tab-btn.loading {
    background: rgba(255, 255, 255, 0.1);
    color: #3b82f6;
    pointer-events: none;
    cursor: wait;
}

/* Small screens adjustments */
@media (max-width: 768px) {
    .tab-btn {
        padding: 8px 18px;
        font-size: 13px;
        flex: none; /* Prevent shrinking too much */
    }
}
</style>
