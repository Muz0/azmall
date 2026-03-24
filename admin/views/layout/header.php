<?php

use Azmall\Admin\Auth;

$title   = $title   ?? 'Azmall Admin';
$isGuest = $isGuest ?? false;

/** @var Auth|null $auth */
$auth        = app('auth');
$currentUser = $auth?->user();
$uiLang      = admin_ui_lang();

// Highlights the sidebar link whose path matches the current script
$phpSelf = $_SERVER['PHP_SELF'] ?? '';
$navLink = function(string $url, string $key) use ($phpSelf): void {
    $path   = parse_url($url, PHP_URL_PATH) ?? '';
    $active = str_contains($phpSelf, ltrim($path, '/')) ? ' aria-current="page"' : '';
    echo '<a href="' . htmlspecialchars($url) . '"' . $active . '>' . htmlspecialchars(aui($key)) . "</a>\n";
};
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($uiLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Azmall Admin</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(base_url('assets/css/admin.css')) ?>">
    <style>
        .sidebar__section {
            display: block;
            margin: 0.85rem 0 0.3rem;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8;
        }
        .sidebar__nav a[aria-current="page"] {
            background: rgba(255,255,255,0.08);
            color: #000000;
            font-weight: 600;
        }
        /* UI lang switcher */
        .ui-lang-switcher {
            display: flex;
            align-items: center;
            gap: 2px;
            border: 1px solid var(--color-border);
            border-radius: 6px;
            overflow: hidden;
            height: 30px;
        }
        .ui-lang-switcher form { display: contents; }
        .ui-lang-switcher button {
            background: none;
            border: none;
            padding: 0 9px;
            height: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: var(--color-muted);
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            line-height: 1;
        }
        .ui-lang-switcher button:hover { background: var(--color-bg); color: var(--color-text); }
        .ui-lang-switcher button.is-active {
            background: var(--color-primary);
            color: #fff;
        }
        .ui-lang-switcher .lang-sep {
            width: 1px;
            height: 16px;
            background: var(--color-border);
            flex-shrink: 0;
        }
    </style>
</head>
<body class="<?= $isGuest ? 'layout-guest' : 'layout-app' ?>">
<?php if (!$isGuest): ?>
    <header class="topbar">
        <div style="display:flex; align-items:center; gap:0.75rem;">
            <button class="sidebar-toggle" onclick="document.body.classList.toggle('sidebar-open')" aria-label="<?= htmlspecialchars(aui('toggle_menu')) ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="5" x2="17" y2="5"/><line x1="3" y1="10" x2="17" y2="10"/><line x1="3" y1="15" x2="17" y2="15"/></svg>
            </button>
            <a href="<?= htmlspecialchars(base_url()) ?>" class="brand-link <?= ($title === 'Dashboard') ? 'brand-link--home' : '' ?>">Azmall Admin</a>
            <?php if (!empty($title) && $title !== 'Dashboard'): ?>
                <span style="color:var(--color-border); font-size:1rem;">/</span>
                <span style="font-size:0.875rem; color:var(--color-muted); font-weight:600;"><?= htmlspecialchars($title) ?></span>
            <?php endif; ?>
        </div>
        <div class="topbar__user" style="display:flex; align-items:center; gap:0.75rem;">
            <!-- UI language switcher -->
            <div class="ui-lang-switcher">
                <form method="post" action="<?= htmlspecialchars(base_url('set-ui-lang.php')) ?>">
                    <button type="submit" name="lang" value="az" class="<?= $uiLang === 'az' ? 'is-active' : '' ?>">AZ</button>
                </form>
                <div class="lang-sep"></div>
                <form method="post" action="<?= htmlspecialchars(base_url('set-ui-lang.php')) ?>">
                    <button type="submit" name="lang" value="en" class="<?= $uiLang === 'en' ? 'is-active' : '' ?>">EN</button>
                </form>
            </div>
            <?php if ($currentUser): ?>
                <span class="topbar__user-name"><?= htmlspecialchars($currentUser['username'] ?? '') ?></span>
                <a class="button button--light" href="<?= htmlspecialchars(base_url('logout.php')) ?>"><?= htmlspecialchars(aui('sign_out')) ?></a>
            <?php endif; ?>
        </div>
    </header>
    <div class="layout">
        <div class="sidebar-overlay" onclick="document.body.classList.remove('sidebar-open')"></div>
        <aside class="sidebar">
            <nav class="sidebar__nav">

                <?php $navLink(base_url('index.php'), 'nav_dashboard'); ?>

                <span class="sidebar__section"><?= htmlspecialchars(aui('nav_catalog')) ?></span>
                <?php $navLink(base_url('products/index.php'),          'nav_products'); ?>
                <?php $navLink(base_url('products/create.php'),         'nav_add_product'); ?>
                <?php $navLink(base_url('product-categories/index.php'),'nav_categories'); ?>

                <span class="sidebar__section"><?= htmlspecialchars(aui('nav_storefront')) ?></span>
                <?php $navLink(base_url('banners/index.php'), 'nav_banners'); ?>
                <?php $navLink(base_url('media/index.php'),   'nav_media'); ?>

                <span class="sidebar__section"><?= htmlspecialchars(aui('nav_blog')) ?></span>
                <?php $navLink(base_url('posts/index.php'),      'nav_posts'); ?>
                <?php $navLink(base_url('posts/create.php'),     'nav_add_post'); ?>
                <?php $navLink(base_url('categories/index.php'), 'nav_blog_cats'); ?>
                <?php $navLink(base_url('comments/index.php'),   'nav_comments'); ?>

                <span class="sidebar__section"><?= htmlspecialchars(aui('nav_site')) ?></span>
                <?php $navLink(base_url('team/index.php'),     'nav_team'); ?>
                <?php $navLink(base_url('settings/index.php'), 'nav_settings'); ?>
                <?php $navLink(base_url('password.php'),       'nav_password'); ?>

            </nav>
            <footer class="sidebar__footer">
                <small>© 2026 Azmall. All rights reserved.</small>
            </footer>
        </aside>
        <main class="content">
<?php else: ?>
    <main class="content content--guest">
<?php endif; ?>
