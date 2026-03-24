<?php

declare(strict_types=1);

/**
 * Admin panel UI language system.
 * Preference stored in $_SESSION['admin_ui_lang']. Default: 'az'.
 * Usage: aui('key')  →  translated string
 */

$_ADMIN_UI_STRINGS = [

    'az' => [
        // Topbar
        'sign_out'          => 'Çıxış',
        'toggle_menu'       => 'Menyu',

        // Sidebar sections
        'nav_catalog'       => 'Katalog',
        'nav_storefront'    => 'Mağaza',
        'nav_blog'          => 'Bloq',
        'nav_site'          => 'Sayt',

        // Sidebar links
        'nav_dashboard'     => 'Məlumat Paneli',
        'nav_products'      => 'Məhsullar',
        'nav_add_product'   => 'Məhsul əlavə et',
        'nav_categories'    => 'Kateqoriyalar',
        'nav_banners'       => 'Banner Slaydları',
        'nav_media'         => 'Media Kitabxanası',
        'nav_posts'         => 'Yazılar',
        'nav_add_post'      => 'Yazı əlavə et',
        'nav_blog_cats'     => 'Bloq Kateqoriyaları',
        'nav_comments'      => 'Şərhlər',
        'nav_team'          => 'Komanda',
        'nav_settings'      => 'Parametrlər',
        'nav_password'      => 'Şifrəni dəyiş',
    ],

    'en' => [
        // Topbar
        'sign_out'          => 'Sign out',
        'toggle_menu'       => 'Menu',

        // Sidebar sections
        'nav_catalog'       => 'Catalog',
        'nav_storefront'    => 'Storefront',
        'nav_blog'          => 'Blog',
        'nav_site'          => 'Site',

        // Sidebar links
        'nav_dashboard'     => 'Dashboard',
        'nav_products'      => 'Products',
        'nav_add_product'   => 'Add Product',
        'nav_categories'    => 'Categories',
        'nav_banners'       => 'Banner Slides',
        'nav_media'         => 'Media Library',
        'nav_posts'         => 'Posts',
        'nav_add_post'      => 'Add Post',
        'nav_blog_cats'     => 'Blog Categories',
        'nav_comments'      => 'Comments',
        'nav_team'          => 'Team',
        'nav_settings'      => 'Settings',
        'nav_password'      => 'Change Password',
    ],
];

/**
 * Returns the current admin UI language code ('az' or 'en').
 */
function admin_ui_lang(): string
{
    $allowed = ['az', 'en'];
    $lang = $_SESSION['admin_ui_lang'] ?? 'az';
    return in_array($lang, $allowed, true) ? $lang : 'az';
}

/**
 * Returns a translated admin UI string for the current language.
 * Falls back to EN, then the key itself.
 */
function aui(string $key): string
{
    global $_ADMIN_UI_STRINGS;
    $lang = admin_ui_lang();
    return $_ADMIN_UI_STRINGS[$lang][$key]
        ?? $_ADMIN_UI_STRINGS['en'][$key]
        ?? $key;
}
