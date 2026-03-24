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

$force = in_array('--force', $argv ?? [], true);

$settings = [
    'site_name'         => 'Azmall',
    'facebook_url'      => 'https://facebook.com/azmall',
    'instagram_url'     => 'https://instagram.com/azmall',
    'twitter_url'       => 'https://x.com/azmall',
    'linkedin_url'      => '',
    'tiktok_url'        => 'https://tiktok.com/@azmall',
    'telegram_url'      => 'https://t.me/azmall',
    'youtube_url'       => 'https://youtube.com/@azmall',
    'whatsapp_phone'    => '994501234567',
    'contact_phone'     => '+994 50 123 45 67',
    'contact_email'     => 'info@azmall.az',
    'contact_address'   => 'Bakı, Azərbaycan',
    'youtube_video_id'  => 'bRkCaokU3tA',
    'google_maps_embed' => '',
    'video_thumbnail'   => 'assets/images/banner-video.png',
    // SEO
    'meta_description'  => 'Bicycle Shop; Sizə uyğun məhsulu tapın; Onlayn alış-veriş mağazası; Tək şəxsiyyət vəsiqəsi ilə kredit',
    'meta_keywords'     => 'Azmall Az, Velosiped, Uşaq arabası, Yolka, Onlayn alış-veriş',
    'og_default_image'  => '',
    'og_site_name'      => 'Azmall.az',
    // Analytics
    'ga4_measurement_id' => '',
    'gtm_container_id'   => '',
    'fb_pixel_id'        => '',
];

try {
    $existing = (int)$db->query('SELECT COUNT(*) FROM site_settings WHERE id = 1')->fetchColumn();

    if ($existing > 0 && !$force) {
        echo "site_settings already has a row. Use --force to overwrite.\n";
        exit(0);
    }

    if ($existing > 0) {
        $sets = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($settings)));
        $stmt = $db->prepare("UPDATE site_settings SET $sets WHERE id = 1");
        $action = 'Overwritten';
    } else {
        $cols = 'id, ' . implode(', ', array_keys($settings));
        $placeholders = '1, ' . implode(', ', array_map(fn($k) => ":$k", array_keys($settings)));
        $stmt = $db->prepare("INSERT INTO site_settings ($cols) VALUES ($placeholders)");
        $action = 'Seeded';
    }

    $stmt->execute(array_combine(
        array_map(fn($k) => ":$k", array_keys($settings)),
        array_values($settings)
    ));

    echo "$action site_settings:\n";
    foreach ($settings as $key => $val) {
        $display = $val !== '' ? $val : '(empty — hidden on frontend)';
        echo "  {$key}: {$display}\n";
    }
    echo "\nDone.\n";

} catch (Throwable $e) {
    echo "Failed: " . $e->getMessage() . "\n";
    exit(1);
}
