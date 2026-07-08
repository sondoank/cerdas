<?php

$file = '/www/wwwroot/aiwhat.in/aiweb/Modules/Whatsapp/Pages/Kontak.vue';
$content = file_get_contents($file);

// 1. Insert UI template after <!-- /Table -->
$uiTemplate = <<<HTML
            <!-- FAQ Section -->
            <div class="row mt-4 mb-5">
                <div class="col-sm-12">
                    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;background:linear-gradient(to right bottom, #ffffff, #f8fafc);">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                     style="width:48px;height:48px;background:linear-gradient(135deg, #3b82f6, #2563eb);">
                                    <i class="fa fa-question-circle text-white" style="font-size:1.4rem;"></i>
                                </div>
                                <div>
                                    <h4 class="mb-0 fw-bold" style="color:#1e293b;">{{ __('Pusat Bantuan & FAQ Kontak') }}</h4>
                                    <small style="color:#64748b;">{{ __('Temukan jawaban untuk pertanyaan yang paling sering ditanyakan seputar manajemen kontak') }}</small>
                                </div>
                            </div>

                            <div class="faq-container" style="display:flex;flex-direction:column;gap:12px;">
                                <div v-for="(faq, index) in faqs" :key="index" 
                                     class="faq-item" 
                                     :class="{ 'active': activeFaq === index }"
                                     style="border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;transition:all 0.3s ease;overflow:hidden;">
                                    
                                    <div class="faq-question d-flex align-items-center justify-content-between p-3" 
                                         style="cursor:pointer;user-select:none;"
                                         @click="toggleFaq(index)">
                                        <h6 class="mb-0 fw-semibold" :style="{ color: activeFaq === index ? '#2563eb' : '#334155' }">
                                            {{ faq.q }}
                                        </h6>
                                        <div class="faq-icon d-flex align-items-center justify-content-center rounded-circle"
                                             :style="{ background: activeFaq === index ? '#eff6ff' : '#f1f5f9', width: '32px', height: '32px', transition: 'all 0.3s ease', transform: activeFaq === index ? 'rotate(180deg)' : 'rotate(0deg)' }">
                                            <i class="fa fa-chevron-down" :style="{ color: activeFaq === index ? '#3b82f6' : '#94a3b8', fontSize: '0.8rem' }"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="faq-answer px-3" 
                                         :style="{ maxHeight: activeFaq === index ? '200px' : '0', opacity: activeFaq === index ? '1' : '0', paddingBottom: activeFaq === index ? '1rem' : '0', transition: 'all 0.3s ease' }">
                                        <div style="width:100%;height:1px;background:#f1f5f9;margin-bottom:12px;"></div>
                                        <p class="mb-0 text-muted" style="font-size:0.95rem;line-height:1.6;">
                                            {{ faq.a }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /FAQ Section -->
HTML;

if (strpos($content, 'Pusat Bantuan & FAQ Kontak') === false) {
    $content = str_replace('<!-- /Table -->', "<!-- /Table -->\n" . $uiTemplate, $content);
}

// 2. Insert script logic (faqs and toggleFaq) before onMounted
$scriptLogic = <<<JS
const faqs = [
    {
        q: __("Format nomor WA yang benar seperti apa?"),
        a: __("Anda bisa menggunakan format 08..., 628..., atau +628... Sistem kami akan secara otomatis membersihkan dan merapikan formatnya menjadi standar internasional (+62) agar pesan Anda siap dikirim tanpa kendala.")
    },
    {
        q: __("Bagaimana jika saya upload kontak dari Excel dengan nomor yang sudah ada?"),
        a: __("Sistem akan secara otomatis mendeteksi nomor yang sama berdasarkan kategori. Kami tidak akan membuat kontak ganda. Sistem hanya akan memperbarui data lama dengan data baru (seperti Nama) yang Anda isi di Excel.")
    },
    {
        q: __("Berapa batas maksimal upload kontak dari file Excel?"),
        a: __("Sistem kami dapat memproses ribuan kontak sekaligus. Namun untuk menjaga kestabilan performa dan menghindari timeout pada koneksi internet Anda, kami sangat menyarankan maksimal 5.000 kontak untuk setiap kali proses upload.")
    },
    {
        q: __("Apakah data kontak pelanggan saya dijamin aman?"),
        a: __("Sangat aman! Privasi dan keamanan data adalah prioritas utama kami. Data kontak Anda tersimpan di database yang terisolasi dan tidak akan pernah dibagikan atau dilihat oleh pihak manapun.")
    },
    {
        q: __("Bagaimana cara menyapa kontak dengan namanya secara otomatis saat broadcast?"),
        a: __("Sangat mudah. Saat menyusun pesan Broadcast atau Auto Reply, Anda cukup menyisipkan variabel {sapaan} dan {nama}. Sistem akan otomatis merubah variabel tersebut dengan nama masing-masing penerima saat pesan terkirim.")
    }
];

const activeFaq = ref(null);
const toggleFaq = (index) => {
    activeFaq.value = activeFaq.value === index ? null : index;
};

JS;

if (strpos($content, 'const faqs = [') === false) {
    $content = str_replace('onMounted(() => {', $scriptLogic . "\n" . 'onMounted(() => {', $content);
}

// 3. Append CSS hover effect
$cssLogic = <<<CSS
.faq-item:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
CSS;

if (strpos($content, '.faq-item:hover') === false) {
    $content = str_replace('</style>', $cssLogic . "\n</style>", $content);
}

file_put_contents($file, $content);
echo "FAQ Section injected successfully.\n";
