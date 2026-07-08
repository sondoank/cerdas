<template>
    <div class="template-list">
        <header class="list-header position-relative" :style="{ backgroundColor: 'var(--emenu-primary)' }">
            <div class="banner-bg position-absolute w-100 h-100 top-0 start-0"
                :style="{ backgroundImage: `url(${storeSettings.emenu_banner ? '/storage/' + storeSettings.emenu_banner : '/assets/img/default-food-banner.jpg'})`, backgroundSize: 'cover', backgroundPosition: 'center', opacity: '0.4' }">
            </div>
            <h4 class="text-white fw-bold mb-0 text-center py-4 position-relative z-index-1"
                style="text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">{{ storeSettings.store_name }}</h4>
        </header>

        <!-- Search & Filter -->
        <div class="bg-white p-3 shadow-sm sticky-top">
            <div class="input-group mb-3">
                <span class="input-group-text bg-light border-0"><i class="ti ti-search text-muted"></i></span>
                <input type="text" class="form-control bg-light border-0" placeholder="Cari menu..."
                    v-model="searchQuery">
            </div>

            <div class="d-flex overflow-auto hide-scrollbar gap-2">
                <button class="btn btn-sm cat-btn"
                    :class="{ 'btn-custom': activeCategory === 'Semua', 'btn-light': activeCategory !== 'Semua' }"
                    @click="activeCategory = 'Semua'">
                    Semua
                </button>
                <button v-for="cat in categories" :key="cat" class="btn btn-sm cat-btn"
                    :class="{ 'btn-custom': activeCategory === cat, 'btn-light': activeCategory !== cat }"
                    @click="activeCategory = cat">
                    {{ cat }}
                </button>
            </div>
        </div>

        <!-- Product List -->
        <div class="p-3 pb-5 mb-5">
            <div class="card border-0 shadow-sm mb-3 product-list-item" v-for="product in filteredProducts"
                :key="product.id">
                <div class="card-body p-2 d-flex">
                    <img :src="product.image ? `/storage/${product.image}` : '/assets/img/no-image.png'"
                        class="list-img rounded me-3" alt="product">
                    <div class="flex-grow-1 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="mb-1 fw-bold">{{ product.name }}</h6>
                            <p class="text-muted small mb-0 text-truncate" style="max-width: 150px;">Kategori: {{
                                product.category }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-custom">Rp {{ product.price.toLocaleString('id-ID') }}</span>

                            <!-- Qty Controls in List -->
                            <div v-if="getCartQty(product.id) > 0" class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-custom rounded-circle py-0 px-2"
                                    @click="updateItemQty(product, -1)">-</button>
                                <span class="fw-bold">{{ getCartQty(product.id) }}</span>
                                <button class="btn btn-sm btn-custom rounded-circle py-0 px-2 text-white"
                                    @click="updateItemQty(product, 1)">+</button>
                            </div>
                            <button v-else class="btn btn-sm btn-custom text-white rounded-pill px-3"
                                @click="updateItemQty(product, 1)">Tambah</button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="filteredProducts.length === 0" class="text-center py-5 text-muted">
                <i class="ti ti-file-search fs-1"></i>
                <p class="mt-2">Menu tidak ditemukan</p>
            </div>
        </div>

        <div class="fixed-bottom p-3 bg-white shadow-lg border-top" v-if="cartTotalQuantity > 0" style="z-index: 1040;">
            <div class="row g-2 mb-2">
                <!-- Baris 1: WA & No Meja -->
                <div class="col-8">
                    <input type="number" v-model="customerPhone" @input="debounceCheckCRM"
                        class="form-control form-control-sm border-custom" placeholder="WhatsApp*)">
                </div>
                <div class="col-4">
                    <select v-model="tableNumber" class="form-select form-select-sm border-custom">
                        <option value="">No Meja</option>
                        <option v-for="t in tables" :key="t.id" :value="t.name">{{ t.name }}</option>
                        <option value="Takeaway">Takeaway</option>
                    </select>
                </div>

                <!-- Baris 2: Sapaan & Nama -->
                <div class="col-4">
                    <select v-model="customerGreeting" class="form-select form-select-sm border-custom">
                        <option value="" disabled>Sapaan</option>
                        <option value="Bapak">Bapak</option>
                        <option value="Ibu">Ibu</option>
                        <option value="Mas">Mas</option>
                        <option value="Mbak">Mbak</option>
                        <option value="Kak">Kak</option>
                    </select>
                </div>
                <div class="col-8">
                    <input type="text" v-model="customerName" class="form-control form-control-sm border-custom"
                        placeholder="Nama Anda*)">
                </div>

                <!-- Baris 3: Tanggal Lahir -->
                <div class="col-12" v-if="!hasDbBirthdate">
                    <button v-if="!showDiscountForm" type="button" class="btn btn-sm btn-outline-success w-100"
                        @click="showDiscountForm = true">
                        <i class="ti ti-gift"></i> Mau Discount?
                    </button>
                    <div v-if="showDiscountForm" class="p-2 border rounded bg-light">
                        <label class="small text-muted mb-1 d-block text-start">Mau discount?, Isikan tanggal
                            lahirmu</label>
                        <div class="d-flex gap-2">
                            <select v-model="birthDay" class="form-select form-select-sm text-center border-custom">
                                <option value="">Tgl</option>
                                <option v-for="d in 31" :key="'d' + d" :value="d">{{ d }}</option>
                            </select>
                            <select v-model="birthMonth" class="form-select form-select-sm text-center border-custom" style="font-size: 11px; padding-left: 4px; padding-right: 4px;">
                                <option value="">Bln</option>
                                <option v-for="(mName, mIdx) in ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']" :key="'m' + (mIdx+1)" :value="mIdx+1">{{ mName }}</option>
                            </select>
                            <select v-model="birthYear" class="form-select form-select-sm text-center border-custom">
                                <option value="">Thn</option>
                                <option v-for="y in 100" :key="'y' + y" :value="new Date().getFullYear() - y + 1">{{ new
                                    Date().getFullYear() - y + 1 }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-custom w-100 fw-bold d-flex justify-content-between align-items-center text-white"
                :disabled="!customerName || !customerPhone" @click="submitOrder">
                <span><i class="ti ti-check me-1"></i> Pesan ({{ cartTotalQuantity }})</span>
                <span>Rp {{ cartTotalAmount.toLocaleString('id-ID') }}</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    storeSettings: Object,
    products: Array,
    tables: { type: Array, default: () => [] }
});

const emit = defineEmits(['submit-order']);

const activeCategory = ref('Semua');
const searchQuery = ref('');
const cart = ref([]);
const customerGreeting = ref('');
const customerName = ref('');
const customerPhone = ref('');
const birthDay = ref('');
const birthMonth = ref('');
const birthYear = ref('');
const hasDbBirthdate = ref(false);
const showDiscountForm = ref(false);

let crmTimer = null;
const debounceCheckCRM = () => {
    clearTimeout(crmTimer);
    crmTimer = setTimeout(async () => {
        if (customerPhone.value.length < 9) return;
        try {
            const response = await fetch(`/pos/api/menu/${props.storeSettings.kitchen_token}/customer/${customerPhone.value}`);
            const data = await response.json();
            if (data.found) {
                if (data.customer_name) customerName.value = data.customer_name;
                if (data.customer_greeting) customerGreeting.value = data.customer_greeting;
                if (data.customer_birthdate) {
                    hasDbBirthdate.value = true;
                    showDiscountForm.value = false;
                    const [y, m, d] = data.customer_birthdate.split('-');
                    birthYear.value = y;
                    birthMonth.value = m;
                    birthDay.value = d;
                } else {
                    hasDbBirthdate.value = false;
                }
            } else {
                hasDbBirthdate.value = false;
            }
        } catch (e) {
            console.error('Failed to fetch CRM data', e);
        }
    }, 800);
};
const tableNumber = ref('');

const categories = computed(() => {
    const cats = new Set(props.products.map(p => p.category));
    return Array.from(cats);
});

const filteredProducts = computed(() => {
    let result = props.products;
    if (activeCategory.value !== 'Semua') {
        result = result.filter(p => p.category === activeCategory.value);
    }
    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        result = result.filter(p => p.name.toLowerCase().includes(q));
    }
    return result;
});

const getCartQty = (id) => {
    const item = cart.value.find(i => i.id === id);
    return item ? item.qty : 0;
};

const updateItemQty = (product, delta) => {
    let index = cart.value.findIndex(i => i.id === product.id);
    if (index > -1) {
        cart.value[index].qty += delta;
        if (cart.value[index].qty <= 0) {
            cart.value.splice(index, 1);
        } else {
            cart.value[index].subtotal = cart.value[index].qty * cart.value[index].price;
        }
    } else if (delta > 0) {
        cart.value.push({ id: product.id, name: product.name, price: product.price, qty: 1, subtotal: product.price });
    }
};

const cartTotalQuantity = computed(() => cart.value.reduce((sum, item) => sum + item.qty, 0));
const cartTotalAmount = computed(() => cart.value.reduce((sum, item) => sum + item.subtotal, 0));

const submitOrder = () => {
    if (!customerName.value || !customerPhone.value) return;

    let formattedBirthdate = '';
    if (birthYear.value && birthMonth.value && birthDay.value) {
        const d = String(birthDay.value).padStart(2, '0');
        const m = String(birthMonth.value).padStart(2, '0');
        formattedBirthdate = `${birthYear.value}-${m}-${d}`;
    }

    emit('submit-order', {
        customer_greeting: customerGreeting.value,
        customer_name: customerName.value,
        customer_phone: customerPhone.value,
        customer_birthdate: formattedBirthdate,
        table_number: tableNumber.value,
        items: cart.value,
        subtotal: cartTotalAmount.value,
        tax_amount: 0,
        total: cartTotalAmount.value
    });
};
</script>

<style scoped>
.template-list {
    background: #f4f6f9;
    min-height: 100vh;
}

.text-custom {
    color: var(--emenu-primary) !important;
}

.btn-custom {
    background-color: var(--emenu-primary);
    border-color: var(--emenu-primary);
    color: white;
}

.btn-custom:hover {
    opacity: 0.9;
    color: white;
}

.btn-outline-custom {
    color: var(--emenu-primary);
    border-color: var(--emenu-primary);
}

.border-custom:focus {
    border-color: var(--emenu-primary);
    box-shadow: 0 0 0 0.25rem rgba(var(--emenu-primary-rgb, 245, 158, 11), 0.25);
}

.hide-scrollbar::-webkit-scrollbar {
    display: none;
}

.cat-btn {
    white-space: nowrap;
    border-radius: 20px;
}

.list-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
}
</style>
