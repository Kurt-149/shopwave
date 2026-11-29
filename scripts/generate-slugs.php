<?php
// Command-line tool: creates SEO slugs for products.
//
// Usage:
//   php scripts/generate-slugs.php           fill in products that have no slug
//   php scripts/generate-slugs.php --force   regenerate every product slug

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/authentication/database.php';
require_once dirname(__DIR__) . '/core/slug-helper.php';

$force = in_array('--force', $argv ?? [], true);
$pdo = getPdo();

$products = $pdo->query("
    SELECT p.id, p.name, p.slug, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id ASC
")->fetchAll();

$updated = 0;
$skipped = 0;
$failed  = 0;

foreach ($products as $product) {
    if (!empty($product['slug']) && !$force) {
        echo "Skipped: {$product['name']} (already has slug {$product['slug']})\n";
        $skipped++;
        continue;
    }

    $categorySlug = $product['category_name']
        ? generateCategorySlug($product['category_name'])
        : '';
    $slug = generateProductSlug($product['name'], $product['id'], $categorySlug);

    try {
        $pdo->prepare("UPDATE products SET slug = ? WHERE id = ?")
            ->execute([$slug, $product['id']]);
        echo "Generated: {$product['name']} -> $slug\n";
        $updated++;
    } catch (PDOException $e) {
        echo "Error: {$product['name']} - {$e->getMessage()}\n";
        $failed++;
    }
}

echo "Updated: $updated, skipped: $skipped, failed: $failed\n";
