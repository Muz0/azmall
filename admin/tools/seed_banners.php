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

$banners = [
    [
        'subtitle_az'    => 'Daha yaxşı sürüş üçün',
        'subtitle_ru'    => 'Для лучшей езды',
        'subtitle_en'    => 'For A Better Ride',
        'title_az'       => 'Dağ velosiped tap',
        'title_ru'       => 'Найдите горный велосипед',
        'title_en'       => 'Find Your Mountain Bike',
        'description_az' => 'Ən yaxşı velosiped kolleksiyamızı kəşf edin. Keyfiyyət, rahatlıq və sürət bir yerdə.',
        'description_ru' => 'Откройте для себя нашу коллекцию лучших велосипедов. Качество, комфорт и скорость вместе.',
        'description_en' => 'Explore our finest bicycle collection. Quality, comfort and speed — all in one place.',
        'button_url'     => 'shop.php',
        'button_text_az' => 'Mağazaya bax',
        'button_text_ru' => 'В магазин',
        'button_text_en' => 'Shop Now',
        'image_path'     => 'assets/images/banner-bicycle1.png',
        'sort_order'     => 0,
        'is_active'      => 1,
    ],
    [
        'subtitle_az'    => 'Yeni kolleksiya',
        'subtitle_ru'    => 'Новая коллекция',
        'subtitle_en'    => 'New Collection',
        'title_az'       => 'Şəhər velosipedləri',
        'title_ru'       => 'Городские велосипеды',
        'title_en'       => 'City Bikes',
        'description_az' => 'Şəhər küçələrini fəth etmək üçün mükəmməl seçim. Yüngül, davamlı və stylish.',
        'description_ru' => 'Идеальный выбор для покорения городских улиц. Лёгкий, прочный и стильный.',
        'description_en' => 'The perfect choice for conquering city streets. Lightweight, durable and stylish.',
        'button_url'     => 'shop.php',
        'button_text_az' => 'İndi al',
        'button_text_ru' => 'Купить',
        'button_text_en' => 'Buy Now',
        'image_path'     => 'assets/images/banner-bicycle1.png',
        'sort_order'     => 1,
        'is_active'      => 1,
    ],
    [
        'subtitle_az'    => 'Məhdud təklif',
        'subtitle_ru'    => 'Ограниченное предложение',
        'subtitle_en'    => 'Limited Offer',
        'title_az'       => 'Uşaq velosipedləri',
        'title_ru'       => 'Детские велосипеды',
        'title_en'       => 'Kids Bikes',
        'description_az' => 'Uşaqlarınız üçün ən etibarlı və rəngli velosipedlər. Güvənli sürüş, xoşbəxt uşaqlar.',
        'description_ru' => 'Самые надёжные и красочные велосипеды для ваших детей. Безопасная езда, счастливые дети.',
        'description_en' => 'The most reliable and colourful bikes for your kids. Safe riding, happy children.',
        'button_url'     => 'shop.php',
        'button_text_az' => 'Kataloqa bax',
        'button_text_ru' => 'Смотреть каталог',
        'button_text_en' => 'View Catalogue',
        'image_path'     => 'assets/images/banner-bicycle1.png',
        'sort_order'     => 2,
        'is_active'      => 1,
    ],
];

try {
    $count = (int)$db->query('SELECT COUNT(*) FROM banners')->fetchColumn();

    if ($count > 0) {
        echo "Banners table already has {$count} record(s). Skipping seed.\n";
        echo "Delete existing banners first if you want to re-seed.\n";
        exit(0);
    }

    $stmt = $db->prepare('
        INSERT INTO banners
            (subtitle_az, subtitle_ru, subtitle_en,
             title_az, title_ru, title_en,
             description_az, description_ru, description_en,
             button_url, button_text_az, button_text_ru, button_text_en,
             image_path, sort_order, is_active)
        VALUES
            (:subtitle_az, :subtitle_ru, :subtitle_en,
             :title_az, :title_ru, :title_en,
             :description_az, :description_ru, :description_en,
             :button_url, :button_text_az, :button_text_ru, :button_text_en,
             :image_path, :sort_order, :is_active)
    ');

    foreach ($banners as $i => $banner) {
        $stmt->execute(array_combine(
            array_map(fn($k) => ":$k", array_keys($banner)),
            array_values($banner)
        ));
        echo "Created banner " . ($i + 1) . ": \"{$banner['title_en']}\"\n";
    }

    echo "\nDone. " . count($banners) . " banners seeded.\n";
    echo "Visit http://localhost/azmall/ to see the slider.\n";

} catch (Throwable $e) {
    echo "Failed: " . $e->getMessage() . "\n";
    exit(1);
}
