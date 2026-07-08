<?php
$file = 'app/Helpers/MenuHelpers.php';
$content = file_get_contents($file);

// The block to extract
$startMarker = "        // 6. GUDANG & MANUFAKTUR";
$endMarker = "            ];\n        }";
$startPos = strpos($content, $startMarker);

// Find the end of the block
$endPos = strpos($content, $endMarker, $startPos);
$endPos = $endPos + strlen($endMarker) + 1; // including newline

$block = substr($content, $startPos, $endPos - $startPos);

// Modify the block
$block = str_replace('"menuValue" => "Gudang & Manufaktur",', '"menuValue" => "Inventory & Produk",', $block);
$block = str_replace('"icon" => "package",', '"icon" => "package",' . "\n" . '                "icon_color" => "#f59e0b",', $block);

// Remove the block from original content
$content = substr_replace($content, '', $startPos, $endPos - $startPos);

// The insertion point
$insertMarker = "        // 2b. KALKULATOR PINTAR";
$insertPos = strpos($content, $insertMarker);

// Insert the modified block
$newContent = substr_replace($content, $block . "\n", $insertPos, 0);

file_put_contents($file, $newContent);
echo "Moved and modified successfully.";
