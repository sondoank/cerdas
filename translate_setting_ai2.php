<?php
$files = [
    "/www/wwwroot/aiwhat.in/aiweb/Modules/SettingAi/Pages/Index.vue",
    "/www/wwwroot/aiwhat.in/aiweb/Modules/SettingAi/Pages/Create.vue",
    "/www/wwwroot/aiwhat.in/aiweb/Modules/SettingAi/Pages/Edit.vue"
];

$replacements_index = [
    '<h5>Setting AI</h5>' => '<h5>{{ $t("setting_ai.title") }}</h5>',
    '<span>Manage API Keys</span>' => '<span>{{ $t("setting_ai.manage_api_keys") }}</span>',
    '<span>Setting AI Baru</span>' => '<span>{{ $t("setting_ai.add_new") }}</span>',
    'title: "No",' => 'title: this.$t("setting_ai.table_no"),',
    'title: "User ID",' => 'title: this.$t("setting_ai.table_user_id"),',
    'title: "Judul",' => 'title: this.$t("setting_ai.table_title"),',
    'title: "Prompt AI",' => 'title: this.$t("setting_ai.table_prompt"),',
    'title: "Action",' => 'title: this.$t("setting_ai.table_action"),',
    'Page {{ currentPage }} of\\n                                            {{ Math.ceil(total / 10) }} (Total\\n                                            {{ total }} records)' => '{{ $t("setting_ai.pagination", { current: currentPage, pages: Math.ceil(total / 10), total: total }) }}',
    'Page {{ currentPage }} of {{ Math.ceil(total / 10) }} (Total {{ total }} records)' => '{{ $t("setting_ai.pagination", { current: currentPage, pages: Math.ceil(total / 10), total: total }) }}',
    'Membangun Kecerdasan AI Kamu' => '{{ $t("setting_ai.tutorial_title") }}',
    'Setting AI adalah tempat kamu memberikan "instruksi kerja" kepada asisten virtualmu. Semakin detail instruksi yang kamu berikan, semakin pintar asisten AI kamu dalam melayani pelanggan.</p>' => '{{ $t("setting_ai.tutorial_desc") }}</p>',
    '1. Berikan Nama (Judul)' => '{{ $t("setting_ai.guide_1_title") }}',
    'Gunakan judul yang mudah kamu ingat, misalnya <strong>"CS Toko Hijab"</strong> atau <strong>"Admin Follow Up"</strong>. Nama ini hanya untuk identitas internal kamu.</p>' => '<span v-html="$t(\'setting_ai.guide_1_desc\')"></span></p>',
    '2. Tuliskan "Kepribadian"' => '{{ $t("setting_ai.guide_2_title") }}',
    'Isi <strong>Prompt AI</strong> dengan peran yang kamu inginkan. Contoh: <em>"Kamu adalah CS ramah yang ahli dalam fashion, gunakan bahasa yang sopan dan akhiri setiap pesan dengan ajakan membeli."</em></p>' => '<span v-html="$t(\'setting_ai.guide_2_desc\')"></span></p>',
    '3. Aturan Main' => '{{ $t("setting_ai.guide_3_title") }}',
    'Kamu juga bisa memberikan larangan di sini, misalnya: <em>"Jangan pernah memberikan nomor rekening selain atas nama Toko ABC"</em> atau <em>"Jangan menjawab pertanyaan di luar topik produk."</em></p>' => '<span v-html="$t(\'setting_ai.guide_3_desc\')"></span></p>',
    '<strong>Tips Pro:</strong> Gunakan variabel pengetahuan tambahan dengan mengaktifkan <strong>AI Data Source (ADS)</strong>. AI kamu akan secara otomatis membaca katalog produk kamu tanpa perlu kamu tulis manual satu per satu di kolom prompt ini!' => '<span v-html="$t(\'setting_ai.pro_tips\')"></span>',
    'title: "Apakah Anda yakin?",' => 'title: this.$t("setting_ai.delete_confirm_title"),',
    'text: "Anda tidak akan dapat mengembalikan ini!",' => 'text: this.$t("setting_ai.delete_confirm_desc"),',
    'confirmButtonText: "Ya, hapus!",' => 'confirmButtonText: this.$t("setting_ai.btn_delete_confirm"),',
    '"Deleted!",' => 'this.$t("setting_ai.delete_success_title"),',
    '"Produk berhasil dihapus.",' => 'this.$t("setting_ai.delete_success_desc"),'
];

$replacements_form = [
    '<h5>Tambah Setting AiWhat</h5>' => '<h5>{{ $t("setting_ai.create_title") }}</h5>',
    '<h5>Edit Setting AiWhat</h5>' => '<h5>{{ $t("setting_ai.edit_title") }}</h5>',
    '>Judul Prompt</label>' => '>{{ $t("setting_ai.prompt_title_label") }}</label>',
    'placeholder="Masukkan judul prompt..."' => ':placeholder="$t(\'setting_ai.prompt_title_placeholder\')"',
    'Kembali\\n                                            </button>' => '{{ $t("setting_ai.btn_back") }}\\n                                            </button>',
    'Simpan Setting\\n                                            </button>' => '{{ $t("setting_ai.btn_save") }}\\n                                            </button>',
    'Kembali' => '{{ $t("setting_ai.btn_back") }}',
    'Simpan Setting' => '{{ $t("setting_ai.btn_save") }}',
    'Referensi Buat Instruksi (Opsional)' => '{{ $t("setting_ai.ref_title") }}',
    'Ketik informasi produk/toko Anda di sini (acak tidak apa-apa), lalu klik <b>"Sempurnakan Otomatis"</b> untuk membuat draft instruksi otomatis.</p>' => '<span v-html="$t(\'setting_ai.ref_desc\')"></span></p>',
    'placeholder="Contoh: Nama toko saya Berkah Jaya, jual beras, harga 15rb/kg, ada promo beli 5kg gratis 1, lokasi di Semarang, bisa kirim pakai kurir..."' => ':placeholder="$t(\'setting_ai.ref_placeholder\')"',
    'Sedang Memproses...' => '{{ $t("setting_ai.btn_optimizing") }}',
    'Sempurnakan Otomatis' => '{{ $t("setting_ai.btn_optimize") }}',
    '>Instruksi Bot (Prompt)</label>' => '>{{ $t("setting_ai.prompt_label") }}</label>',
    'Panduan Lengkap Setting "Otak" Bot' => '{{ $t("setting_ai.guide_full_title") }}',
    'Input Referensi</h6>' => '{{ $t("setting_ai.step_1_title") }}</h6>',
    'Ketik informasi produk, jasa, atau aturan toko Anda apa adanya di kotak <strong>"Referensi"</strong>. Tidak perlu rapi, cukup masukkan inti informasinya saja.</p>' => '<span v-html="$t(\'setting_ai.step_1_desc\')"></span></p>',
    'Sempurnakan</h6>' => '{{ $t("setting_ai.step_2_title") }}</h6>',
    'Klik tombol <strong>"Sempurnakan Otomatis"</strong>. AiWhat Engine akan merangkum teks Anda menjadi instruksi yang <strong>Hemat Saldo</strong> namun tetap cerdas dan ramah.</p>' => '<span v-html="$t(\'setting_ai.step_2_desc\')"></span></p>',
    'Review & Simpan</h6>' => '{{ $t("setting_ai.step_3_title") }}</h6>',
    'Hasil racikan sistem akan muncul di kotak <strong>"Instruksi Bot"</strong>. Anda masih bisa mengedit manual jika ada yang kurang. Akhiri dengan klik <strong>"Simpan Setting"</strong>.</p>' => '<span v-html="$t(\'setting_ai.step_3_desc\')"></span></p>',
    'Siap Digunakan</h6>' => '{{ $t("setting_ai.step_4_title") }}</h6>',
    'Setelah disimpan, bot siap digunakan. Jangan lupa untuk menghubungkan Device WhatsApp Anda dengan setting ini di menu "Device".</p>' => '{{ $t("setting_ai.step_4_desc") }}</p>',
    'Tips Menulis Instruksi yang Hemat Saldo:</h6>' => '{{ $t("setting_ai.tips_title") }}</h6>',
    'Gunakan poin-poin (bullet points) agar bot lebih cepat membaca.</li>' => '{{ $t("setting_ai.tips_1") }}</li>',
    'Jangan masukkan data yang tidak relevan (seperti riwayat pribadi admin).</li>' => '{{ $t("setting_ai.tips_2") }}</li>',
    'Fitur <strong>"Sempurnakan Otomatis"</strong> sangat disarankan karena menghasilkan teks yang padat (irit token).</li>' => '<span v-html="$t(\'setting_ai.tips_3\')"></span></li>',
    'Pastikan Nomor Rekening atau Kontak Support tertulis dengan jelas.</li>' => '{{ $t("setting_ai.tips_4") }}</li>',
    'text: "Setting AiWhat berhasil ditambahkan!",' => 'text: this.$t("setting_ai.success_add"),',
    'let errorMessage = "Gagal menambahkan Setting AI.";' => 'let errorMessage = this.$t("setting_ai.failed_add");',
    'text: "Setting AiWhat berhasil diperbarui!",' => 'text: this.$t("setting_ai.success_edit"),',
    'let errorMessage = "Gagal memperbarui Setting AI.";' => 'let errorMessage = this.$t("setting_ai.failed_edit");',
    'text: "Instruksi Anda telah disempurnakan secara otomatis.",' => 'text: this.$t("setting_ai.opt_success_desc"),',
    'title: "Gagal Merapikan",' => 'title: this.$t("setting_ai.opt_failed_title"),',
    "text: error.response?.data?.error || 'Terjadi kesalahan sistem saat merapikan teks.'" => "text: error.response?.data?.error || this.\$t('setting_ai.opt_failed_desc')"
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        if (strpos($file, 'Index.vue') !== false) {
            foreach ($replacements_index as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
        } else {
            foreach ($replacements_form as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
        }
        
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    }
}
?>
