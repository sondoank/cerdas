import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Index.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Add invoice tab button
tab_old = """                <button @click="activeTab = 'mappings'\""""
tab_new = """                <button @click="activeTab = 'invoices'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'invoices' ? 'background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4); font-size: 13px;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-file-invoice-dollar"></i> {{ __('Utang/Piutang') }}
                </button>
                <button @click="activeTab = 'mappings'\""""
content = content.replace(tab_old, tab_new)

# Add Invoice Component Registration
import_old = """import MappingSettings from './Components/MappingSettings.vue';"""
import_new = """import MappingSettings from './Components/MappingSettings.vue';\nimport InvoiceList from './Components/InvoiceList.vue';"""
content = content.replace(import_old, import_new)

# Add Invoices Props
props_old = """    mappings: {
        type: Array,
        default: () => []
    },"""
props_new = """    mappings: {
        type: Array,
        default: () => []
    },
    invoices: {
        type: Array,
        default: () => []
    },"""
content = content.replace(props_old, props_new)

# Add Invoices Tab Content
content_old = """            <!-- MAPPINGS TAB -->"""
content_new = """            <!-- INVOICES TAB -->
            <div v-if="activeTab === 'invoices'">
                <InvoiceList :invoices="props.invoices" />
            </div>

            <!-- MAPPINGS TAB -->"""
content = content.replace(content_old, content_new)

with open(filepath, 'w') as f:
    f.write(content)

print("Updated Index.vue")
