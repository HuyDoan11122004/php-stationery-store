<?php

define('LOW_STOCK_THRESHOLD', 5);

function getStockStatus(int $quantity): string
{
    if ($quantity <= 0)                       return 'Out of stock';
    if ($quantity <= LOW_STOCK_THRESHOLD)     return 'Low stock';
    return 'Available';
}

function getStatusClass(int $quantity): string
{
    if ($quantity <= 0)                   return 'badge-danger';
    if ($quantity <= LOW_STOCK_THRESHOLD) return 'badge-warning';
    return 'badge-success';
}

function formatProductName(string $name): string { return ucwords(strtolower($name)); }
function formatPrice(int $price): string { return number_format($price, 0, ',', '.') . ' ₫'; }

function getTotalQuantity(array $products): int
{
    return array_reduce($products, fn($carry, $p) => $carry + $p['quantity'], 0);
}

function getAvailableProducts(array $products): array
{
    return array_values(array_filter($products, fn($p) => $p['quantity'] > 0));
}

function getLowStockProducts(array $products): array
{
    return array_values(array_filter(
        $products,
        fn($p) => $p['quantity'] > 0 && $p['quantity'] <= LOW_STOCK_THRESHOLD
    ));
}

function getCategories(array $products): array
{
    return array_values(array_unique(array_map(fn($p) => $p['category'], $products)));
}

/**
 * Filter theo search keyword, category, status.
 */
function filterProducts(array $products, string $search = '', string $category = '', string $status = ''): array
{
    return array_values(array_filter($products, function (array $p) use ($search, $category, $status): bool {
        // Search: tìm trong name và brand (case-insensitive)
        $matchSearch = $search === ''
            || stripos($p['name'],  $search) !== false
            || stripos($p['brand'], $search) !== false;

        $matchCategory = $category === '' || $p['category'] === $category;
        $matchStatus   = $status   === '' || getStockStatus($p['quantity']) === $status;

        return $matchSearch && $matchCategory && $matchStatus;
    }));
}

/**
 * Sort sản phẩm theo field và direction.
 * Hỗ trợ: name_asc, name_desc, price_asc, price_desc, quantity_asc, quantity_desc
 */
function sortProducts(array $products, string $sortBy): array
{
    $map = [
        'name_asc'       => fn($a, $b) => strcmp($a['name'], $b['name']),
        'name_desc'      => fn($a, $b) => strcmp($b['name'], $a['name']),
        'price_asc'      => fn($a, $b) => $a['price']    <=> $b['price'],
        'price_desc'     => fn($a, $b) => $b['price']    <=> $a['price'],
        'quantity_asc'   => fn($a, $b) => $a['quantity'] <=> $b['quantity'],
        'quantity_desc'  => fn($a, $b) => $b['quantity'] <=> $a['quantity'],
    ];

    if (isset($map[$sortBy])) {
        usort($products, $map[$sortBy]);
    }

    return $products;
}