<template>
    <div class="custom-dropdown position-relative" ref="dropdownRef">
        <div class="custom-dropdown-toggle form-select d-flex justify-content-between align-items-center"
             :class="{ 'focus-ring-success': isOpen }"
             @click="toggleDropdown">
            <span class="text-truncate">{{ selectedLabel }}</span>
        </div>
        
        <transition name="dropdown-fade">
            <div v-if="isOpen" class="custom-dropdown-menu-container position-absolute w-100 bg-white shadow-lg border rounded mt-1 z-3 py-1">
                <div v-if="searchable || taggable" class="px-2 pb-2 pt-1 border-bottom mb-1">
                    <input v-model="searchQuery" type="text" class="form-control form-control-sm border-success-subtle focus-ring-success" :placeholder="taggable ? 'Cari / Ketik baru...' : 'Cari...'" @click.stop ref="searchInput" @keydown.enter.prevent="handleEnter">
                </div>
                <ul class="custom-dropdown-menu list-unstyled mb-0">
                    <li v-if="filteredOptions.length === 0 && !taggable" class="px-3 py-2 text-muted small text-center">Tidak ada hasil</li>
                    
                    <li v-if="taggable && searchQuery.length > 0 && !exactMatch" 
                        class="custom-dropdown-item px-3 py-2 cursor-pointer transition-colors text-success fw-bold bg-light"
                        @click="selectOption(searchQuery)">
                        + Tambah "{{ searchQuery }}"
                    </li>

                    <li v-for="option in filteredOptions" :key="option.value"
                        class="custom-dropdown-item px-3 py-2 cursor-pointer transition-colors"
                        :class="{ 'active': String(modelValue) === String(option.value) }"
                        @click="selectOption(option.value)">
                        {{ option.label }}
                    </li>
                </ul>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    options: {
        type: Array,
        required: true
    },
    placeholder: {
        type: String,
        default: 'Select'
    },
    searchable: {
        type: Boolean,
        default: false
    },
    taggable: {
        type: Boolean,
        default: false
    }
});

const searchQuery = ref('');
const searchInput = ref(null);

const filteredOptions = computed(() => {
    if (!props.searchable && !props.taggable) return props.options;
    if (!searchQuery.value) return props.options;
    const lowerQuery = searchQuery.value.toLowerCase();
    return props.options.filter(opt => opt.label && String(opt.label).toLowerCase().includes(lowerQuery));
});

const exactMatch = computed(() => {
    return props.options.some(opt => opt.label && String(opt.label).toLowerCase() === searchQuery.value.toLowerCase());
});

const toggleDropdown = async () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value && (props.searchable || props.taggable)) {
        searchQuery.value = '';
        await nextTick();
        if (searchInput.value) searchInput.value.focus();
    }
};

const emit = defineEmits(['update:modelValue', 'change']);

const isOpen = ref(false);
const dropdownRef = ref(null);

const selectedLabel = computed(() => {
    const selected = props.options.find(opt => String(opt.value) === String(props.modelValue));
    return selected ? selected.label : (props.modelValue ? props.modelValue : props.placeholder);
});

const selectOption = (value) => {
    emit('update:modelValue', value);
    emit('change', value);
    isOpen.value = false;
};

const handleEnter = () => {
    if (props.taggable && searchQuery.value.length > 0 && !exactMatch.value) {
        selectOption(searchQuery.value);
    }
};

const closeDropdown = (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown);
});
</script>

<style scoped>
.custom-dropdown-toggle {
    cursor: pointer;
    user-select: none;
    background-color: #fff;
}
.custom-dropdown-toggle.focus-ring-success {
    border-color: #10b981;
    box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
}
.custom-dropdown-menu {
    max-height: 250px;
    overflow-y: auto;
    font-size: 0.95rem;
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.custom-dropdown-menu::-webkit-scrollbar {
    display: none;
}
.custom-dropdown-menu-container {
    overflow: hidden;
    min-width: 200px;
}
.custom-dropdown-item:hover {
    background-color: #ecfdf5;
    color: #059669;
}
.custom-dropdown-item.active {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    color: white;
}
.cursor-pointer {
    cursor: pointer;
}
.transition-colors {
    transition: background-color 0.15s, color 0.15s;
}
.dropdown-fade-enter-active, .dropdown-fade-leave-active {
    transition: opacity 0.15s, transform 0.15s;
}
.dropdown-fade-enter-from, .dropdown-fade-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}
.z-3 {
    z-index: 1050 !important;
}
::-webkit-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::-moz-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
:-ms-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::-ms-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
</style>
