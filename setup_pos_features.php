$userId = 26;
$now = now();

$nasiGorengId = DB::table('inventory_products')->where('user_id', $userId)->where('name', 'Nasi Goreng Spesial')->value('id');
$kopiSusuId = DB::table('inventory_products')->where('user_id', $userId)->where('name', 'Es Kopi Susu Gula Aren')->value('id');
$tehManisId = DB::table('inventory_products')->where('user_id', $userId)->where('name', 'Es Teh Manis')->value('id');

DB::table('pos_product_addons')->insert([
    ['product_id' => $kopiSusuId, 'name' => 'Less Sugar', 'price' => 0, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $kopiSusuId, 'name' => 'Extra Es', 'price' => 0, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $kopiSusuId, 'name' => 'Tambah Boba', 'price' => 3000, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $tehManisId, 'name' => 'Less Sugar', 'price' => 0, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $nasiGorengId, 'name' => 'Level Pedas 1', 'price' => 0, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $nasiGorengId, 'name' => 'Level Pedas 5', 'price' => 0, 'created_at' => $now, 'updated_at' => $now],
    ['product_id' => $nasiGorengId, 'name' => 'Ekstra Telur', 'price' => 5000, 'created_at' => $now, 'updated_at' => $now],
]);

$tables = [];
for ($i = 1; $i <= 10; $i++) {
    $tables[] = [
        'user_id' => $userId,
        'name' => 'Meja ' . $i,
        'status' => 'available',
        'created_at' => $now,
        'updated_at' => $now
    ];
}
DB::table('pos_tables')->insert($tables);

DB::table('pos_promotions')->insert([
    'user_id' => $userId,
    'name' => 'Promo Happy Hour',
    'type' => 'buy_x_get_y_different',
    'product_id' => $kopiSusuId,
    'buy_qty' => 1,
    'free_qty' => 1,
    'free_product_id' => $tehManisId,
    'start_date' => null,
    'end_date' => null,
    'is_active' => 1,
    'created_at' => $now,
    'updated_at' => $now
]);

DB::table('pos_settings')->updateOrInsert(
    ['user_id' => $userId],
    [
        'store_name' => 'Toko Kasir',
        'receipt_footer' => 'Terima kasih atas kunjungannya. WiFi: cafe_kencang',
        'tax_percentage' => 11,
        'service_charge_percentage' => 0,
        'updated_at' => $now
    ]
);

echo "POS features setup completed successfully.\n";
