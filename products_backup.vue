Created At: 2026-07-02T17:57:38Z
Completed At: 2026-07-02T17:57:38Z
File Path: `file:///www/wwwroot/aiwhat.in/aiweb/Modules/Landingpage/Pages/TokoPintar/Products.vue`
Total Lines: 779
Total Bytes: 45884
Showing lines 1 to 300
The following code has been modified to include a line number before every line, in the format: <line_number>: <original_line>. Please note that any changes targeting the original code should remove the line number, colon, and leading space.
1: <template>
2:     <Head :title="$t('tokoPintar.products.title')" />
3:     <div class="main-wrapper">
4:         <Header />
5:         <Sidebar />
6:         <div class="page-wrapper">
7:             <div class="content container-fluid">
8:                 
9:                 <!-- Header -->
10:                 <div class="page-header">
11:                     <div class="row align-items-center">
12:                         <div class="col">
13:                             <h3 class="page-title fw-bold text-dark">
14:                                 <i class="fas fa-box-open text-primary me-2"></i> {{ $t('tokoPintar.products.heading') }}
15:                             </h3>
16:                             <p class="text-muted mb-0">{{ $t('tokoPintar.products.subheading') }}</p>
17:                         </div>
18:                         <div class="col-auto d-flex gap-1 gap-md-2">
19:                             <button @click="openAddCategoryModal" data-bs-toggle="modal" data-bs-target="#categoryModal" class="btn btn-light rounded-pill fw-medium text-dark border shadow-sm btn-sm btn-md-normal">
20:                                 <i class="fas fa-tags me-1"></i> <span class="d-none d-sm-inline">{{ $t('tokoPintar.products.category') }}</span> {{ $t('tokoPintar.products.new') }}
21:                             </button>
22:                             <button @click="openAddModal" data-bs-toggle="modal" data-bs-target="#productModal" class="btn text-white rounded-pill fw-bold shadow-sm btn-sm btn-md-normal hover-action" style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); border: none;">
23:                                 <i class="fas fa-plus me-1"></i> <span class="d-none d-sm-inline">{{ $t('tokoPintar.products.add') }}</span> {{ $t('tokoPintar.products.product') }}
24:                             </button>
25:                         </div>
26:                     </div>
27:                 </div>
28: 
29:                 <TokoPintarTabs />
30: 
31:                 <!-- Empty State -->
32:                 <div v-if="!products.length" class="card border-0 shadow-sm rounded-4 mt-4">
33:                     <div class="card-body p-5 text-center">
34:                         <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
35:                             <i class="fas fa-box-open" style="font-size: 40px;"></i>
36:                         </div>
37:                         <h4 class="fw-bold text-dark mb-2">{{ $t('tokoPintar.products.empty_title') }}</h4>
38:                         <p class="text-muted mb-4">{{ $t('tokoPintar.products.empty_desc') }}</p>
39:                         <button @click="openAddModal" data-bs-toggle="modal" data-bs-target="#productModal" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
40:                             <i class="fas fa-plus me-2"></i> {{ $t('tokoPintar.products.add_first') }}
41:                         </button>
42:                     </div>
43:                 </div>
44: 
45:                 <!-- Product Grid -->
46:                 <div v-else class="row g-2 g-md-4 mt-1 mt-md-2">
47:                     <div v-for="product in products" :key="product.id" class="col-6 col-md-4 col-lg-3">
48:                         <div class="card h-100 border-0 shadow-sm rounded-3 rounded-md-4 overflow-hidden hover-lift">
49:                             <div class="position-relative bg-light">
50:                                 <img v-if="product.image" :src="resolveImageUrl(product.image)" class="w-100 object-fit-cover product-img" :alt="product.name">
51:                                 <div v-else class="w-100 d-flex align-items-center justify-content-center text-muted product-img" style="background-color: #f8f9fa;">
52:                                     <i class="fas fa-image fs-3 fs-md-1 opacity-25"></i>
53:                                 </div>
54:                                 <span v-if="product.category" class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 m-md-3 rounded-pill px-2 px-md-3 py-1 py-md-2 border border-light shadow-sm" style="font-size: 10px;">
55:                                     {{ product.category.name }}
56:                                 </span>
57:                             </div>
58:                             <div class="card-body p-2 p-md-4 d-flex flex-column">
59:                                 <h6 class="fw-bold text-dark mb-1 text-truncate product-title" :title="product.name">{{ product.name }}</h6>
60:                                 <div class="d-flex justify-content-between align-items-center mb-2 mb-md-3">
61:                                     <span class="text-primary fw-bold product-price">Rp{{ formatNumber(product.price) }}</span>
62:                                     <span class="badge bg-light text-dark border product-stock">{{ $t('tokoPintar.products.stock') }}: {{ product.stock }}</span>
63:                                 </div>
64:                                 <div class="mt-auto d-flex gap-1 gap-md-2">
65:                                     <button @click="openEditModal(product)" data-bs-toggle="modal" data-bs-target="#productModal" class="btn btn-light border flex-grow-1 fw-medium text-dark rounded-3 hover-action btn-sm btn-md-normal">
66:                                         <i class="fas fa-edit me-1"></i> {{ $t('tokoPintar.products.edit') }}
67:                                     </button>
68:                                     <button @click="confirmDelete(product.id)" class="btn btn-light border text-danger rounded-3 hover-action px-2 px-md-3 btn-sm btn-md-normal">
69:                                         <i class="fas fa-trash-alt"></i>
70:                                     </button>
71:                                 </div>
72:                             </div>
73:                         </div>
74:                     </div>
75:                 </div>
76: 
77:         <!-- Product Modal (Dark Mode + Glassmorphism) -->
78:         <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
79:             <div class="modal-dialog modal-dialog-centered modal-lg">
80:                 <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden glass-modal text-white">
81:                     <div class="modal-header border-0 pb-0 px-4 pt-4">
82:                         <h5 class="fw-bold mb-0" style="color: #f8f9fa !important;">{{ isEditing ? $t('tokoPintar.products.edit_product') : $t('tokoPintar.products.add_new_product') }}</h5>
83:                         <button type="button" id="btnCloseProductModal" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
84:                     </div>
85:                             <div class="modal-body p-4">
86:                                 <form @submit.prevent="submitProduct">
87:                                     
88:                                     <div class="mb-4 text-center">
89:                                         <label class="form-label text-start w-100 fw-medium">{{ $t('tokoPintar.products.product_photos') }}</label>
90:                                         <div class="upload-area border border-2 border-secondary rounded-4 p-4 text-center position-relative hover-action" 
91:                                              :class="{'bg-dark bg-opacity-25': previewImages.length === 0, 'bg-dark bg-opacity-50': previewImages.length > 0}">
92:                                             
93:                                             <input type="file" @change="handleFileUpload" multiple class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer" accept="image/*" style="z-index: 10;" :disabled="previewImages.length >= 5">
94:                                             
95:                                             <div v-if="previewImages.length > 0" class="d-flex flex-wrap gap-2 justify-content-center position-relative" style="z-index: 11;">
96:                                                 <div v-for="(img, idx) in previewImages" :key="idx" class="position-relative">
97:                                                     <img :src="resolveImageUrl(img.url)" class="img-fluid rounded-3 shadow-sm object-fit-cover" style="width: 70px; height: 70px;">
98:                                                     <button type="button" @click.stop.prevent="removeImage(idx)" class="btn btn-sm btn-danger rounded-circle position-absolute top-0 start-100 translate-middle p-0" style="width: 20px; height: 20px; font-size: 10px;">
99:                                                         <i class="fas fa-times"></i>
100:                                                     </button>
101:                                                 </div>
102:                                                 <div v-if="previewImages.length < 5" class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; pointer-events: none;">
103:                                                     <i class="fas fa-plus text-secondary"></i>
104:                                                 </div>
105:                                                 <div class="w-100 text-info small fw-medium mt-2"><i class="fas fa-images me-1"></i>{{ previewImages.length }} {{ $t('tokoPintar.products.photos_selected') }}</div>
106:                                             </div>
107:                                             
108:                                             <div v-else>
109:                                                 <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
110:                                                     <i class="fas fa-camera fs-4"></i>
111:                                                 </div>
112:                                                 <p class="text-secondary small mb-0">{{ $t('tokoPintar.products.upload_photos_desc') }}</p>
113:                                             </div>
114:                                         </div>
115:                                         <div v-if="form.errors['images'] || form.errors['images.0']" class="text-danger small mt-1 text-start">{{ $t('tokoPintar.products.upload_error') }}</div>
116:                                         
117:                                         <!-- AI Image Enhancer Button -->
118:                                         <button v-if="previewImages.length > 0" type="button" class="btn btn-sm w-100 mt-2 fw-bold d-flex align-items-center justify-content-center shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
119:                                             <i class="fas fa-magic me-2"></i> {{ $t('tokoPintar.products.ai_bg_remove_btn') || '🪄 Hapus Background AI (Rp 300)' }}
120:                                         </button>
121:                                     </div>
122: 
123:                                     <div class="mb-3">
124:                                         <label class="form-label fw-medium">{{ $t('tokoPintar.products.product_name') }} <span class="text-danger">*</span></label>
125:                                         <input type="text" v-model="form.name" class="form-control form-control-lg bg-dark text-light border-secondary rounded-3" :placeholder="$t('tokoPintar.products.product_name_placeholder')" required>
126:                                         <div v-if="form.errors.name" class="text-danger small mt-1">{{ form.errors.name }}</div>
127:                                     </div>
128: 
129:                                     <div class="row g-3 mb-3">
130:                                         <div class="col-6">
131:                                             <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.selling_price') }} <span class="text-danger">*</span></label>
132:                                             <input type="text" v-model="displayPrice" @input="handlePriceInput" class="form-control bg-dark text-light border-secondary rounded-3" placeholder="0" required>
133:                                             <div v-if="form.errors.price" class="text-danger small mt-1">{{ form.errors.price }}</div>
134:                                         </div>
135:                                         <div class="col-6">
136:                                             <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.cost_price') }}</label>
137:                                             <input type="text" v-model="displayCostPrice" @input="handleCostPriceInput" class="form-control bg-dark text-light border-secondary rounded-3" placeholder="0">
138:                                             <div v-if="form.errors.cost_price" class="text-danger small mt-1">{{ form.errors.cost_price }}</div>
139:                                         </div>
140:                                     </div>
141: 
142:                                     <div class="row g-3 mb-3">
143:                                         <div class="col-5 col-md-6">
144:                                             <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.stock') }} <i class="fas fa-info-circle text-info ms-1" style="cursor: help;" :title="$t('tokoPintar.products.stock_tooltip')"></i></label>
145:                                             <input type="number" v-model="form.stock" class="form-control bg-dark text-light border-secondary rounded-3" :placeholder="$t('tokoPintar.products.unlimited')">
146:                                         </div>
147:                                         <div class="col-7 col-md-6">
148:                                             <div class="d-flex justify-content-between align-items-center mb-1">
149:                                                 <label class="form-label fw-medium mb-0 text-truncate">{{ $t('tokoPintar.products.category') }}</label>
150:                                                 <button type="button" @click="openAddCategoryModal" data-bs-toggle="modal" data-bs-target="#categoryModal" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold text-info ms-1">
151:                                                     <i class="fas fa-plus"></i><span class="d-none d-sm-inline ms-1">{{ $t('tokoPintar.products.new') }}</span>
152:                                                 </button>
153:                                             </div>
154:                                             <select v-model="form.category_id" class="form-select bg-dark text-light border-secondary rounded-3">
155:                                                 <option :value="null">{{ $t('tokoPintar.products.no_category') }}</option>
156:                                                 <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
157:                                             </select>
158:                                         </div>
159:                                     </div>
160: 
161:                                     <div class="mb-4">
162:                                         <div class="d-flex justify-content-between align-items-end mb-1">
163:                                             <label class="form-label fw-medium mb-0">{{ $t('tokoPintar.products.short_desc') }}</label>
164:                                             <button type="button" class="btn btn-sm fw-bold px-3 py-1 shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); color: white; border: none; border-radius: 50rem;">
165:                                                 <i class="fas fa-sparkles me-1"></i> {{ $t('tokoPintar.products.ai_desc_btn') || '✨ Generate Deskripsi AI' }}
166:                                             </button>
167:                                         </div>
168:                                         <textarea v-model="form.description" class="form-control bg-dark text-light border-secondary rounded-3" rows="6" :placeholder="$t('tokoPintar.products.desc_placeholder')" style="margin-top: 0.5rem;"></textarea>
169:                                     </div>
170: 
171:                                     <div class="row g-3 mb-4">
172:                                         <div class="col-md-6">
173:                                             <label class="form-label fw-medium">{{ $t('tokoPintar.products.badge') }}</label>
174:                                             <select v-model="form.badge" class="form-select bg-dark text-light border-secondary rounded-3">
175:                                                 <option :value="null">{{ $t('tokoPintar.products.no_badge') }}</option>
176:                                                 <option value="Terlaris">🔥 {{ $t('tokoPintar.products.badge_bestseller') }}</option>
177:                                                 <option value="Baru">✨ {{ $t('tokoPintar.products.badge_new') }}</option>
178:                                                 <option value="Promo">⭐ {{ $t('tokoPintar.products.badge_promo') }}</option>
179:                                             </select>
180:                                         </div>
181:                                         <div class="col-md-6">
182:                                             <label class="form-label fw-medium">{{ $t('tokoPintar.products.condition') }}</label>
183:                                             <select v-model="form.condition" class="form-select bg-dark text-light border-secondary rounded-3">
184:                                                 <option value="Baru">{{ $t('tokoPintar.products.condition_new') }}</option>
185:                                                 <option value="Bekas">{{ $t('tokoPintar.products.condition_used') }}</option>
186:                                             </select>
187:                                         </div>
188:                                     </div>
189: 
190:                                     <!-- Bagian Upsell AI -->
191:                                     <div class="mb-4 p-3 rounded-3 shadow-sm border border-secondary" style="background-color: rgba(139, 92, 246, 0.05);">
192:                                         <div class="d-flex justify-content-between align-items-center mb-2">
193:                                             <label class="form-label fw-bold mb-0 text-info"><i class="fas fa-project-diagram me-1"></i> Produk Terkait (Upsell)</label>
194:                                             <button type="button" class="btn btn-sm fw-bold px-3 py-1 shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); color: white; border: none; border-radius: 50rem;">
195:                                                 <i class="fas fa-magic me-1"></i> {{ $t('tokoPintar.products.ai_upsell_btn') || '✨ Rekomendasi Upsell Otomatis' }}
196:                                             </button>
197:                                         </div>
198:                                         <p class="text-secondary small mb-2">Pilih barang lain yang cocok dibeli bersamaan dengan produk ini agar pembeli semakin borong.</p>
199:                                         <select class="form-select bg-dark text-light border-secondary rounded-3 text-muted">
200:                                             <option>-- Klik tombol AI di atas untuk memilih otomatis --</option>
201:                                         </select>
202:                                     </div>
203: 
204:                                     <!-- Varian Produk -->
205:                                     <div class="mb-4 bg-dark bg-opacity-25 p-3 rounded-4 border border-secondary border-opacity-50">
206:                                         <div class="d-flex justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
207:                                             <label class="form-label fw-medium mb-0" style="line-height: 1.4;">
208:                                                 <i class="fas fa-tags me-1 text-info"></i> {{ $t('tokoPintar.products.product_variant') }} <span class="d-none d-sm-inline text-secondary fw-normal" style="font-size: 0.85rem;">{{ $t('tokoPintar.products.variant_hint') }}</span>
209:                                             </label>
210:                                             <button type="button" @click="addVariant" class="btn btn-sm btn-outline-info rounded-pill fw-bold text-nowrap">
211:                                                 <i class="fas fa-plus"></i><span class="d-none d-sm-inline ms-1">{{ $t('tokoPintar.products.add_variant') }}</span>
212:                                             </button>
213:                                         </div>
214:                                         <div v-if="form.variants.length === 0" class="text-secondary small text-center py-2">
215:                                             {{ $t('tokoPintar.products.no_variant') }}
216:                                         </div>
217:                                         <div v-else>
218:                                             <div v-for="(v, idx) in form.variants" :key="idx" class="row g-2 align-items-end mb-2">
219:                                                 <div class="col-12 col-md-5">
220:                                                     <small class="text-secondary">{{ $t('tokoPintar.products.variant_name') }}</small>
221:                                                     <input type="text" v-model="v.name" class="form-control form-control-sm bg-dark text-light border-secondary" :placeholder="$t('tokoPintar.products.variant_name_placeholder')" required>
222:                                                 </div>
223:                                                 <div class="col-7 col-md-4">
224:                                                     <small class="text-secondary">{{ $t('tokoPintar.products.price_rp') }}</small>
225:                                                     <input type="text" :value="v.displayPrice" @input="handleVariantPriceInput($event, idx)" class="form-control form-control-sm bg-dark text-light border-secondary" :placeholder="$t('tokoPintar.products.price')" required>
226:                                                 </div>
227:                                                 <div class="col-3 col-md-2">
228:                                                     <small class="text-secondary text-truncate d-block">{{ $t('tokoPintar.products.stock') }}</small>
229:                                                     <input type="number" v-model="v.stock" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="0" required>
230:                                                 </div>
231:                                                 <div class="col-2 col-md-1 text-end">
232:                                                     <button type="button" @click="removeVariant(idx)" class="btn btn-sm btn-danger rounded-circle p-0 mb-1" style="width: 28px; height: 28px;">
233:                                                         <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
234:                                                     </button>
235:                                                 </div>
236:                                             </div>
237:                                         </div>
238:                                     </div>
239: 
240:                                     <!-- Link Marketplace -->
241:                                     <div class="mb-4 bg-dark bg-opacity-25 p-3 rounded-4 border border-secondary border-opacity-50">
242:                                         <div class="d-flex align-items-center mb-2">
243:                                             <i class="fas fa-store me-2 text-warning"></i>
244:                                             <label class="form-label fw-medium mb-0">{{ $t('tokoPintar.products.marketplace_links') }}</label>
245:                                         </div>
246:                                         <p class="text-secondary small mb-3">{{ $t('tokoPintar.products.marketplace_hint') }}</p>
247:                                         
248:                                         <!-- Shopee -->
249:                                         <div class="mb-3">
250:                                             <label class="form-label small fw-medium mb-1 d-flex align-items-center gap-2">
251:                                                 <span class="badge px-2 py-1" style="background: #ee4d2d; font-size: 0.7rem;">Shopee</span>
252:                                             </label>
253:                                             <div class="input-group">
254:                                                 <span class="input-group-text bg-dark border-secondary text-muted">
255:                                                     <img src="https://www.google.com/s2/favicons?domain=shopee.co.id&sz=32" style="width:16px;height:16px;object-fit:contain;">
256:                                                 </span>
257:                                                 <input type="url" v-model="form.marketplace_links.shopee" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://shopee.co.id/produk-anda...">
258:                                             </div>
259:                                         </div>
260:                                         
261:                                         <!-- Tokopedia -->
262:                                         <div class="mb-3">
263:                                             <label class="form-label small fw-medium mb-1">
264:                                                 <span class="badge px-2 py-1" style="background: #03ac0e; font-size: 0.7rem;">Tokopedia</span>
265:                                             </label>
266:                                             <div class="input-group">
267:                                                 <span class="input-group-text bg-dark border-secondary text-muted">
268:                                                     <img src="https://www.google.com/s2/favicons?domain=tokopedia.com&sz=32" style="width:16px;height:16px;object-fit:contain;">
269:                                                 </span>
270:                                                 <input type="url" v-model="form.marketplace_links.tokopedia" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.tokopedia.com/toko-anda/produk...">
271:                                             </div>
272:                                         </div>
273:                                         
274:                                         <!-- Lazada -->
275:                                         <div class="mb-3">
276:                                             <label class="form-label small fw-medium mb-1">
277:                                                 <span class="badge px-2 py-1" style="background: #f57224; font-size: 0.7rem;">Lazada</span>
278:                                             </label>
279:                                             <div class="input-group">
280:                                                 <span class="input-group-text bg-dark border-secondary text-muted">
281:                                                     <img src="https://www.google.com/s2/favicons?domain=lazada.co.id&sz=32" style="width:16px;height:16px;object-fit:contain;">
282:                                                 </span>
283:                                                 <input type="url" v-model="form.marketplace_links.lazada" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.lazada.co.id/products/...">
284:                                             </div>
285:                                         </div>
286: 
287:                                         <!-- Blibli -->
288:                                         <div class="mb-3">
289:                                             <label class="form-label small fw-medium mb-1">
290:                                                 <span class="badge px-2 py-1" style="background: #0095DC; font-size: 0.7rem;">Blibli</span>
291:                                             </label>
292:                                             <div class="input-group">
293:                                                 <span class="input-group-text bg-dark border-secondary text-muted">
294:                                                     <img src="https://www.google.com/s2/favicons?domain=blibli.com&sz=32" style="width:16px;height:16px;object-fit:contain;">
295:                                                 </span>
296:                                                 <input type="url" v-model="form.marketplace_links.blibli" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.blibli.com/p/...">
297:                                             </div>
298:                                         </div>
299: 
300:                                         <!-- TikTok Shop -->
The above content does NOT show the entire file contents. If you need to view any lines of the file which were not shown to complete your task, call this tool again to view those lines.
