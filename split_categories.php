DB::table('inventory_categories')->where('id', 6)->update(['name' => 'Makanan']);
$minumanId = DB::table('inventory_categories')->insertGetId([
    'user_id' => 26,
    'name' => 'Minuman',
    'created_at' => now(),
    'updated_at' => now()
]);
DB::table('inventory_products')->whereIn('id', [18, 19, 23, 24, 25])->update(['category_id' => $minumanId]);

echo "Categories separated successfully.\n";
