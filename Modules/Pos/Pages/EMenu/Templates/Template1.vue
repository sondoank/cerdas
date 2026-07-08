<template>
    <div class="template-modern">
        <!-- Header Banner -->
        <div class="header-banner"
            :style="{ backgroundImage: `url(${storeSettings.emenu_banner ? '/storage/' + storeSettings.emenu_banner : '/assets/img/default-food-banner.jpg'})` }">
            <div class="overlay"></div>
            <div class="header-content">
                <h1 class="store-name">{{ storeSettings.store_name }}</h1>
                <p class="store-desc">Selamat datang! Silakan pesan menu favorit Anda.</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container py-4 main-content">
            <!-- Categories -->
            <div class="category-scroll mb-4">
                <button class="cat-btn" :class="{ 'active': activeCategory === 'Semua' }"
                    @click="activeCategory = 'Semua'">
                    Semua
                </button>
                <button v-for="cat in categories" :key="cat" class="cat-btn"
                    :class="{ 'active': activeCategory === cat }" @click="activeCategory = cat">
                    {{ cat }}
                </button>
            </div>

            <!-- Product Grid -->
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-3" v-for="product in filteredProducts" :key="product.id">
                    <div class="product-card">
                        <div class="img-wrapper">
                            <img :src="product.image ? `/storage/${product.image}` : '/assets/img/no-image.png'"
                                class="product-img" alt="product">
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">{{ product.name }}</h6>
                            <p class="product-price">Rp {{ product.price.toLocaleString('id-ID') }}</p>
                            <button class="add-btn" @click="addToCart(product)">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Cart Button -->
        <button class="floating-cart" v-if="cartTotalQuantity > 0" @click="showCart = true">
            <div class="cart-icon-wrapper">
                <i class="ti ti-shopping-cart"></i>
                <span class="badge">{{ cartTotalQuantity }}</span>
            </div>
            <span class="cart-total">Rp {{ cartTotalAmount.toLocaleString('id-ID') }}</span>
        </button>

        <!-- Cart Modal -->
        <div class="cart-modal" v-if="showCart" @click.self="showCart = false">
            <div class="cart-content">
                <div class="cart-header">
                    <h5>Pesanan Anda</h5>
                    <button class="close-btn" @click="showCart = false">&times;</button>
                </div>

                <div class="cart-body">
                    <div v-if="cart.length === 0" class="empty-cart">
                        <i class="ti ti-shopping-cart-x text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted">Belum ada pesanan</p>
                    </div>

                    <div v-else class="cart-items">
                        <div class="cart-item" v-for="(item, index) in cart" :key="index">
                            <div class="item-details">
                                <h6 class="mb-0">{{ item.name }}</h6>
                                <span class="text-muted small">Rp {{ item.price.toLocaleString('id-ID') }}</span>
                            </div>
                            <div class="qty-controls">
                                <button class="qty-btn" @click="updateQty(index, -1)">-</button>
                                <span class="qty-val">{{ item.qty }}</span>
                                <button class="qty-btn" @click="updateQty(index, 1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart-footer" v-if="cart.length > 0">
                    <div class="customer-info mb-3">
                        <!-- Baris 1: WA & No Meja -->
                        <div class="input-group mb-2">
                            <input type="number" v-model="customerPhone" @input="debounceCheckCRM" class="form-control"
                                placeholder="WhatsApp*" required>
                            <select v-model="tableNumber" class="form-select" style="max-width: 140px;">
                                <option value="">No Meja</option>
                                <option v-for="t in tables" :key="t.id" :value="t.name">{{ t.name }}</option>
                                <option value="Takeaway">Takeaway</option>
                            </select>
                        </div>

                        <!-- Baris 2: Sapaan & Nama -->
                        <div class="input-group mb-2">
                            <select v-model="customerGreeting" class="form-select" style="max-width: 100px;">
                                <option value="" disabled>Sapaan</option>
                                <option value="Bapak">Bapak</option>
                                <option value="Ibu">Ibu</option>
                                <option value="Mas">Mas</option>
                                <option value="Mbak">Mbak</option>
                                <option value="Kak">Kak</option>
                            </select>
                            <input type="text" v-model="customerName" class="form-control" placeholder="Nama Anda*"
                                required>
                        </div>

                        <!-- CRM / Birthdate / Discount -->
                        <div v-if="!hasDbBirthdate" class="mb-2">
                            <button v-if="!showDiscountForm" type="button" class="btn btn-sm btn-outline-success w-100"
                                @click="showDiscountForm = true">
                                <i class="ti ti-gift"></i> Mau Discount?
                            </button>
                            <div v-if="showDiscountForm" class="p-2 border rounded bg-light">
                                <label class="small text-muted mb-1 d-block text-start">Mau Discount?, Isikan tanggal
                                    lahirmu</label>
                                <div class="d-flex gap-2">
                                    <select v-model="birthDay" class="form-select form-select-sm text-center">
                                        <option value="">Tgl</option>
                                        <option v-for="d in 31" :key="'d' + d" :value="d">{{ d }}</option>
                                    </select>
                                    <select v-model="birthMonth" class="form-select form-select-sm text-center" style="font-size: 11px; padding-left: 4px; padding-right: 4px;">
                                        <option value="">Bln</option>
                                        <option v-for="(mName, mIdx) in ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']" :key="'m' + (mIdx+1)" :value="mIdx+1">{{ mName }}</option>
                                    </select>
                                    <select v-model="birthYear" class="form-select form-select-sm text-center">
                                        <option value="">Thn</option>
                                        <option v-for="y in 100" :key="'y' + y"
                                            :value="new Date().getFullYear() - y + 1">
                                            {{ new Date().getFullYear() - y + 1 }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3 fw-bold">
                        <span>Total:</span>
                        <span>Rp {{ cartTotalAmount.toLocaleString('id-ID') }}</span>
                    </div>

                    <button class="btn-checkout" :disabled="!customerName || !customerPhone" @click="submitOrder">
                        Kirim Pesanan
                    </button>
                </div>
            </div>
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
const tableNumber = ref('');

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
        cart.value.push({
            id: product.id,
            name: product.name,
            price: product.price,
            qty: 1,
            subtotal: product.price
        });
    }
};

const updateQty = (index, delta) => {
    const item = cart.value[index];
    item.qty += delta;
    if (item.qty <= 0) {
        cart.value.splice(index, 1);
    } else {
        item.subtotal = item.qty * item.price;
    }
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

    const orderData = {
        customer_greeting: customerGreeting.value,
        customer_name: customerName.value,
        customer_phone: customerPhone.value,
        customer_birthdate: formattedBirthdate,
        table_number: tableNumber.value,
        items: cart.value,
        subtotal: cartTotalAmount.value,
        tax_amount: 0, // Simplified, you can add tax logic here based on settings
        total: cartTotalAmount.value
    };

    emit('submit-order', orderData);
};
</script>

<style scoped>
.template-modern {
    padding-bottom: 80px;
}

.header-banner {
    height: 250px;
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: flex-end;
    padding: 20px;
}

.header-banner .overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2));
}

.header-content {
    position: relative;
    z-index: 2;
    color: white;
}

.store-name {
    font-weight: 800;
    margin-bottom: 5px;
    font-size: 28px;
}

.category-scroll {
    display: flex;
    overflow-x: auto;
    gap: 10px;
    padding-bottom: 10px;
}

.category-scroll::-webkit-scrollbar {
    display: none;
}

.cat-btn {
    white-space: nowrap;
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    background: white;
    color: #475569;
    font-weight: 500;
    transition: all 0.2s;
}

.cat-btn.active {
    background: var(--emenu-primary);
    border-color: var(--emenu-primary);
    color: white;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.img-wrapper {
    width: 100%;
    padding-top: 100%;
    position: relative;
}

.product-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    padding: 12px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price {
    font-weight: 700;
    color: var(--emenu-primary);
    font-size: 13px;
    margin-bottom: 10px;
}

.add-btn {
    margin-top: auto;
    width: 100%;
    background: #f1f5f9;
    color: var(--emenu-primary);
    border: none;
    padding: 6px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 13px;
    transition: background 0.2s;
}

.add-btn:active {
    background: #e2e8f0;
}

.floating-cart {
    position: fixed;
    bottom: 20px;
    left: 20px;
    right: 20px;
    background: var(--emenu-primary);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
    z-index: 100;
}

.cart-icon-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.cart-icon-wrapper i {
    font-size: 24px;
}

.cart-icon-wrapper .badge {
    position: absolute;
    top: -8px;
    right: -12px;
    background: white;
    color: var(--emenu-primary);
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
}

.cart-total {
    font-weight: 700;
    font-size: 16px;
}

/* Cart Modal */
.cart-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: flex;
    align-items: flex-end;
}

.cart-content {
    background: white;
    width: 100%;
    border-radius: 20px 20px 0 0;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
}

.cart-header {
    padding: 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.close-btn {
    background: none;
    border: none;
    font-size: 24px;
    color: #64748b;
}

.cart-body {
    padding: 20px;
    overflow-y: auto;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.qty-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-btn {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid #e2e8f0;
    background: white;
    color: var(--emenu-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.cart-footer {
    padding: 20px;
    border-top: 1px solid #f1f5f9;
    background: white;
}

.btn-checkout {
    width: 100%;
    background: var(--emenu-primary);
    color: white;
    border: none;
    padding: 15px;
    border-radius: 12px;
    font-weight: bold;
    font-size: 16px;
}

.btn-checkout:disabled {
    opacity: 0.5;
}
</style>
