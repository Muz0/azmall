<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

if (PHP_SAPI !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

$db = app('db');

if (!$db) {
    echo "Database connection is not configured.\n";
    exit(1);
}

// --- Product Categories ---
$categories = [
    ['name_az' => 'Velosipedlər', 'name_ru' => 'Велосипеды', 'name_en' => 'Bicycles', 'slug' => 'velosipedler'],
    ['name_az' => 'Aksessuarlar', 'name_ru' => 'Аксессуары', 'name_en' => 'Accessories', 'slug' => 'aksessuarlar'],
    ['name_az' => 'Ehtiyat hissələri', 'name_ru' => 'Запчасти', 'name_en' => 'Spare Parts', 'slug' => 'ehtiyat-hisseleri'],
    ['name_az' => 'Geyim', 'name_ru' => 'Одежда', 'name_en' => 'Clothing', 'slug' => 'geyim'],
];

echo "Seeding product categories...\n";

$catIds = [];
$catStmt = $db->prepare(
    'INSERT INTO product_categories (name_az, name_ru, name_en, slug, sort_order) VALUES (:name_az, :name_ru, :name_en, :slug, :sort)'
);

foreach ($categories as $i => $cat) {
    try {
        $catStmt->execute([
            ':name_az' => $cat['name_az'],
            ':name_ru' => $cat['name_ru'],
            ':name_en' => $cat['name_en'],
            ':slug' => $cat['slug'],
            ':sort' => $i,
        ]);
        $catIds[$cat['slug']] = (int)$db->lastInsertId();
        echo "  + {$cat['name_az']}\n";
    } catch (\PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            echo "  ~ {$cat['name_az']} (already exists, skipping)\n";
            $stmt = $db->prepare('SELECT id FROM product_categories WHERE slug = :slug');
            $stmt->execute([':slug' => $cat['slug']]);
            $catIds[$cat['slug']] = (int)$stmt->fetchColumn();
        } else {
            throw $e;
        }
    }
}

// --- Products ---
$products = [
    [
        'name_az' => 'Dağ velosipedi Pro X1',
        'name_ru' => 'Горный велосипед Pro X1',
        'name_en' => 'Mountain Bike Pro X1',
        'slug' => 'dag-velosipedi-pro-x1',
        'description_az' => 'Yüksək keyfiyyətli dağ velosipedi. 27.5" təkərlər, alüminium çərçivə, 21 sürət.',
        'description_ru' => 'Горный велосипед высокого качества. Колеса 27.5", алюминиевая рама, 21 скорость.',
        'description_en' => 'High-quality mountain bike. 27.5" wheels, aluminum frame, 21-speed.',
        'price' => 899.00, 'sale_price' => 749.00, 'sku' => 'MTB-PRO-X1', 'brand' => 'ProBike',
        'stock_status' => 'in_stock', 'status' => 'published',
        'cover' => '/azmall/assets/images/products/bike1.jpg',
        'categories' => ['velosipedler'],
        'variants' => [
            ['name_az' => 'S (15")', 'name_ru' => 'S (15")', 'name_en' => 'S (15")', 'sku' => 'MTB-PRO-X1-S', 'stock_status' => 'in_stock'],
            ['name_az' => 'M (17")', 'name_ru' => 'M (17")', 'name_en' => 'M (17")', 'sku' => 'MTB-PRO-X1-M', 'stock_status' => 'in_stock'],
            ['name_az' => 'L (19")', 'name_ru' => 'L (19")', 'name_en' => 'L (19")', 'sku' => 'MTB-PRO-X1-L', 'stock_status' => 'out_of_stock'],
        ],
        'attributes' => [
            ['key_az' => 'Çərçivə', 'key_ru' => 'Рама', 'key_en' => 'Frame', 'value_az' => 'Alüminium 6061', 'value_ru' => 'Алюминий 6061', 'value_en' => 'Aluminum 6061'],
            ['key_az' => 'Təkər ölçüsü', 'key_ru' => 'Размер колес', 'key_en' => 'Wheel Size', 'value_az' => '27.5"', 'value_ru' => '27.5"', 'value_en' => '27.5"'],
            ['key_az' => 'Sürət sayı', 'key_ru' => 'Кол-во скоростей', 'key_en' => 'Speeds', 'value_az' => '21', 'value_ru' => '21', 'value_en' => '21'],
        ],
    ],
    [
        'name_az' => 'Şəhər velosipedi Classic',
        'name_ru' => 'Городской велосипед Classic',
        'name_en' => 'City Bike Classic',
        'slug' => 'seher-velosipedi-classic',
        'description_az' => 'Rahat şəhər velosipedi. Gündəlik istifadə üçün ideal.',
        'description_ru' => 'Удобный городской велосипед. Идеален для ежедневного использования.',
        'description_en' => 'Comfortable city bike. Ideal for daily use.',
        'price' => 499.00, 'sale_price' => null, 'sku' => 'CITY-CLS', 'brand' => 'UrbanRide',
        'stock_status' => 'in_stock', 'status' => 'published',
        'cover' => '/azmall/assets/images/products/bike2.jpg',
        'categories' => ['velosipedler'],
        'variants' => [],
        'attributes' => [
            ['key_az' => 'Çərçivə', 'key_ru' => 'Рама', 'key_en' => 'Frame', 'value_az' => 'Polad', 'value_ru' => 'Сталь', 'value_en' => 'Steel'],
            ['key_az' => 'Təkər ölçüsü', 'key_ru' => 'Размер колес', 'key_en' => 'Wheel Size', 'value_az' => '28"', 'value_ru' => '28"', 'value_en' => '28"'],
        ],
    ],
    [
        'name_az' => 'Velosiped dəbilqəsi SafeRide',
        'name_ru' => 'Велошлем SafeRide',
        'name_en' => 'Bike Helmet SafeRide',
        'slug' => 'velosiped-debilqesi-saferide',
        'description_az' => 'Yüngül və etibarlı velosiped dəbilqəsi. CE sertifikatlı.',
        'description_ru' => 'Легкий и надежный велошлем. Сертификат CE.',
        'description_en' => 'Lightweight and reliable bike helmet. CE certified.',
        'price' => 79.00, 'sale_price' => 59.00, 'sku' => 'HLM-SR', 'brand' => 'SafeRide',
        'stock_status' => 'in_stock', 'status' => 'published',
        'cover' => '/azmall/assets/images/products/helmet1.jpg',
        'categories' => ['aksessuarlar'],
        'variants' => [
            ['name_az' => 'S/M', 'name_ru' => 'S/M', 'name_en' => 'S/M', 'sku' => 'HLM-SR-SM', 'stock_status' => 'in_stock'],
            ['name_az' => 'L/XL', 'name_ru' => 'L/XL', 'name_en' => 'L/XL', 'sku' => 'HLM-SR-LXL', 'stock_status' => 'in_stock'],
        ],
        'attributes' => [
            ['key_az' => 'Material', 'key_ru' => 'Материал', 'key_en' => 'Material', 'value_az' => 'EPS + PC', 'value_ru' => 'EPS + PC', 'value_en' => 'EPS + PC'],
            ['key_az' => 'Çəki', 'key_ru' => 'Вес', 'key_en' => 'Weight', 'value_az' => '280g', 'value_ru' => '280г', 'value_en' => '280g'],
        ],
    ],
    [
        'name_az' => 'Tormoz kolodkaları (cüt)',
        'name_ru' => 'Тормозные колодки (пара)',
        'name_en' => 'Brake Pads (pair)',
        'slug' => 'tormoz-kolodkalari',
        'description_az' => 'Universal velosiped tormoz kolodkaları. V-brake sistemi üçün.',
        'description_ru' => 'Универсальные тормозные колодки для велосипеда. Для системы V-brake.',
        'description_en' => 'Universal bicycle brake pads. For V-brake system.',
        'price' => 15.00, 'sale_price' => null, 'sku' => 'BRK-PAD-V', 'brand' => 'BikeParts',
        'stock_status' => 'in_stock', 'status' => 'published',
        'cover' => '/azmall/assets/images/products/parts1.jpg',
        'categories' => ['ehtiyat-hisseleri'],
        'variants' => [],
        'attributes' => [],
    ],
    [
        'name_az' => 'Velosiped forması (Jersey)',
        'name_ru' => 'Велоформа (Джерси)',
        'name_en' => 'Cycling Jersey',
        'slug' => 'velosiped-formasi-jersey',
        'description_az' => 'Nəfəs alan materialdan hazırlanmış velosiped forması.',
        'description_ru' => 'Велоджерси из дышащего материала.',
        'description_en' => 'Cycling jersey made from breathable material.',
        'price' => 45.00, 'sale_price' => null, 'sku' => 'JRS-001', 'brand' => 'CycleWear',
        'stock_status' => 'in_stock', 'status' => 'draft',
        'cover' => '/azmall/assets/images/products/jersey1.jpg',
        'categories' => ['geyim'],
        'variants' => [
            ['name_az' => 'S', 'name_ru' => 'S', 'name_en' => 'S', 'sku' => 'JRS-001-S', 'stock_status' => 'in_stock'],
            ['name_az' => 'M', 'name_ru' => 'M', 'name_en' => 'M', 'sku' => 'JRS-001-M', 'stock_status' => 'in_stock'],
            ['name_az' => 'L', 'name_ru' => 'L', 'name_en' => 'L', 'sku' => 'JRS-001-L', 'stock_status' => 'in_stock'],
            ['name_az' => 'XL', 'name_ru' => 'XL', 'name_en' => 'XL', 'sku' => 'JRS-001-XL', 'stock_status' => 'out_of_stock'],
        ],
        'attributes' => [
            ['key_az' => 'Material', 'key_ru' => 'Материал', 'key_en' => 'Material', 'value_az' => '100% Polyester', 'value_ru' => '100% Полиэстер', 'value_en' => '100% Polyester'],
        ],
    ],
];

echo "\nSeeding products...\n";

$productStmt = $db->prepare(
    'INSERT INTO products (name_az, name_ru, name_en, slug, description_az, description_ru, description_en,
     price, sale_price, sku, brand, stock_status, status, cover, sort_order)
     VALUES (:name_az, :name_ru, :name_en, :slug, :desc_az, :desc_ru, :desc_en,
     :price, :sale_price, :sku, :brand, :stock_status, :status, :cover, :sort)'
);

$pivotStmt = $db->prepare('INSERT INTO product_category_pivot (product_id, category_id) VALUES (:pid, :cid)');
$variantStmt = $db->prepare(
    'INSERT INTO product_variants (product_id, name_az, name_ru, name_en, sku, stock_status, sort_order)
     VALUES (:pid, :name_az, :name_ru, :name_en, :sku, :stock_status, :sort)'
);
$attrStmt = $db->prepare(
    'INSERT INTO product_attributes (product_id, key_az, key_ru, key_en, value_az, value_ru, value_en, sort_order)
     VALUES (:pid, :key_az, :key_ru, :key_en, :value_az, :value_ru, :value_en, :sort)'
);

foreach ($products as $i => $p) {
    try {
        $productStmt->execute([
            ':name_az' => $p['name_az'], ':name_ru' => $p['name_ru'], ':name_en' => $p['name_en'],
            ':slug' => $p['slug'],
            ':desc_az' => $p['description_az'], ':desc_ru' => $p['description_ru'], ':desc_en' => $p['description_en'],
            ':price' => $p['price'], ':sale_price' => $p['sale_price'],
            ':sku' => $p['sku'], ':brand' => $p['brand'],
            ':stock_status' => $p['stock_status'], ':status' => $p['status'],
            ':cover' => $p['cover'], ':sort' => $i,
        ]);
        $productId = (int)$db->lastInsertId();
        echo "  + {$p['name_az']} (ID: {$productId})\n";

        // Categories
        foreach ($p['categories'] as $catSlug) {
            if (isset($catIds[$catSlug])) {
                $pivotStmt->execute([':pid' => $productId, ':cid' => $catIds[$catSlug]]);
            }
        }

        // Variants
        foreach ($p['variants'] as $vi => $v) {
            $variantStmt->execute([
                ':pid' => $productId,
                ':name_az' => $v['name_az'], ':name_ru' => $v['name_ru'], ':name_en' => $v['name_en'],
                ':sku' => $v['sku'], ':stock_status' => $v['stock_status'], ':sort' => $vi,
            ]);
        }

        // Attributes
        foreach ($p['attributes'] as $ai => $a) {
            $attrStmt->execute([
                ':pid' => $productId,
                ':key_az' => $a['key_az'], ':key_ru' => $a['key_ru'], ':key_en' => $a['key_en'],
                ':value_az' => $a['value_az'], ':value_ru' => $a['value_ru'], ':value_en' => $a['value_en'],
                ':sort' => $ai,
            ]);
        }
    } catch (\PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            echo "  ~ {$p['name_az']} (already exists, skipping)\n";
        } else {
            throw $e;
        }
    }
}

echo "\nSeeding complete!\n";
echo "  Categories: " . count($categories) . "\n";
echo "  Products: " . count($products) . "\n";
