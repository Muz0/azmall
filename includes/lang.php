<?php

declare(strict_types=1);

/**
 * Language helper for AZ/RU/EN multilang support.
 *
 * Usage:
 *   require_once __DIR__ . '/includes/lang.php';
 *   echo lang('home');           // "Ana Səhifə" (if current lang is AZ)
 *   echo lang_field('name');     // returns "name_az", "name_ru", or "name_en"
 *   echo current_lang();         // "az", "ru", or "en"
 */

define('SUPPORTED_LANGS', ['az', 'ru', 'en']);
define('DEFAULT_LANG', 'az');

/**
 * Load site settings from DB (cached per request).
 * Requires includes/db.php to be loaded first ($pdo).
 */
function site_settings(): array
{
    static $settings = null;

    if ($settings !== null) {
        return $settings;
    }

    global $pdo;

    if (!$pdo) {
        $settings = [];
        return $settings;
    }

    try {
        $stmt = $pdo->query('SELECT * FROM site_settings WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        $settings = $row ?: [];
    } catch (\Throwable $e) {
        $settings = [];
    }

    return $settings;
}

/**
 * Get a single site setting value.
 */
function site_setting(string $key, string $default = ''): string
{
    $s = site_settings();
    return isset($s[$key]) && $s[$key] !== '' ? (string)$s[$key] : $default;
}

/**
 * Detect and set the current language from ?lang= param or cookie.
 */
function current_lang(): string
{
    static $lang = null;

    if ($lang !== null) {
        return $lang;
    }

    // Priority: URL param > cookie > default
    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_GET['lang'];
        setcookie('lang', $lang, [
            'expires'  => time() + 86400 * 365,
            'path'     => '/',
            'httponly'  => false,
            'samesite'  => 'Lax',
        ]);
    } elseif (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_COOKIE['lang'];
    } else {
        $lang = DEFAULT_LANG;
    }

    return $lang;
}

/**
 * Get the DB column suffix for current language.
 * e.g., lang_field('name') => 'name_az'
 */
function lang_field(string $field): string
{
    return $field . '_' . current_lang();
}

/**
 * UI translations for static text (nav, buttons, labels).
 */
function lang_strings(): array
{
    static $strings = null;

    if ($strings !== null) {
        return $strings;
    }

    $all = [
        'az' => [
            'home'        => 'Ana Səhifə',
            'about'       => 'Haqqımızda',
            'shop'        => 'Mağaza',
            'blog'        => 'Blog',
            'cart'        => 'Səbət',
            'checkout'    => 'Sifariş',
            'contact'     => 'Əlaqə',
            'profile'     => 'Profil',
            'search'      => 'Axtar',
            'categories'  => 'Kateqoriyalar',
            'price'       => 'Qiymət',
            'all'         => 'Hamısı',
            'in_stock'    => 'Stokda var',
            'out_of_stock'=> 'Stokda yoxdur',
            'add_to_cart' => 'Səbətə əlavə et',
            'order_now'   => 'İndi sifariş et',
            'view_cart'   => 'Səbətə bax',
            'total'       => 'Cəmi',
            'name'        => 'Ad',
            'phone'       => 'Telefon',
            'address'     => 'Ünvan',
            'note'        => 'Qeyd',
            'send'        => 'Göndər',
            'products'    => 'Məhsullar',
            'sort'        => 'Sıralama',
            'price_asc'   => 'Artan qiymət',
            'price_desc'  => 'Azalan qiymət',
            'showing'     => 'məhsul göstərilir',
            'availability'=> 'Mövcudluq',
            'all_products'=> 'Bütün məhsullar',
            'brand'       => 'Brend',
            'sku'         => 'Məhsul kodu',
            'description' => 'Təsvir',
            'specs'       => 'Xüsusiyyətlər',
            'currency'    => 'AZN',
            'quantity'    => 'Miqdar',
            'share'       => 'Paylaş',
            'related'     => 'Oxşar məhsullar',
            'no_product'  => 'Məhsul tapılmadı',
            'back_to_shop'=> 'Mağazaya qayıt',
            'back_to_blogs'=> 'Bloglara qayıt',
            'variants'    => 'Variantlar',
            'no_blogs'    => 'Heç bir blog yazısı tapılmadı.',
            'no_blog_post'=> 'Blog yazısı tapılmadı.',
            'recent_blogs'=> 'Son blog yazıları',
            'page_not_found' => 'Səhifə tapılmadı',
            'page_not_found_desc' => 'Axtardığınız səhifə mövcud deyil və ya köçürülüb.',
            'cart_empty'  => 'Səbətiniz boşdur.',
            'image'       => 'Şəkil',
            'cart_total'  => 'Səbət cəmi',
            'clear_cart'  => 'Səbəti təmizlə',
            'apply'       => 'Tətbiq et',
            'newest'      => 'Ən yeni',
            'no_products' => 'Məhsul tapılmadı.',
            'reset_filters'=> 'Filtrləri sıfırla',
            'wa_greeting' => 'Salam! Bu məhsulu sifariş etmək istəyirəm',
            'wa_greeting_contact' => 'Salam, nömrənizi saytdan tapdım',
            'wa_greeting_cart' => 'Salam! Sifariş etmək istəyirəm:',
            'preorder'    => 'Ön sifariş',
            'shop_now'    => 'İndi al',
            'quick_links' => 'Keçidlər',
            'follow_us'   => 'Bizi izlə',
            'copyright'   => 'Bütün hüquqlar qorunur.',
        ],
        'ru' => [
            'home'        => 'Главная',
            'about'       => 'О нас',
            'shop'        => 'Магазин',
            'blog'        => 'Блог',
            'cart'        => 'Корзина',
            'checkout'    => 'Заказ',
            'contact'     => 'Контакты',
            'profile'     => 'Профиль',
            'search'      => 'Поиск',
            'categories'  => 'Категории',
            'price'       => 'Цена',
            'all'         => 'Все',
            'in_stock'    => 'В наличии',
            'out_of_stock'=> 'Нет в наличии',
            'add_to_cart' => 'Добавить в корзину',
            'order_now'   => 'Заказать сейчас',
            'view_cart'   => 'Посмотреть корзину',
            'total'       => 'Итого',
            'name'        => 'Имя',
            'phone'       => 'Телефон',
            'address'     => 'Адрес',
            'note'        => 'Примечание',
            'send'        => 'Отправить',
            'products'    => 'Товары',
            'sort'        => 'Сортировка',
            'price_asc'   => 'Цена по возрастанию',
            'price_desc'  => 'Цена по убыванию',
            'showing'     => 'товаров показано',
            'availability'=> 'Наличие',
            'all_products'=> 'Все товары',
            'brand'       => 'Бренд',
            'sku'         => 'Артикул',
            'description' => 'Описание',
            'specs'       => 'Характеристики',
            'currency'    => 'AZN',
            'quantity'    => 'Количество',
            'share'       => 'Поделиться',
            'related'     => 'Похожие товары',
            'no_product'  => 'Товар не найден',
            'back_to_shop'=> 'Вернуться в магазин',
            'back_to_blogs'=> 'Вернуться к блогам',
            'variants'    => 'Варианты',
            'no_blogs'    => 'Записи в блоге не найдены.',
            'no_blog_post'=> 'Запись в блоге не найдена.',
            'recent_blogs'=> 'Последние записи в блоге',
            'page_not_found' => 'Страница не найдена',
            'page_not_found_desc' => 'Страница, которую вы ищете, не существует или была перемещена.',
            'cart_empty'  => 'Ваша корзина пуста.',
            'image'       => 'Фото',
            'cart_total'  => 'Итого в корзине',
            'clear_cart'  => 'Очистить корзину',
            'apply'       => 'Применить',
            'newest'      => 'Новинки',
            'no_products' => 'Товары не найдены.',
            'reset_filters'=> 'Сбросить фильтры',
            'wa_greeting' => 'Здравствуйте! Хочу заказать',
            'wa_greeting_contact' => 'Здравствуйте, нашел ваш номер на сайте',
            'wa_greeting_cart' => 'Здравствуйте! Хочу заказать:',
            'preorder'    => 'Предзаказ',
            'shop_now'    => 'Купить',
            'quick_links' => 'Навигация',
            'follow_us'   => 'Мы в соцсетях',
            'copyright'   => 'Все права защищены.',
        ],
        'en' => [
            'home'        => 'Home',
            'about'       => 'About',
            'shop'        => 'Shop',
            'blog'        => 'Blog',
            'cart'        => 'Cart',
            'checkout'    => 'Checkout',
            'contact'     => 'Contact',
            'profile'     => 'Profile',
            'search'      => 'Search',
            'categories'  => 'Categories',
            'price'       => 'Price',
            'all'         => 'All',
            'in_stock'    => 'In Stock',
            'out_of_stock'=> 'Out of Stock',
            'add_to_cart' => 'Add to Cart',
            'order_now'   => 'Order Now',
            'view_cart'   => 'View Cart',
            'total'       => 'Total',
            'name'        => 'Name',
            'phone'       => 'Phone',
            'address'     => 'Address',
            'note'        => 'Note',
            'send'        => 'Send',
            'products'    => 'Products',
            'sort'        => 'Sort by',
            'price_asc'   => 'Price: Low to High',
            'price_desc'  => 'Price: High to Low',
            'showing'     => 'products shown',
            'availability'=> 'Availability',
            'all_products'=> 'All products',
            'brand'       => 'Brand',
            'sku'         => 'SKU',
            'description' => 'Description',
            'specs'       => 'Specifications',
            'currency'    => 'AZN',
            'quantity'    => 'Quantity',
            'share'       => 'Share',
            'related'     => 'Related Products',
            'no_product'  => 'Product not found',
            'back_to_shop'=> 'Back to Shop',
            'back_to_blogs'=> 'Back to Blogs',
            'variants'    => 'Variants',
            'no_blogs'    => 'No blog posts found.',
            'no_blog_post'=> 'Blog post not found.',
            'recent_blogs'=> 'Recent Blogs',
            'page_not_found' => 'Page Not Found',
            'page_not_found_desc' => 'The page you are looking for does not exist or has been moved.',
            'cart_empty'  => 'Your cart is empty.',
            'image'       => 'Image',
            'cart_total'  => 'Cart Total',
            'clear_cart'  => 'Clear cart',
            'apply'       => 'Apply',
            'newest'      => 'Newest',
            'no_products' => 'No products found.',
            'reset_filters'=> 'Reset filters',
            'wa_greeting' => 'Hello! I would like to order',
            'wa_greeting_contact' => 'Hello, I found your number on the website',
            'wa_greeting_cart' => 'Hello! I would like to order:',
            'preorder'    => 'Preorder',
            'shop_now'    => 'Shop Now',
            'quick_links' => 'Quick Links',
            'follow_us'   => 'Follow Us',
            'copyright'   => 'All rights reserved.',
        ],
    ];

    $strings = $all[current_lang()] ?? $all[DEFAULT_LANG];

    return $strings;
}

/**
 * Get a translated UI string.
 */
function lang(string $key, string $fallback = ''): string
{
    $strings = lang_strings();

    return $strings[$key] ?? $fallback;
}

/**
 * Build a URL that preserves the current language param.
 */
function lang_url(string $path, ?string $forceLang = null): string
{
    $l = $forceLang ?? current_lang();

    if ($l === DEFAULT_LANG) {
        return $path;
    }

    $separator = str_contains($path, '?') ? '&' : '?';

    return $path . $separator . 'lang=' . $l;
}

/**
 * Generate language switcher links (for use in header).
 * Returns array of ['code' => 'az', 'label' => 'AZ', 'url' => '...', 'active' => bool]
 */
function lang_switcher_links(): array
{
    $current = current_lang();
    $currentUrl = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $query = $_GET;

    $links = [];

    foreach (SUPPORTED_LANGS as $code) {
        $q = $query;
        $q['lang'] = $code;
        $url = $currentUrl . '?' . http_build_query($q);

        $links[] = [
            'code'   => $code,
            'label'  => strtoupper($code),
            'url'    => $url,
            'active' => $code === $current,
        ];
    }

    return $links;
}

/**
 * Get site name suffix for page titles based on current language.
 * Usage: <title><?= page_title($pageTitle) ?></title>
 * Returns: " - Azmall" or custom site name from settings
 */
function site_suffix(): string
{
    global $pdo;
    $siteName = site_setting('site_name', 'Azmall');
    return ' - ' . $siteName;
}

/**
 * Generate full page title with site name.
 * Usage: <title><?= page_title($pageTitle) ?></title>
 */
function page_title(string $title): string
{
    return $title . site_suffix();
}
