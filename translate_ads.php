<?php

$files = [
    '/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Index.vue',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Create.vue',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Edit.vue'
];

$replacementsIndex = [
    '<h5>AI Data Source (ADS)</h5>' => '<h5>{{ $t("ads.module_name") }}</h5>',
    '<span>Tambah Data Source</span>' => '<span>{{ $t("ads.add_data_source") }}</span>',
    '<th>No</th>' => '<th>{{ $t("ads.table_no") }}</th>',
    '<th>Judul</th>' => '<th>{{ $t("ads.table_title") }}</th>',
    '<th>File Data</th>' => '<th>{{ $t("ads.table_file_data") }}</th>',
    '<th>Status</th>' => '<th>{{ $t("ads.table_status") }}</th>',
    '<th>Aksi</th>' => '<th>{{ $t("ads.table_action") }}</th>',
    '>\\n                                                    Google Sheets</span' => '>\\n                                                    {{ $t("ads.badge_gsheet") }}</span',
    '>\\n                                                    Excel/CSV</span' => '>\\n                                                    {{ $t("ads.badge_excel") }}</span',
    '>Tidak Ada</span' => '>{{ $t("ads.badge_none") }}</span',
    '> Auto-Sync Inventori' => '> {{ $t("ads.badge_inventory") }}',
    '>Aktif</span' => '>{{ $t("ads.badge_active") }}</span',
    '>Nonaktif</span' => '>{{ $t("ads.badge_inactive") }}</span',
    'title="Lihat Data"' => ':title="$t(\'ads.btn_view\')"',
    'Belum ada data' => '{{ $t("ads.empty_data") }}',
    'Mengenal Otak Tambahan (ADS)' => '{{ $t("ads.intro_title") }}',
    'Berikan asisten AI kamu pengetahuan yang mendalam tentang bisnismu' => '{{ $t("ads.intro_subtitle") }}',
    'AI Data Source (ADS) adalah basis data atau "perpustakaan pribadi" yang akan dipelajari oleh asisten AI kamu. Dengan fitur ini, kamu tidak perlu menuliskan ribuan daftar harga di kolom prompt AI. Cukup upload filenya di sini!</p>' => '{{ $t("ads.intro_desc") }}</p>',
    '<h6 class="fw-bold mb-0">Apa Fungsinya?</h6>' => '<h6 class="fw-bold mb-0">{{ $t("ads.step_1_title") }}</h6>',
    'Semua data produk, harga, stok, dan FAQ yang kamu masukkan di sini akan menjadi pengetahuan AI. AI akan menjawab chat sesuai dengan isi data ini secara akurat.' => '{{ $t("ads.step_1_desc") }}',
    '<h6 class="fw-bold mb-0">Pilihan Data</h6>' => '<h6 class="fw-bold mb-0">{{ $t("ads.step_2_title") }}</h6>',
    'Kamu bisa mengupload file <strong>Excel/CSV</strong>, menggunakan <strong>Google Sheets</strong>, atau mensinkronkan otomatis dari <strong>Katalog Inventori</strong>.' => '<span v-html="$t(\'ads.step_2_desc\')"></span>',
    '<h6 class="fw-bold mb-0">Cara Aktifkan</h6>' => '<h6 class="fw-bold mb-0">{{ $t("ads.step_3_title") }}</h6>',
    'Setelah data diupload, pastikan statusnya <strong>AKTIF</strong>. AI akan secara otomatis menggabungkan pengetahuan ini dengan instruksi yang ada di menu <em>Setting AI</em>.' => '<span v-html="$t(\'ads.step_3_desc\')"></span>',
    '<h6 class="fw-bold mb-0">Cek Pengetahuan</h6>' => '<h6 class="fw-bold mb-0">{{ $t("ads.step_4_title") }}</h6>',
    'Gunakan ikon <strong>Preview (<i class="fa fa-eye"></i>)</strong> untuk melihat apa saja data yang saat ini "dihafal" oleh asisten AI kamu. Pastikan datanya sudah muncul di sana.' => '<span v-html="$t(\'ads.step_4_desc\')"></span>',
    '<strong>Catatan Penting:</strong> Gunakan format kolom yang jelas di file data kamu (misal: Nama Produk, Harga, Deskripsi) agar AI tidak bingung saat membaca informasi.' => '<span v-html="$t(\'ads.note_important\')"></span>',
    'Preview Data: {{ previewSource.title }}' => '{{ $t("ads.preview_title") }}: {{ previewSource.title }}',
    'placeholder="Cari data produk..."' => ':placeholder="$t(\'ads.search_placeholder\')"',
    'Data tidak ditemukan dengan kata kunci "{{ searchQuery }}"</p>' => '{{ $t("ads.not_found", { query: searchQuery }) }}</p>',
    'Data belum tersinkronasi atau kosong.</p>' => '{{ $t("ads.empty_preview") }}</p>',
    'Menampilkan <strong>{{ filteredRows.length }}</strong> baris data.' => '{{ $t("ads.showing_rows", { count: filteredRows.length }) }}',
    '>Tutup</button>' => '>{{ $t("ads.btn_close") }}</button>',
    'Apakah Anda yakin?' => '{{ $t("ads.delete_confirm_title") }}',
    'Data ini akan dihapus permanen!' => '{{ $t("ads.delete_confirm_text") }}',
    'Ya, Hapus!' => '{{ $t("ads.delete_confirm_btn") }}',
    'Batal' => '{{ $t("ads.delete_cancel_btn") }}',
    '"Terhapus!"' => 'this.$t("ads.deleted_title")',
    '"Data berhasil dihapus."' => 'this.$t("ads.deleted_text")'
];

$replacementsForm = [
    'Kembali' => '{{ $t("ads.btn_back") }}',
    'Simpan' => '{{ $t("ads.btn_save") }}',
    'Judul / Nama Data Source' => '{{ $t("ads.title_label") }}',
    'placeholder="Contoh: Data Toko Baju Muslimah"' => ':placeholder="$t(\'ads.title_placeholder\')"',
    'Business Context (Informasi Bisnis)' => '{{ $t("ads.business_context_label") }}',
    'placeholder="Jam operasional: 09:00 - 17:00. Alamat: Jl. Contoh No. 1..."' => ':placeholder="$t(\'ads.business_context_placeholder\')"',
    'Informasi statis tentang bisnis Anda (jam buka, alamat, kebijakan pengembalian, dll).' => '{{ $t("ads.business_context_help") }}',
    '<label>Tipe Sumber Data</label>' => '<label>{{ $t("ads.source_type_label") }}</label>',
    'Upload File (Excel/CSV)</label>' => '{{ $t("ads.type_file") }}</label>',
    'Link Google Sheets (Live Sync)</label>' => '{{ $t("ads.type_gsheet") }}</label>',
    '<i class="fa fa-box me-1"></i> Katalog Inventori (Otomatis)' => '<i class="fa fa-box me-1"></i> {{ $t("ads.type_inventory") }}',
    '>Upload File Data (Excel/CSV)</label>' => '>{{ $t("ads.file_label") }}</label>',
    'Upload file Excel berisi data produk/stok.\\n                                        Max 10MB</small' => '{{ $t("ads.file_help") }}</small',
    'Download Template Excel Contoh' => '{{ $t("ads.download_template") }}',
    'Link Google Sheets</label>' => '{{ $t("ads.gsheet_label") }}</label>',
    'Buka Google Sheets' => '{{ $t("ads.open_gsheet") }}',
    'Cara Menggunakan Google Sheets:</h6>' => '{{ $t("ads.gsheet_guide_title") }}</h6>',
    'Buka file Google Sheets Anda.</li>' => '{{ $t("ads.gsheet_guide_1") }}</li>',
    'Klik tombol <strong>Bagikan (Share)</strong> di pojok kanan atas.</li>' => '<span v-html="$t(\'ads.gsheet_guide_2\')"></span></li>',
    'Ubah akses dari "Dibatasi" menjadi <strong>"Siapa saja yang memiliki link"</strong> (Viewer/Pengakses Lihat Saja).</li>' => '<span v-html="$t(\'ads.gsheet_guide_3\')"></span></li>',
    'Salin link tersebut dan tempel di kotak atas.</li>' => '{{ $t("ads.gsheet_guide_4") }}</li>',
    '* Perubahan data di Google Sheets akan otomatis terbaca oleh AI dalam 10 menit (Auto-Sync).' => '{{ $t("ads.gsheet_sync_info") }}',
    'Sinkronisasi Inventori Otomatis' => '{{ $t("ads.inventory_title") }}',
    'Dengan memilih tipe ini, AI Data Source akan dihubungkan secara otomatis dengan modul <strong>Inventori</strong>. <br>\\n                                            Setiap perubahan stok, harga, dan penambahan produk di menu Inventori akan langsung diupdate ke sistem AI tanpa perlu Anda melakukan apapun.' => '<span v-html="$t(\'ads.inventory_desc\')"></span>',
    '<label for="is_active">Status</label>' => '<label for="is_active">{{ $t("ads.status_label") }}</label>',
    'Aktifkan Data Source ini' => '{{ $t("ads.activate_datasource") }}',
    'Aturan & Ketentuan Penulisan Data Excel' => '{{ $t("ads.rules_title") }}',
    'Hal yang Diperbolehkan (Fleksibel)</h6>' => '{{ $t("ads.rules_allowed_title") }}</h6>',
    '<strong>Judul Kolom Bebas:</strong> Boleh huruf besar semua (NAMA), kecil (nama), pakai spasi (Nama Produk), atau simbol (Harga Rp).</li>' => '<span v-html="$t(\'ads.rules_allowed_1\')"></span></li>',
    '<strong>Urutan Kolom Bebas:</strong> Tidak harus urutan A, B, C seperti contoh. Kolom Harga boleh di depan atau di belakang.</li>' => '<span v-html="$t(\'ads.rules_allowed_2\')"></span></li>',
    '<strong>Jumlah Kolom Bebas:</strong> Anda bisa menambahkan kolom tambahan sendiri (contoh: Warna, Ukuran, Garansi, Lokasi Rak, dll).</li>' => '<span v-html="$t(\'ads.rules_allowed_3\')"></span></li>',
    '<strong>Bahasa Bebas:</strong> AI mengerti berbagai bahasa, namun disarankan menggunakan bahasa yang konsisten.</li>' => '<span v-html="$t(\'ads.rules_allowed_4\')"></span></li>',
    'Hal yang Harus Dihindari</h6>' => '{{ $t("ads.rules_avoid_title") }}</h6>',
    '<strong>Sheet Pertama:</strong> Pastikan data produk berada di <strong>Sheet paling depan/pertama</strong>. Sistem hanya membaca sheet pertama.</li>' => '<span v-html="$t(\'ads.rules_avoid_1\')"></span></li>',
    '<strong>Baris Pertama:</strong> Harus berisi Judul Kolom (Header). Jangan biarkan baris pertama kosong.</li>' => '<span v-html="$t(\'ads.rules_avoid_2\')"></span></li>',
    '<strong>Baris Kosong:</strong> Jangan ada baris kosong di tengah-tengah data produk karena akan memutus pembacaan AI.</li>' => '<span v-html="$t(\'ads.rules_avoid_3\')"></span></li>',
    '<strong>Merge Cells:</strong> Hindari menggabungkan cell (Merge Cells) karena akan mengacaukan pembacaan kolom oleh sistem.</li>' => '<span v-html="$t(\'ads.rules_avoid_4\')"></span></li>',
    '<strong>Tips:</strong> Semakin detail isi kolom <strong>Deskripsi</strong> atau <strong>Spesifikasi</strong>, maka AI akan semakin pintar dalam menjawab pertanyaan teknis dari pelanggan Anda secara otomatis.</small>' => '<span v-html="$t(\'ads.rules_tips\')"></span></small>',
    'Mulai Cepat dengan ADS' => '{{ $t("ads.quick_start_title") }}',
    'Buat AI Kamu Lebih Pintar</h6>' => '{{ $t("ads.quick_start_1_title") }}</h6>',
    'Semakin detail data yang Kamu berikan di <strong>Business Context</strong> dan file Excel, semakin akurat AI dalam melayani pelanggan Kamu. Bayangkan Kamu sedang melatih admin baru!</p>' => '<span v-html="$t(\'ads.quick_start_1_desc\')"></span></p>',
    'Google Sheets untuk Data Dinamis</h6>' => '{{ $t("ads.quick_start_2_title") }}</h6>',
    'Jika stok barang Kamu sering berubah, gunakan <strong>Google Sheets</strong>. Kamu cukup update di Google Sheets, dan AI akan otomatis tahu stok terbaru tanpa perlu upload ulang.</p>' => '<span v-html="$t(\'ads.quick_start_2_desc\')"></span></p>',
    '"AI Data Source berhasil ditambahkan!"' => 'this.$t("ads.success_add")',
    '"Gagal menambahkan AI Data Source."' => 'this.$t("ads.failed_add")',
    '"AI Data Source berhasil diperbarui!"' => 'this.$t("ads.success_edit")',
    '"Gagal memperbarui AI Data Source."' => 'this.$t("ads.failed_edit")'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        if (strpos($file, 'Index.vue') !== false) {
            foreach ($replacementsIndex as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
        }
        
        if (strpos($file, 'Create.vue') !== false) {
            $content = str_replace('<h5>Tambah AI Data Source</h5>', '<h5>{{ $t("ads.create_data_source") }}</h5>', $content);
            foreach ($replacementsForm as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
        }
        
        if (strpos($file, 'Edit.vue') !== false) {
            $content = str_replace('<h5>Edit AI Data Source</h5>', '<h5>{{ $t("ads.edit_data_source") }}</h5>', $content);
            foreach ($replacementsForm as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
        }
        
        // Fix Swal formatting (Vue methods usually use `this.$t`)
        // The script above already uses `this.$t` in JS blocks.
        
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    }
}
?>
