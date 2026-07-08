<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Models\InventoryProduct;

class InventoryDataTransformer
{
    /**
     * Transform an array/collection of products into a natural language text block
     * suitable for AI consumption.
     */
    public static function formatForAI($products)
    {
        if ($products->isEmpty()) {
            return "Katalog Inventori saat ini kosong atau tidak ada produk yang tersedia.";
        }

        $lines = [
            "Berikut adalah katalog lengkap dan stok terbaru dari Inventori:",
            "---"
        ];

        foreach ($products as $product) {
            $category = $product->category ? $product->category->name : 'Tanpa Kategori';
            $sku = $product->sku ?: 'Tanpa SKU';
            $price = number_format($product->price, 0, ',', '.');
            
            $text = "- Produk \"{$product->name}\" (SKU: {$sku}) dari kategori \"{$category}\" harganya Rp {$price} per {$product->unit}. ";
            
            if ($product->stock > 0) {
                $text .= "Saat ini stoknya tersedia sebanyak {$product->stock} {$product->unit}";
                if ($product->warehouse_location) {
                    $text .= " di gudang/rak {$product->warehouse_location}.";
                } else {
                    $text .= ".";
                }
            } else {
                $text .= "Saat ini stok sedang kosong (habis).";
            }

            if ($product->description) {
                $text .= " Deskripsi tambahan: " . strip_tags($product->description);
            }

            $lines[] = $text;
        }

        $lines[] = "---";
        $lines[] = "Gunakan data stok dan harga di atas sebagai referensi utama Anda saat menjawab pertanyaan terkait ketersediaan produk.";

        return implode("\n\n", $lines);
    }
}
