<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');

$staticPages = ['/', '/about.php', '/shop.php'];
$products = get_products(['limit' => 1000]);
$categories = get_categories();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $page): ?>
  <url><loc><?= h(SITE_URL . $page) ?></loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
<?php endforeach; ?>
<?php foreach ($categories as $cat): ?>
  <url><loc><?= h(SITE_URL . '/shop.php?category=' . $cat['slug']) ?></loc><changefreq>weekly</changefreq><priority>0.7</priority></url>
<?php endforeach; ?>
<?php foreach ($products as $p): ?>
  <url><loc><?= h(SITE_URL . '/product.php?slug=' . $p['slug']) ?></loc><changefreq>weekly</changefreq><priority>0.6</priority></url>
<?php endforeach; ?>
</urlset>
