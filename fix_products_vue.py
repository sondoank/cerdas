with open('recovered_form.txt', 'r') as f:
    extracted_form = f.read().rstrip()

with open('Modules/Landingpage/Pages/TokoPintar/Products.vue', 'r') as f:
    products_vue = f.read()

# The currently broken form in Products.vue
broken_form_start = '                            <div class="mb-3">\n                                <label class="form-label fw-medium">{{ $t(\'tokoPintar.products.product_name\') }}'
broken_form_end = '                                    {{ isEditing ? $t(\'tokoPintar.products.save_changes\') : $t(\'tokoPintar.products.add_product\') }}\n                                </button>\n                            </div>'

start_broken = products_vue.find(broken_form_start)
end_broken = products_vue.find(broken_form_end) + len(broken_form_end)

if start_broken == -1 or end_broken == -1:
    print("Could not find broken form in Products.vue.")
    exit(1)

# Replace the broken form
products_vue = products_vue[:start_broken] + extracted_form + "\n" + products_vue[end_broken:]

missing_script = """
const handlePriceInput = (e) => {
    let val = e.target.value.replace(/\\D/g, '');
    if (val) {
        form.price = parseInt(val, 10);
        displayPrice.value = val.replace(/\\B(?=(\\d{3})+(?!\\d))/g, ".");
    } else {
        form.price = '';
        displayPrice.value = '';
    }
};

const handleCostPriceInput = (e) => {
    let val = e.target.value.replace(/\\D/g, '');
    if (val) {
        form.cost_price = parseInt(val, 10);
        displayCostPrice.value = val.replace(/\\B(?=(\\d{3})+(?!\\d))/g, ".");
    } else {
        form.cost_price = '';
        displayCostPrice.value = '';
    }
};

const handleFileUpload = (e) => {
    const files = Array.from(e.target.files);
    if (!files.length) return;
    
    let totalImages = previewImages.value.length + files.length;
    if (totalImages > 5) {
        Swal.fire(t('tokoPintar.products.swal_limit_reached'), t('tokoPintar.products.swal_max_5_photos'), 'warning');
        files.splice(5 - previewImages.value.length);
    }

    files.forEach(file => {
        form.images.push(file);
        
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImages.value.push({ file: file, url: e.target.result, isExisting: false });
        };
        reader.readAsDataURL(file);
    });
    
    e.target.value = '';
};

const removeImage = (index) => {
    const img = previewImages.value[index];
    if (img.isExisting) {
        form.existing_gallery = form.existing_gallery.filter(url => url !== img.url);
    } else {
        const fileIndex = form.images.findIndex(f => f === img.file);
        if (fileIndex !== -1) {
            form.images.splice(fileIndex, 1);
        }
    }
    previewImages.value.splice(index, 1);
};

const addVariant = () => {
    let basePrice = form.price || 0;
    let basePriceStr = basePrice ? basePrice.toString().replace(/\\D/g, '') : '';
    form.variants.push({ 
        name: '', 
        price: basePrice, 
        displayPrice: basePriceStr ? basePriceStr.replace(/\\B(?=(\\d{3})+(?!\\d))/g, ".") : '',
        stock: form.stock || 0 
    });
};

const handleVariantPriceInput = (e, idx) => {
    let val = e.target.value.replace(/\\D/g, '');
    if (val) {
        form.variants[idx].price = parseInt(val, 10);
        form.variants[idx].displayPrice = val.replace(/\\B(?=(\\d{3})+(?!\\d))/g, ".");
    } else {
        form.variants[idx].price = '';
        form.variants[idx].displayPrice = '';
    }
};

const removeVariant = (idx) => {
    form.variants.splice(idx, 1);
};
"""

# Insert missing_script right before openAddCategoryModal
insert_point = products_vue.find("const openAddCategoryModal = () => {")

if insert_point == -1:
    print("Could not find openAddCategoryModal.")
    exit(1)

products_vue = products_vue[:insert_point] + missing_script + "\n" + products_vue[insert_point:]

with open('Modules/Landingpage/Pages/TokoPintar/Products_fixed.vue', 'w') as f:
    f.write(products_vue)

print("Created Products_fixed.vue!")

