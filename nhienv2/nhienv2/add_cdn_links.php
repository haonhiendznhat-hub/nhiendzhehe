<?php
/**
 * Script để thêm link CDN cho hình ảnh sản phẩm
 * Gắn URL CDN Thế Giới Di Động vào field image_url
 */

$dataFile = __DIR__ . '/data.json';
$data = json_decode(file_get_contents($dataFile), true);

// Mapping sản phẩm với URL CDN gốc
$cdnLinks = [
    1 => 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg', // iPhone 15
    2 => 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumb-600x600.jpg', // Samsung S24
    3 => 'https://cdn.tgdd.vn/Products/Images/42/289694/iphone-14-pro-max-den-thumb-600x600.jpg', // iPhone 14
    4 => 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-xanh-thumb-600x600.jpg', // Z Fold5
    5 => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-pink-thumb-600x600.jpg', // iPhone 13
    11 => 'https://cdn.tgdd.vn/Products/Images/44/231244/macbook-air-m1-2020-gray-600x600.jpg', // MacBook Air
];

$updated = 0;
foreach ($data as &$product) {
    // Giữ lại đường dẫn cục bộ trong image_url
    // Thêm field mới cdn_url cho CDN
    
    if (isset($cdnLinks[$product['id']])) {
        $product['cdn_url'] = $cdnLinks[$product['id']];
        $updated++;
        echo "Updated product {$product['id']}: {$product['name']}\n";
    } else {
        // Nếu không có trong list, có thể để trống hoặc dùng cục bộ
        $product['cdn_url'] = $product['image_url']; // Fallback
    }
}

file_put_contents($dataFile, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "\n✓ Đã thêm $updated link CDN vào data.json\n";
echo "Trường mới: 'cdn_url' chứa link CDN\n";
echo "Trường cũ: 'image_url' vẫn giữ đường dẫn cục bộ\n";
