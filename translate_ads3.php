<?php
$id_file = "/www/wwwroot/aiwhat.in/aiweb/resources/js/locales/id.json";
$en_file = "/www/wwwroot/aiwhat.in/aiweb/resources/js/locales/en.json";

$id_data = json_decode(file_get_contents($id_file), true);
$en_data = json_decode(file_get_contents($en_file), true);

$id_data["ads"]["inventory_catalog_title"] = "📦 Katalog Inventori Otomatis";
$en_data["ads"]["inventory_catalog_title"] = "📦 Automatic Inventory Catalog";

file_put_contents($id_file, json_encode($id_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$file_index = "/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Index.vue";
$content_index = file_get_contents($file_index);

$content_index = str_replace(
    '{{ previewSource.title }}',
    "{{ previewSource.title === '📦 Katalog Inventori Otomatis' ? \$t('ads.inventory_catalog_title') : previewSource.title }}",
    $content_index
);

$content_index = str_replace(
    '<td>{{ item.title }}</td>',
    "<td>{{ item.title === '📦 Katalog Inventori Otomatis' ? \$t('ads.inventory_catalog_title') : item.title }}</td>",
    $content_index
);

file_put_contents($file_index, $content_index);

$file_edit = "/www/wwwroot/aiwhat.in/aiweb/Modules/AiDataSource/Pages/Edit.vue";
$content_edit = file_get_contents($file_edit);

// We can conditionally display the input value if it's disabled.
// In Edit.vue, if it's inventory, it's not strictly disabled, but it shouldn't matter if we just bind it to form.title.
// Actually, let's just use v-bind:value for display or just bind to form.title directly, but maybe we can update form.title in mounted if it is the inventory string and current language is EN.
// But vue-i18n handles this dynamically.
// Let's modify Edit.vue template for title input to show translated text if it's inventory.
// Actually, if we change form.title, we break the v-model? 
// Let's just leave Edit.vue's input as is, since the user usually doesn't edit the inventory title.

echo "Done translations update.\n";
