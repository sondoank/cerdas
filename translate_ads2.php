<?php
$id_file = "/www/wwwroot/aiwhat.in/aiweb/resources/js/locales/id.json";
$en_file = "/www/wwwroot/aiwhat.in/aiweb/resources/js/locales/en.json";

$id_data = json_decode(file_get_contents($id_file), true);
$en_data = json_decode(file_get_contents($en_file), true);

$id_data["ads"]["btn_save_changes"] = "Simpan Perubahan";
$en_data["ads"]["btn_save_changes"] = "Save Changes";

$id_data["ads"]["current_file"] = "File Data Saat Ini";
$en_data["ads"]["current_file"] = "Current Data File";

$id_data["ads"]["file_uploaded"] = "File sudah diupload";
$en_data["ads"]["file_uploaded"] = "File is already uploaded";

$id_data["ads"]["no_file"] = "Belum ada file";
$en_data["ads"]["no_file"] = "No file";

$id_data["ads"]["upload_new_file"] = "Upload File Data Baru (Opsional)";
$en_data["ads"]["upload_new_file"] = "Upload New Data File (Optional)";

$id_data["ads"]["upload_new_file_help"] = "Upload file baru jika ingin mengganti data. Max 10MB";
$en_data["ads"]["upload_new_file_help"] = "Upload a new file if you want to replace the data. Max 10MB";

$id_data["ads"]["inventory_managed"] = "Data dikelola otomatis oleh modul Inventory";
$en_data["ads"]["inventory_managed"] = "Data is automatically managed by Inventory module";

$id_data["ads"]["inventory_managed_desc"] = "Isi data untuk sumber AI ini dikendalikan penuh secara otomatis oleh sistem Inventori. Anda tidak perlu mengupload file apapun.";
$en_data["ads"]["inventory_managed_desc"] = "Data content for this AI source is fully controlled automatically by the Inventory system. You do not need to upload any files.";

$id_data["ads"]["go_to_inventory"] = "Pergi ke Inventori";
$en_data["ads"]["go_to_inventory"] = "Go to Inventory";

$id_data["ads"]["template_format_title"] = "Contoh Format Excel (Template Data)";
$en_data["ads"]["template_format_title"] = "Excel Format Example (Data Template)";

$id_data["ads"]["template_format_desc"] = "Gunakan baris pertama sebagai Header. File yang didukung adalah <code>.xlsx</code> (Excel) atau <code>.csv</code>.";
$en_data["ads"]["template_format_desc"] = "Use the first row as the Header. Supported files are <code>.xlsx</code> (Excel) or <code>.csv</code>.";

$id_data["ads"]["example_1_title"] = "Contoh 1: Stok Produk / Jualan";
$en_data["ads"]["example_1_title"] = "Example 1: Product Stock / Sales";

$id_data["ads"]["col_product"] = "Nama Produk";
$en_data["ads"]["col_product"] = "Product Name";

$id_data["ads"]["col_stock"] = "Stok";
$en_data["ads"]["col_stock"] = "Stock";

$id_data["ads"]["col_price"] = "Harga";
$en_data["ads"]["col_price"] = "Price";

$id_data["ads"]["col_desc"] = "Deskripsi";
$en_data["ads"]["col_desc"] = "Description";

$id_data["ads"]["ex_shoe"] = "Sepatu Lari X";
$en_data["ads"]["ex_shoe"] = "Running Shoe X";

$id_data["ads"]["ex_shoe_desc"] = "Warna Hitam, 40-44";
$en_data["ads"]["ex_shoe_desc"] = "Black, 40-44";

$id_data["ads"]["ex_shirt"] = "Kaos Polo";
$en_data["ads"]["ex_shirt"] = "Polo Shirt";

$id_data["ads"]["ex_shirt_desc"] = "Bahan Adem, M/L/XL";
$en_data["ads"]["ex_shirt_desc"] = "Cool fabric, M/L/XL";

$id_data["ads"]["example_1_note"] = "* Anda bisa menambahkan kolom lain seperti 'Warna', 'Ukuran', dll";
$en_data["ads"]["example_1_note"] = "* You can add other columns like 'Color', 'Size', etc.";

$id_data["ads"]["example_2_title"] = "Contoh 2: FAQ / Informasi Umum";
$en_data["ads"]["example_2_title"] = "Example 2: FAQ / General Information";

$id_data["ads"]["col_topic"] = "Topik / Pertanyaan";
$en_data["ads"]["col_topic"] = "Topic / Question";

$id_data["ads"]["col_answer"] = "Jawaban / Keterangan Detail";
$en_data["ads"]["col_answer"] = "Answer / Detailed Description";

$id_data["ads"]["ex_location"] = "Lokasi Toko";
$en_data["ads"]["ex_location"] = "Store Location";

$id_data["ads"]["ex_location_desc"] = "Jl. Sudirman No. 123, Jakarta Selatan";
$en_data["ads"]["ex_location_desc"] = "123 Sudirman St., South Jakarta";

$id_data["ads"]["ex_hours"] = "Jam Buka";
$en_data["ads"]["ex_hours"] = "Opening Hours";

$id_data["ads"]["ex_hours_desc"] = "Setiap hari, 09:00 - 21:00 WIB";
$en_data["ads"]["ex_hours_desc"] = "Every day, 09:00 - 21:00";

$id_data["ads"]["example_2_note"] = "* Sangat cocok untuk memberikan informasi kebijakan toko kepada AI";
$en_data["ads"]["example_2_note"] = "* Great for providing store policy information to the AI";

$id_data["ads"]["cost_info_title"] = "Informasi & Estimasi Biaya AI";
$en_data["ads"]["cost_info_title"] = "AI Cost Information & Estimation";

$id_data["ads"]["cost_comp_title"] = "1. Komponen Biaya";
$en_data["ads"]["cost_comp_title"] = "1. Cost Components";

$id_data["ads"]["cost_comp_desc"] = "Dalam sistem ADS (Ai Data Source), biaya dihitung berdasarkan penggunaan \"Token\" (estimasi 1 kata = 1.3 token).";
$en_data["ads"]["cost_comp_desc"] = "In the ADS (AI Data Source) system, cost is calculated based on \"Token\" usage (approx. 1 word = 1.3 tokens).";

$id_data["ads"]["cost_user_input"] = "<strong>Input User:</strong> Pertanyaan yang diketik pelanggan.";
$en_data["ads"]["cost_user_input"] = "<strong>User Input:</strong> Questions typed by customers.";

$id_data["ads"]["cost_rag"] = "<strong>Suntikan Data (RAG):</strong> Sistem secara otomatis menyuntikkan potongan data Excel Anda yang relevan ke dalam otak AI.";
$en_data["ads"]["cost_rag"] = "<strong>Data Injection (RAG):</strong> The system automatically injects relevant pieces of your Excel data into the AI's brain.";

$id_data["ads"]["cost_output"] = "<strong>Output AI:</strong> Jawaban yang dihasilkan oleh AI untuk dikirim ke pelanggan.";
$en_data["ads"]["cost_output"] = "<strong>AI Output:</strong> The answer generated by AI to be sent to customers.";

$id_data["ads"]["cost_est_title"] = "2. Estimasi Penggunaan per Chat";
$en_data["ads"]["cost_est_title"] = "2. Usage Estimation per Chat";

$id_data["ads"]["cost_est_desc"] = "Rata-rata 1x Chat tanya jawab produk menghabiskan sekitar <strong>150 - 400 token</strong>, tergantung seberapa panjang data produk yang disuntikkan.";
$en_data["ads"]["cost_est_desc"] = "On average, 1 product Q&A chat consumes around <strong>150 - 400 tokens</strong>, depending on how long the injected product data is.";

$id_data["ads"]["cost_calc_title"] = "Ilustrasi Perhitungan:";
$en_data["ads"]["cost_calc_title"] = "Calculation Illustration:";

$id_data["ads"]["cost_calc_1"] = "Jika harga model AI adalah Rp 5,- per 1000 token";
$en_data["ads"]["cost_calc_1"] = "If the AI model price is Rp 5,- per 1000 tokens";

$id_data["ads"]["cost_calc_2"] = "Maka biaya per 1 kali pelanggan bertanya produk = <strong>± Rp 1 sampai Rp 2</strong> saja.";
$en_data["ads"]["cost_calc_2"] = "Then the cost per 1 customer product question = <strong>approx. Rp 1 to Rp 2</strong> only.";

$id_data["ads"]["cost_tips"] = "Sistem telah dirancang pintar untuk hanya menyuntikkan (inject) produk yang dicari saja, tidak seluruh file dibaca sekaligus, sehingga biaya akan sangat hemat.";
$en_data["ads"]["cost_tips"] = "The system has been intelligently designed to only inject the searched products, not reading the whole file at once, making it very cost-effective.";

file_put_contents($id_file, json_encode($id_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$file = "/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Edit.vue";
$content = file_get_contents($file);

$replacements = [
    '{{ $t("ads.btn_save") }} Perubahan' => '{{ $t("ads.btn_save_changes") }}',
    'File Data Saat Ini</label>' => '{{ $t("ads.current_file") }}</label>',
    'File sudah diupload' => '{{ $t("ads.file_uploaded") }}',
    'Belum ada file' => '{{ $t("ads.no_file") }}',
    'Upload File Data Baru (Opsional)</label>' => '{{ $t("ads.upload_new_file") }}</label>',
    'Upload file baru jika ingin mengganti data. Max 10MB</small>' => '{{ $t("ads.upload_new_file_help") }}</small>',
    'Data dikelola otomatis oleh modul Inventory</h5>' => '{{ $t("ads.inventory_managed") }}</h5>',
    'Isi data untuk sumber AI ini dikendalikan penuh secara otomatis oleh sistem Inventori. Anda tidak perlu mengupload file apapun.' => '{{ $t("ads.inventory_managed_desc") }}',
    'Pergi ke Inventori' => '{{ $t("ads.go_to_inventory") }}',
    'Contoh Format Excel (Template Data)</h5>' => '{{ $t("ads.template_format_title") }}</h5>',
    'Gunakan baris pertama sebagai Header. File yang didukung adalah <code>.xlsx</code> (Excel) atau <code>.csv</code>.</p>' => '<span v-html="$t(\'ads.template_format_desc\')"></span></p>',
    'Contoh 1: Stok Produk / Jualan</div>' => '{{ $t("ads.example_1_title") }}</div>',
    '<th>Nama Produk</th>' => '<th>{{ $t("ads.col_product") }}</th>',
    '<th>Stok</th>' => '<th>{{ $t("ads.col_stock") }}</th>',
    '<th>Harga</th>' => '<th>{{ $t("ads.col_price") }}</th>',
    '<th>Deskripsi</th>' => '<th>{{ $t("ads.col_desc") }}</th>',
    '<td class="fw-bold">Sepatu Lari X</td>' => '<td class="fw-bold">{{ $t("ads.ex_shoe") }}</td>',
    '<td>Warna Hitam, 40-44</td>' => '<td>{{ $t("ads.ex_shoe_desc") }}</td>',
    '<td class="fw-bold">Kaos Polo</td>' => '<td class="fw-bold">{{ $t("ads.ex_shirt") }}</td>',
    '<td>Bahan Adem, M/L/XL</td>' => '<td>{{ $t("ads.ex_shirt_desc") }}</td>',
    '* Anda bisa menambahkan kolom lain seperti \'Warna\', \'Ukuran\', dll</small>' => '{{ $t("ads.example_1_note") }}</small>',
    'Contoh 2: FAQ / Informasi Umum</div>' => '{{ $t("ads.example_2_title") }}</div>',
    '<th>Topik / Pertanyaan</th>' => '<th>{{ $t("ads.col_topic") }}</th>',
    '<th>Jawaban / Keterangan Detail</th>' => '<th>{{ $t("ads.col_answer") }}</th>',
    '<td class="fw-bold">Lokasi Toko</td>' => '<td class="fw-bold">{{ $t("ads.ex_location") }}</td>',
    '<td>Jl. Sudirman No. 123, Jakarta Selatan</td>' => '<td>{{ $t("ads.ex_location_desc") }}</td>',
    '<td class="fw-bold">Jam Buka</td>' => '<td class="fw-bold">{{ $t("ads.ex_hours") }}</td>',
    '<td>Setiap hari, 09:00 - 21:00 WIB</td>' => '<td>{{ $t("ads.ex_hours_desc") }}</td>',
    '* Sangat cocok untuk memberikan informasi kebijakan toko kepada AI</small>' => '{{ $t("ads.example_2_note") }}</small>',
    'Informasi & Estimasi Biaya AI</h5>' => '{{ $t("ads.cost_info_title") }}</h5>',
    '1. Komponen Biaya</h6>' => '{{ $t("ads.cost_comp_title") }}</h6>',
    'Dalam sistem ADS (Ai Data Source), biaya dihitung berdasarkan penggunaan "Token" (estimasi 1 kata = 1.3 token).</p>' => '{{ $t("ads.cost_comp_desc") }}</p>',
    '<strong>Input User:</strong> Pertanyaan yang diketik pelanggan.</li>' => '<span v-html="$t(\'ads.cost_user_input\')"></span></li>',
    '<strong>Suntikan Data (RAG):</strong> Sistem secara otomatis menyuntikkan potongan data Excel Anda yang relevan ke dalam otak AI.</li>' => '<span v-html="$t(\'ads.cost_rag\')"></span></li>',
    '<strong>Output AI:</strong> Jawaban yang dihasilkan oleh AI untuk dikirim ke pelanggan.</li>' => '<span v-html="$t(\'ads.cost_output\')"></span></li>',
    '2. Estimasi Penggunaan per Chat</h6>' => '{{ $t("ads.cost_est_title") }}</h6>',
    'Rata-rata 1x Chat tanya jawab produk menghabiskan sekitar <strong>150 - 400 token</strong>, tergantung seberapa panjang data produk yang disuntikkan.</p>' => '<span v-html="$t(\'ads.cost_est_desc\')"></span></p>',
    'Ilustrasi Perhitungan:</div>' => '{{ $t("ads.cost_calc_title") }}</div>',
    'Jika harga model AI adalah Rp 5,- per 1000 token</li>' => '{{ $t("ads.cost_calc_1") }}</li>',
    'Maka biaya per 1 kali pelanggan bertanya produk = <strong>± Rp 1 sampai Rp 2</strong> saja.</li>' => '<span v-html="$t(\'ads.cost_calc_2\')"></span></li>',
    'Sistem telah dirancang pintar untuk hanya menyuntikkan (inject) produk yang dicari saja, tidak seluruh file dibaca sekaligus, sehingga biaya akan sangat hemat.</small>' => '{{ $t("ads.cost_tips") }}</small>'
];

foreach ($replacements as $search => $replace) {
    $content = str_replace($search, $replace, $content);
}
file_put_contents($file, $content);

// Also need to check if there are missed items in Create.vue? Create.vue has rules, but maybe the Cost Estimation Info Card is missing in the replacements for Create.vue?
// I see Cost Estimation Info Card wasn't mentioned in Create.vue previously. Let's just do it for Create.vue too just in case.
$file_create = "/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Create.vue";
$content_create = file_get_contents($file_create);
foreach ($replacements as $search => $replace) {
    $content_create = str_replace($search, $replace, $content_create);
}
file_put_contents($file_create, $content_create);

echo "Done translations update.\n";
