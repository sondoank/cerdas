<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    project: Object,
    categories: Array
});

const form = useForm({
    name: props.project?.name || '',
    industry_category_id: props.project?.industry_category_id || '',
    ai_prompt: props.project?.ai_prompt || '',
    target_production: props.project?.target_production || 1,
    target_margin_percent: props.project?.target_margin_percent || 0,
    competitor_price: props.project?.competitor_price || null,
    costs: props.project?.costs || [],
    result_total_variable: props.project?.result_total_variable || 0,
    result_total_fixed: props.project?.result_total_fixed || 0,
    result_hpp: props.project?.result_hpp || 0,
});

const isAiLoading = ref(false);
const aiInsight = ref('');

// Computed totals
const totalVariableCost = computed(() => {
    return form.costs
        .filter(c => c.cost_type === 'variable')
        .reduce((sum, c) => sum + (Number(c.price) * (Number(c.usage_per_product) || 1)), 0);
});

const totalFixedCost = computed(() => {
    return form.costs
        .filter(c => c.cost_type === 'fixed')
        .reduce((sum, c) => sum + Number(c.price), 0);
});

const fixedCostPerProduct = computed(() => {
    const target = Number(form.target_production) || 1;
    return totalFixedCost.value / target;
});

const hppPerProduct = computed(() => {
    return totalVariableCost.value + fixedCostPerProduct.value;
});

const suggestedPrice = computed(() => {
    const margin = Number(form.target_margin_percent) || 0;
    return hppPerProduct.value + (hppPerProduct.value * (margin / 100));
});

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID').format(val || 0);
};

const addCost = (type) => {
    form.costs.push({
        cost_type: type,
        name: '',
        unit: type === 'variable' ? 'Kg/Pcs' : 'Bulan',
        price: 0,
        usage_per_product: type === 'variable' ? 1 : null
    });
};

const removeCost = (index) => {
    form.costs.splice(index, 1);
};

const askAi = async () => {
    if (!form.ai_prompt) {
        Swal.fire('Oops', 'Silakan ceritakan bisnis Anda terlebih dahulu di kolom AI Prompt.', 'warning');
        return;
    }
    
    isAiLoading.value = true;
    try {
        const catName = form.industry_category_id ? props.categories.find(c => c.id == form.industry_category_id)?.name : '';
        const response = await axios.post(route('smart-calculator.ai-template'), {
            prompt: form.ai_prompt,
            category_name: catName
        });
        
        const data = response.data;
        if (data.variable_costs || data.fixed_costs) {
            form.costs = [];
            
            if (data.variable_costs) {
                data.variable_costs.forEach(c => {
                    form.costs.push({
                        cost_type: 'variable',
                        name: c.name,
                        unit: c.unit,
                        price: c.price,
                        usage_per_product: c.usage_per_product || 1
                    });
                });
            }
            if (data.fixed_costs) {
                data.fixed_costs.forEach(c => {
                    form.costs.push({
                        cost_type: 'fixed',
                        name: c.name,
                        unit: c.unit || 'Bulan',
                        price: c.price,
                        usage_per_product: null
                    });
                });
            }
            if (data.insight) {
                aiInsight.value = data.insight;
            }
            
            Swal.fire('Berhasil', 'AI berhasil membuat template HPP untuk Anda.', 'success');
        }
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Gagal memanggil AI. Silakan coba lagi.', 'error');
    } finally {
        isAiLoading.value = false;
    }
};

const submitForm = () => {
    form.result_total_variable = totalVariableCost.value;
    form.result_total_fixed = totalFixedCost.value;
    form.result_hpp = hppPerProduct.value;
    
    if (props.project?.id) {
        form.put(route('smart-calculator.update', props.project.id));
    } else {
        form.post(route('smart-calculator.store'));
    }
};
</script>

<template>
    <Head :title="project ? __('Edit Kalkulasi') : __('Buat Kalkulasi')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient fw-bolder">{{ __('Kalkulator Pintar HPP & Laba') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item"><Link :href="route('smart-calculator.index')">{{ __('Kalkulator Pintar') }}</Link></li>
                            <li class="breadcrumb-item active">{{ project ? __('Edit') : __('Buat Baru') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form @submit.prevent="submitForm">
                <div class="row g-4">
                    <!-- Left Column: Form -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 d-flex align-items-center">
                                <div class="icon-box-sm bg-primary bg-opacity-10 text-primary me-2 me-md-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="feather feather-file-text"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">{{ __('Informasi Proyek') }}</h5>
                            </div>
                            <div class="card-body p-3 p-md-4">
                                <div class="row g-3 g-md-4">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted fw-semibold small mb-1">{{ __('Nama Kalkulasi (Contoh: Nasi Goreng)') }}</label>
                                        <input type="text" v-model="form.name" class="form-control form-control-sm form-control-md-lg bg-light border-0" required style="min-height: 40px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted fw-semibold small mb-1">{{ __('Kategori Bisnis') }}</label>
                                        <select v-model="form.industry_category_id" class="form-select form-select-sm form-select-md-lg bg-light border-0" style="min-height: 40px;">
                                            <option value="">{{ __('-- Pilih Kategori --') }}</option>
                                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <hr class="my-3 my-md-4 border-light">
                                
                                <div class="ai-assistant-box p-3 p-md-4 rounded-4 position-relative overflow-hidden mb-2" style="background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%); border: 1px solid rgba(99, 102, 241, 0.2);">
                                    <!-- Decoration -->
                                    <div class="position-absolute end-0 top-0 p-2 p-md-3" style="font-size: 90px; transform: rotate(15deg); margin-top: -20px; margin-right: -20px; color: #4f46e5; opacity: 0.08; pointer-events: none;">
                                        <i class="fas fa-robot"></i>
                                    </div>
                                    
                                    <div class="position-relative z-1">
                                        <h5 class="fw-bolder text-primary mb-2 mb-md-3 d-flex align-items-center fs-6 fs-md-5">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 32px; height: 32px;">
                                                <i class="fas fa-robot fs-6"></i>
                                            </div>
                                            {{ __('Asisten AI (Auto-Template)') }}
                                        </h5>
                                        <p class="text-primary-emphasis mb-2 mb-md-3 fw-medium pe-md-5 small">
                                            {{ __('Ceritakan bisnis Anda kepada AI, dan AI akan meracikkan template kolom bahan baku beserta taksir harganya secara otomatis.') }}
                                        </p>
                                        <div class="bg-white p-2 rounded-4 shadow-sm mb-2 mb-md-3">
                                            <textarea v-model="form.ai_prompt" class="form-control border-0" rows="3" :placeholder="__('Cth: Saya mau jualan ayam geprek pinggir jalan, target produksi 500 porsi per bulan...')" style="resize: none; box-shadow: none; font-size: 13px;"></textarea>
                                        </div>
                                        <button type="button" @click="askAi" class="btn btn-primary px-3 py-1.5 px-md-4 py-md-2 rounded-pill shadow-sm hover-elevate w-100 w-md-auto" :disabled="isAiLoading" style="background: linear-gradient(45deg, #4f46e5, #6366f1); border: none; font-size: 13px;">
                                            <i class="fas fa-magic me-2"></i> 
                                            <span v-if="isAiLoading">{{ __('AI Sedang Berpikir...') }}</span>
                                            <span v-else class="fw-bold">{{ __('Generate Template dengan AI') }}</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <div v-if="aiInsight" class="alert mt-3 border-0 rounded-4 shadow-sm p-3 p-md-4" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 28px; height: 28px;">
                                            <i class="fas fa-lightbulb" style="font-size: 12px;"></i>
                                        </div>
                                        <strong class="text-success fs-6">{{ __('Insight AI:') }}</strong>
                                    </div>
                                    <p class="mb-0 text-success-emphasis small" style="line-height: 1.6;">{{ aiInsight }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Variable Costs -->
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 overflow-hidden">
                            <div class="card-header border-0 pt-3 px-3 pb-2 pt-md-4 px-md-4 pb-md-3" style="background: linear-gradient(to right, #fff, #f8fafc);">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-2 me-md-3 d-none d-sm-block">
                                            <i class="feather feather-box fs-5 fs-md-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bolder mb-1 text-dark fs-6 fs-md-5">{{ __('Biaya Variabel (Bahan Baku per Produk)') }}</h5>
                                            <p class="text-muted mb-0" style="font-size: 11px;">{{ __('Biaya yang keluar *khusus* untuk membuat 1 produk (misal: Tepung, Kemasan).') }}</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="addCost('variable')" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm hover-elevate align-self-stretch align-self-sm-auto text-nowrap" style="font-size: 12px;">
                                        <i class="fa fa-plus me-1"></i> {{ __('Tambah Bahan') }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 table-sm-responsive">
                                        <thead style="background-color: #f8fafc;">
                                            <tr class="small">
                                                <th class="ps-3 ps-md-4 border-0 text-muted fw-semibold" style="min-width: 150px;">{{ __('Nama Bahan') }}</th>
                                                <th width="15%" class="border-0 text-muted fw-semibold" style="min-width: 80px;">{{ __('Satuan') }}</th>
                                                <th width="20%" class="border-0 text-muted fw-semibold" style="min-width: 120px;">{{ __('Harga Total') }}</th>
                                                <th width="18%" class="border-0 text-muted fw-semibold" style="min-width: 100px;">{{ __('Pakai/Prdk') }}</th>
                                                <th width="8%" class="border-0 pe-3 pe-md-4 text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="small">
                                            <tr v-for="(cost, index) in form.costs.filter(c => c.cost_type === 'variable')" :key="'v'+index">
                                                <td class="ps-3 ps-md-4"><input type="text" v-model="cost.name" class="form-control form-control-sm bg-light border-0" :placeholder="__('Cth: Daging Ayam')"></td>
                                                <td><input type="text" v-model="cost.unit" class="form-control form-control-sm bg-light border-0 text-center" placeholder="Kg"></td>
                                                <td><input type="number" v-model="cost.price" class="form-control form-control-sm bg-light border-0 text-end"></td>
                                                <td><input type="number" step="0.01" v-model="cost.usage_per_product" class="form-control form-control-sm bg-light border-0 text-center" :title="__('Misal beli 1 Kg harga 30.000, dipakai hanya 0.2 Kg (200gr) per porsi.')"></td>
                                                <td class="pe-3 pe-md-4 text-center">
                                                    <button type="button" class="btn btn-sm btn-light text-danger rounded-circle p-1 hover-danger" @click="removeCost(form.costs.indexOf(cost))">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="form.costs.filter(c => c.cost_type === 'variable').length === 0">
                                                <td colspan="5" class="text-center py-4 text-muted small">
                                                    {{ __('Belum ada bahan baku. Klik "Tambah Bahan" atau gunakan Asisten AI.') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Fixed Costs -->
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 overflow-hidden">
                            <div class="card-header border-0 pt-3 px-3 pb-2 pt-md-4 px-md-4 pb-md-3" style="background: linear-gradient(to right, #fff, #fef2f2);">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 me-2 me-md-3 d-none d-sm-block">
                                            <i class="feather feather-home fs-5 fs-md-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bolder mb-1 text-dark fs-6 fs-md-5">{{ __('Biaya Tetap (Operasional per Bulan)') }}</h5>
                                            <p class="text-muted mb-0" style="font-size: 11px;">{{ __('Biaya bulanan yang rutin keluar (misal: Gaji, Sewa, Listrik).') }}</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="addCost('fixed')" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm hover-elevate align-self-stretch align-self-sm-auto text-nowrap" style="font-size: 12px;">
                                        <i class="fa fa-plus me-1"></i> {{ __('Tambah Biaya') }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 table-sm-responsive">
                                        <thead style="background-color: #fef2f2;">
                                            <tr class="small">
                                                <th class="ps-3 ps-md-4 border-0 text-muted fw-semibold" style="min-width: 150px;">{{ __('Nama Biaya') }}</th>
                                                <th width="30%" class="border-0 text-muted fw-semibold" style="min-width: 120px;">{{ __('Harga / Bulan (Rp)') }}</th>
                                                <th width="8%" class="border-0 pe-3 pe-md-4 text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="small">
                                            <tr v-for="(cost, index) in form.costs.filter(c => c.cost_type === 'fixed')" :key="'f'+index">
                                                <td class="ps-3 ps-md-4"><input type="text" v-model="cost.name" class="form-control form-control-sm bg-light border-0" :placeholder="__('Cth: Gaji Karyawan')"></td>
                                                <td><input type="number" v-model="cost.price" class="form-control form-control-sm bg-light border-0 text-end"></td>
                                                <td class="pe-3 pe-md-4 text-center">
                                                    <button type="button" class="btn btn-sm btn-light text-danger rounded-circle p-1 hover-danger" @click="removeCost(form.costs.indexOf(cost))">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="form.costs.filter(c => c.cost_type === 'fixed').length === 0">
                                                <td colspan="3" class="text-center py-4 text-muted small">
                                                    {{ __('Belum ada biaya operasional. Klik "Tambah Biaya" atau gunakan Asisten AI.') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Panduan Penggunaan -->
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
                            <div class="card-body p-3 p-md-4 p-lg-5">
                                <h5 class="fw-bolder text-warning-emphasis mb-3 mb-md-4 d-flex align-items-center fs-6 fs-md-5">
                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-2 me-md-3 shadow-sm" style="width: 32px; height: 32px;">
                                        <i class="fas fa-book-open" style="font-size: 14px;"></i>
                                    </div>
                                    {{ __('Panduan Penggunaan Kalkulator') }}
                                </h5>
                                <div class="accordion" id="guideAccordion">
                                    <div class="accordion-item border-0 bg-transparent mb-2 mb-md-3">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button bg-white rounded-4 shadow-sm collapsed fw-bold text-dark p-2.5 p-md-3" style="font-size: 13px;" type="button" data-bs-toggle="collapse" data-bs-target="#guideOne">
                                                {{ __('1. Apa itu Biaya Variabel & Biaya Tetap?') }}
                                            </button>
                                        </h2>
                                        <div id="guideOne" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                                            <div class="accordion-body bg-white border-0 mt-2 rounded-4 shadow-sm p-3 p-md-4 text-muted small" style="line-height: 1.6;">
                                                <ul class="mb-0 ps-3">
                                                    <li class="mb-2"><strong class="text-info">{{ __('Biaya Variabel (Bahan Baku)') }}</strong>: {{ __('Biaya yang langsung menempel pada produk Anda. Semakin banyak produksi, biaya ini semakin besar. (Contoh: Kopi, Susu, Gelas Plastik, Beras, Daging).') }}</li>
                                                    <li><strong class="text-danger">{{ __('Biaya Tetap (Operasional)') }}</strong>: {{ __('Biaya bulanan yang akan tetap Anda bayar terlepas dari apakah hari itu ada yang laku atau tidak. (Contoh: Gaji Karyawan, Sewa Tempat, Listrik, Langganan Internet).') }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-0 bg-transparent mb-2 mb-md-3">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button bg-white rounded-4 shadow-sm collapsed fw-bold text-dark p-2.5 p-md-3" style="font-size: 13px;" type="button" data-bs-toggle="collapse" data-bs-target="#guideTwo">
                                                {{ __('2. Bagaimana Cara Mengisi \'Pemakaian per Produk\'?') }}
                                            </button>
                                        </h2>
                                        <div id="guideTwo" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                                            <div class="accordion-body bg-white border-0 mt-2 rounded-4 shadow-sm p-3 p-md-4 text-muted small" style="line-height: 1.6;">
                                                {{ __('Isi dengan porsi pemakaian dari satuan belinya.') }} <br><br>
                                                <strong class="text-dark">{{ __('Contoh Kasus:') }}</strong> {{ __('Anda beli Daging Sapi 1 Kg seharga Rp 120.000. Untuk 1 porsi hidangan, Anda hanya memakai 200 gram (0.2 Kg).') }}<br>
                                                {{ __('Maka isi form dengan:') }}<br>
                                                <div class="bg-light p-2 p-md-3 rounded-3 mt-2 font-monospace" style="font-size: 11px;">
                                                    - {{ __('Satuan Beli:') }} <strong>Kg</strong><br>
                                                    - {{ __('Harga Beli Total:') }} <strong>120000</strong><br>
                                                    - {{ __('Pemakaian / Produk:') }} <strong>0.2</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-0 bg-transparent">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button bg-white rounded-4 shadow-sm collapsed fw-bold text-dark p-2.5 p-md-3" style="font-size: 13px;" type="button" data-bs-toggle="collapse" data-bs-target="#guideThree">
                                                {{ __('3. Bagaimana Fitur AI (Auto-Template) Bekerja?') }}
                                            </button>
                                        </h2>
                                        <div id="guideThree" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                                            <div class="accordion-body bg-white border-0 mt-2 rounded-4 shadow-sm p-3 p-md-4 text-muted small" style="line-height: 1.6;">
                                                {{ __('Tidak perlu pusing memikirkan komponen biaya dari awal! Cukup ceritakan jenis bisnis Anda di kotak AI Asisten (misal: "Jualan es teh di pinggir jalan"). AI akan otomatis membuat daftar bahan baku beserta taksiran harga pasarannya. Anda tinggal menyesuaikan harganya saja.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: Summary Sticky Panel -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 sticky-top overflow-hidden" style="top: 80px; z-index: 10;">
                            <div class="bg-primary pt-2"></div>
                            <div class="card-body p-3 p-md-4 p-lg-5 bg-white">
                                <h5 class="fw-bolder mb-3 mb-md-4 text-center text-dark fs-6 fs-md-5">{{ __('Ringkasan Kalkulasi') }}</h5>
                                
                                <div class="p-3 p-md-4 rounded-4 mb-3 mb-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
                                    <label class="form-label fw-bold text-dark mb-2 small">{{ __('Target Produksi / Bulan') }}</label>
                                    <div class="input-group input-group-sm input-group-md-lg shadow-sm rounded-3 overflow-hidden">
                                        <input type="number" v-model="form.target_production" class="form-control border-0" min="1" style="min-height: 38px;">
                                        <span class="input-group-text border-0 bg-white text-muted small">{{ __('Pcs/Porsi') }}</span>
                                    </div>
                                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;"><i class="feather feather-info me-1"></i> {{ __('Biaya tetap bulanan dibagi rata ke jumlah ini.') }}</small>
                                </div>

                                <div class="px-2">
                                    <div class="d-flex justify-content-between align-items-center mb-2 mb-md-3">
                                        <span class="text-muted d-flex align-items-center small"><div class="rounded-circle bg-info me-2" style="width: 8px; height: 8px;"></div> {{ __('Biaya Variabel / Pcs:') }}</span>
                                        <span class="fw-bold" style="font-size: 13px;">Rp {{ formatRupiah(totalVariableCost) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3 mb-md-4">
                                        <span class="text-muted d-flex align-items-center small"><div class="rounded-circle bg-danger me-2" style="width: 8px; height: 8px;"></div> {{ __('Biaya Tetap / Pcs:') }}</span>
                                        <span class="fw-bold" style="font-size: 13px;">Rp {{ formatRupiah(fixedCostPerProduct) }}</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3 mb-md-4 pt-3 border-top border-2 border-light">
                                        <span class="fw-bolder text-primary fs-6 fs-md-5">{{ __('HPP Final:') }}</span>
                                        <span class="fw-bolder text-primary fs-5 fs-md-4">Rp {{ formatRupiah(hppPerProduct) }}</span>
                                    </div>
                                </div>
                                
                                <div class="p-3 p-md-4 bg-success bg-opacity-10 rounded-4 border-0 mb-3 mb-md-4 position-relative overflow-hidden">
                                    <div class="position-absolute end-0 top-0 p-2" style="font-size: 70px; transform: rotate(-10deg); margin-top: -15px; margin-right: -15px; color: #10b981; opacity: 0.1; pointer-events: none;">
                                        <i class="feather feather-trending-up"></i>
                                    </div>
                                    
                                    <label class="form-label fw-bolder text-success mb-2 position-relative z-1 small">{{ __('Target Margin Profit (%)') }}</label>
                                    <div class="input-group input-group-sm input-group-md-lg shadow-sm rounded-3 overflow-hidden position-relative z-1">
                                        <input type="number" v-model="form.target_margin_percent" class="form-control border-0" min="0" style="min-height: 38px;">
                                        <span class="input-group-text border-0 bg-white text-success fw-bold">%</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3 mt-md-4 pt-3 border-top border-success border-opacity-25 position-relative z-1">
                                        <span class="text-success fw-semibold small">{{ __('Rekomendasi Harga:') }}</span>
                                        <span class="fw-bolder text-success fs-5 fs-md-3">Rp {{ formatRupiah(suggestedPrice) }}</span>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-3 mt-md-4">
                                    <button type="submit" class="btn btn-primary py-2 py-md-3 fw-bold rounded-pill shadow-sm hover-elevate" :disabled="form.processing" style="background: linear-gradient(45deg, #4f46e5, #6366f1); border: none; font-size: 14px;">
                                        <i class="fa fa-save me-2"></i> {{ __('Simpan Kalkulasi') }}
                                    </button>
                                    <Link :href="route('smart-calculator.index')" class="btn btn-light py-2 py-md-3 rounded-pill fw-semibold mt-1 hover-elevate" style="font-size: 14px;">{{ __('Batal') }}</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
.bg-primary-light { background-color: rgba(66, 133, 244, 0.08); }
.text-gradient {
    background: linear-gradient(45deg, #4285F4, #34A853);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.sticky-top {
    transition: all 0.3s ease;
}
.hover-elevate {
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}
.hover-elevate:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.hover-danger {
    transition: all 0.2s ease;
}
.hover-danger:hover {
    background-color: #fee2e2 !important;
    color: #ef4444 !important;
    transform: scale(1.1);
}
</style>
