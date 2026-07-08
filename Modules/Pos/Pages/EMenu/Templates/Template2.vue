<template>
    <div class="template-grid pb-5">
        <!-- Top Nav -->
        <div class="top-nav">
            <h5 class="mb-0 fw-bold">{{ storeSettings.store_name }}</h5>
        </div>

        <div class="banner-wrapper p-3">
            <div class="banner-img"
                :style="{ backgroundImage: `url(${storeSettings.emenu_banner ? '/storage/' + storeSettings.emenu_banner : '/assets/img/default-food-banner.jpg'})` }">
            </div>
        </div>

        <!-- Categories (Pills) -->
        <div class="px-3 mb-3">
            <div class="d-flex overflow-auto hide-scrollbar gap-2">
                <span class="badge rounded-pill cat-pill" :class="{ 'active': activeCategory === 'Semua' }"
                    @click="activeCategory = 'Semua'">
                    Semua
                </span>
                <span v-for="cat in categories" :key="cat" class="badge rounded-pill cat-pill"
                    :class="{ 'active': activeCategory === cat }" @click="activeCategory = cat">
                    {{ cat }}
                </span>
            </div>
        </div>

        <!-- Products -->
        <div class="px-3">
            <div class="row g-2">
                <div class="col-6" v-for="product in filteredProducts" :key="product.id">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <img :src="product.image ? `/storage/${product.image}` : '/assets/img/no-image.png'"
                            class="card-img-top" alt="product">
                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="card-title text-truncate small mb-1">{{ product.name }}</h6>
                            <p class="card-text fw-bold text-primary-custom small mb-2">Rp {{
                                product.price.toLocaleString('id-ID') }}</p>
                            <button class="btn btn-sm btn-outline-custom mt-auto w-100"
                                @click="addToCart(product)">Tambah</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fixed Bottom Bar -->
        <div class="fixed-bottom-bar" v-if="cartTotalQuantity > 0">
            <button class="btn w-100 btn-checkout shadow" @click="showCart = true">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="ti ti-basket me-2"></i> {{ cartTotalQuantity }} Item</span>
                    <span class="fw-bold">Rp {{ cartTotalAmount.toLocaleString('id-ID') }}</span>
                </div>
            </button>
        </div>

        <!-- Offcanvas Cart -->
        <div class="offcanvas-cart" :class="{ 'show': showCart }">
            <div class="offcanvas-header d-flex justify-content-between p-3 border-bottom">
                <h5 class="mb-0 fw-bold">Pesanan Anda</h5>
                <button class="btn-close" @click="showCart = false"></button>
            </div>
            <div class="offcanvas-body p-3 overflow-auto" style="height: calc(100vh - 250px);">
                <div v-for="(item, index) in cart" :key="index"
                    class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <div>
                        <h6 class="mb-0 small fw-bold">{{ item.name }}</h6>
                        <span class="text-muted small">Rp {{ item.price.toLocaleString('id-ID') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-light border rounded-circle py-0 px-2"
                            @click="updateQty(index, -1)">-</button>
                        <span class="fw-bold small">{{ item.qty }}</span>
                        <button class="btn btn-sm btn-light border rounded-circle py-0 px-2 text-primary-custom"
                            @click="updateQty(index, 1)">+</button>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer p-3 border-top bg-white position-absolute bottom-0 w-100">
                <!-- Baris 1: WA & No Meja -->
                <div class="input-group mb-2 shadow-sm">
                    <input type="number" v-model="customerPhone" @input="debounceCheckCRM" class="form-control"
                        placeholder="WhatsApp*">
                    <select v-model="tableNumber" class="form-select" style="max-width: 140px;">
                        <option value="">No Meja</option>
                        <option v-for="t in tables" :key="t.id" :value="t.name">{{ t.name }}</option>
                        <option value="Takeaway">Takeaway</option>
                    </select>
                </div>

                <!-- Baris 2: Sapaan & Nama -->
                <div class="input-group mb-2 shadow-sm">
                    <select v-model="customerGreeting" class="form-select bg-light" style="max-width: 100px;">
                        <option value="" disabled>Sapaan</option>
                        <option value="Bapak">Bapak</option>
                        <option value="Ibu">Ibu</option>
                        <option value="Mas">Mas</option>
                        <option value="Mbak">Mbak</option>
                        <option value="Kak">Kak</option>
                    </select>
                    <input type="text" v-model="customerName" class="form-control" placeholder="Nama Anda*">
                </div>

                <!-- Baris 3: Tanggal Lahir (CRM / Discount) -->
                <div v-if="!hasDbBirthdate" class="mb-3">
                    <button v-if="!showDiscountForm" type="button" class="btn btn-sm btn-outline-success w-100"
                        @click="showDiscountForm = true">
                        <i class="ti ti-gift"></i> Mau Discount?
                    </button>
                    <div v-if="showDiscountForm" class="p-2 border rounded bg-light">
                        <label class="small text-muted mb-1 d-block text-start">Mau Discount?, Isikan tanggal
                            lahirmu</label>
                        <div class="d-flex gap-2">
                            <select v-model="birthDay" class="form-select form-select-sm text-center shadow-sm">
                                <option value="">Tgl</option>
                                <option v-for="d in 31" :key="'d' + d" :value="d">{{ d }}</option>
                            </select>
                            <select v-model="birthMonth" class="form-select form-select-sm text-center shadow-sm" style="font-size: 11px; padding-left: 4px; padding-right: 4px;">
                                <option value="">Bln</option>
                                <option v-for="(mName, mIdx) in ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']" :key="'m' + (mIdx+1)" :value="mIdx+1">{{ mName }}</option>
                            </select>
                            <select v-model="birthYear" class="form-select form-select-sm text-center shadow-sm">
                                <option value="">Thn</option>
                                <option v-for="y in 100" :key="'y' + y" :value="new Date().getFullYear() - y + 1">{{ new
                                    Date().getFullYear() - y + 1 }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button class="btn btn-checkout w-100 py-2 shadow" :disabled="!customerName || !customerPhone"
                    @click="submitOrder">
                    Pesan Sekarang (Rp {{ cartTotalAmount.toLocaleString('id-ID') }})
                </button>
            </div>
        </div>
        <div class="offcanvas-backdrop fade show" v-if="showCart" @click="showCart = false"></div>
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
const showCart = ref(false);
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
    if (activeCategory.value === 'Semua') return props.products;
    return props.products.filter(p => p.category === activeCategory.value);
});

const addToCart = (product) => {
    const existing = cart.value.find(item => item.id === product.id);
    if (existing) {
        existing.qty++;
        existing.subtotal = existing.qty * existing.price;
    } else {
        cart.value.push({ id: product.id, name: product.name, price: product.price, qty: 1, subtotal: product.price });
    }
};

const updateQty = (index, delta) => {
    const item = cart.value[index];
    item.qty += delta;
    if (item.qty <= 0) cart.value.splice(index, 1);
    else item.subtotal = item.qty * item.price;
    if (cart.value.length === 0) showCart.value = false;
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
.template-grid {
    background: #fdfdfd;
    min-height: 100vh;
}

.text-primary-custom {
    color: var(--emenu-primary) !important;
}

.btn-outline-custom {
    color: var(--emenu-primary);
    border-color: var(--emenu-primary);
}

.btn-outline-custom:hover,
.btn-outline-custom:active {
    background: var(--emenu-primary);
    color: white;
}

.btn-checkout {
    background: var(--emenu-primary);
    color: white;
    border-radius: 12px;
}

.top-nav {
    padding: 15px;
    background: white;
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.banner-img {
    width: 100%;
    height: 150px;
    border-radius: 12px;
    background-size: cover;
    background-position: center;
}

.hide-scrollbar::-webkit-scrollbar {
    display: none;
}

.cat-pill {
    padding: 8px 15px;
    background: white;
    color: #666;
    border: 1px solid #ddd;
    font-weight: 500;
    cursor: pointer;
}

.cat-pill.active {
    background: var(--emenu-primary);
    color: white;
    border-color: var(--emenu-primary);
}

.product-card .card-img-top {
    height: 120px;
    object-fit: cover;
}

.fixed-bottom-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: white;
    box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.05);
    z-index: 100;
}

.offcanvas-cart {
    position: fixed;
    bottom: -100%;
    left: 0;
    right: 0;
    height: 85vh;
    background: white;
    z-index: 1050;
    transition: 0.3s;
    border-radius: 20px 20px 0 0;
}

.offcanvas-cart.show {
    bottom: 0;
}

.offcanvas-backdrop {
    z-index: 1040;
}
</style>
