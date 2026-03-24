<?php
/**
 * Build static HTML from PHP files
 * Run: php build.php
 */

$pages = [
    'index.php' => 'index.html',
    'shop.php' => 'shop.html',
    'about.html' => 'about.html',
    'blog.html' => 'blog.html',
    'blog-single.html' => 'blog-single.html',
    'cart.html' => 'cart.html',
    'checkout.html' => 'checkout.html',
    'contact.html' => 'contact.html',
    'profile.html' => 'profile.html',
    'shop-single.html' => 'shop-single.html',
];

$distDir = __DIR__ . '/dist';

// Create dist directory
if (!is_dir($distDir)) {
    mkdir($distDir, 0755, true);
}

// Copy assets
$assetDirs = ['assets', 'includes'];
foreach ($assetDirs as $dir) {
    if (is_dir(__DIR__ . '/' . $dir)) {
        copyDirectory(__DIR__ . '/' . $dir, $distDir . '/' . $dir);
    }
}

// Build pages
foreach ($pages as $source => $output) {
    $sourcePath = __DIR__ . '/' . $source;

    if (!file_exists($sourcePath)) {
        echo "Skipping $source (not found)\n";
        continue;
    }

    if (pathinfo($source, PATHINFO_EXTENSION) === 'php') {
        // Render PHP to HTML
        ob_start();
        include $sourcePath;
        $html = ob_get_clean();
    } else {
        // Copy HTML as-is
        $html = file_get_contents($sourcePath);
    }

    // Fix links: .php -> .html
    $html = preg_replace('/href="([^"]+)\.php"/', 'href="$1.html"', $html);

    file_put_contents($distDir . '/' . $output, $html);
    echo "Built: $output\n";
}

echo "\nDone! Static site is in /dist folder\n";

function copyDirectory($src, $dst) {
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }

    $files = scandir($src);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;

        $srcPath = $src . '/' . $file;
        $dstPath = $dst . '/' . $file;

        if (is_dir($srcPath)) {
            copyDirectory($srcPath, $dstPath);
        } else {
            copy($srcPath, $dstPath);
        }
    }
}
