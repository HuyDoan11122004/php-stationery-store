<?php
require __DIR__ . '/../src/Config/config.php';
$allProducts = require __DIR__ . '/../src/Data/products.php';
require __DIR__ . '/../src/Helpers/functions.php';

// Đọc params từ URL
$search           = trim($_GET['search']   ?? '');
$selectedCategory = $_GET['category']      ?? '';
$selectedStatus   = $_GET['status']        ?? '';
$selectedSort     = $_GET['sort']          ?? '';

// Xử lý: filter trước, sort sau
$products   = filterProducts($allProducts, $search, $selectedCategory, $selectedStatus);
$products   = sortProducts($products, $selectedSort);

$categories = getCategories($allProducts);
$statuses   = ['Available', 'Low stock', 'Out of stock'];
$sortOptions = [
    ''               => 'Default',
    'name_asc'       => 'Name A → Z',
    'name_desc'      => 'Name Z → A',
    'price_asc'      => 'Price Low → High',
    'price_desc'     => 'Price High → Low',
    'quantity_asc'   => 'Stock Low → High',
    'quantity_desc'  => 'Stock High → Low',
];

$totalTitles   = count($allProducts);
$totalQty      = getTotalQuantity($allProducts);
$availableCount = count(getAvailableProducts($allProducts));
$lowStockCount  = count(getLowStockProducts($allProducts));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — <?= APP_NAME ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; color: #333; }

        header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; padding: 20px 32px;
            display: flex; align-items: center; gap: 16px;
        }
        header a { color: white; text-decoration: none; opacity: 0.8; font-size: 0.9rem; }
        header a:hover { opacity: 1; }
        header h1 { font-size: 1.5rem; }

        .container { max-width: 1100px; margin: 0 auto; padding: 32px 24px; }

        /* Stats */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px; margin-bottom: 28px;
        }
        .stat-card {
            background: white; border-radius: 12px; padding: 20px; text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: #667eea; }
        .stat-card .label  { font-size: 0.82rem; color: #888; margin-top: 4px; }
        .stat-card.warning .number { color: #f59e0b; }

        /* Search bar */
        .search-wrap { position: relative; margin-bottom: 16px; }
        .search-wrap input {
            width: 100%; padding: 14px 16px 14px 44px;
            border: 2px solid #e5e7eb; border-radius: 12px;
            font-size: 1rem; background: white;
            transition: border-color 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .search-wrap input:focus { outline: none; border-color: #667eea; }
        .search-wrap .search-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); font-size: 1.1rem; pointer-events: none;
        }
        .search-wrap .clear-btn {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            font-size: 1.2rem; color: #aaa; display: none;
        }
        .search-wrap .clear-btn:hover { color: #555; }

        /* Filter bar */
        .filter-bar {
            background: white; border-radius: 12px; padding: 16px 20px;
            margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;
        }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-group label { font-size: 0.75rem; font-weight: 700; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }
        .filter-group select {
            padding: 8px 12px; border: 1.5px solid #e5e7eb; border-radius: 8px;
            font-size: 0.9rem; background: white; cursor: pointer;
            transition: border-color 0.2s;
        }
        .filter-group select:focus { outline: none; border-color: #667eea; }
        .filter-group select.active { border-color: #667eea; background: #eef2ff; color: #4338ca; font-weight: 600; }

        .btn-filter {
            padding: 8px 20px; background: #667eea; color: white;
            border: none; border-radius: 8px; cursor: pointer;
            font-size: 0.9rem; font-weight: 600; transition: background 0.2s;
        }
        .btn-filter:hover { background: #5a67d8; }
        .btn-reset {
            padding: 8px 16px; background: #f3f4f6; color: #666;
            border: 1.5px solid #e5e7eb; border-radius: 8px;
            cursor: pointer; font-size: 0.9rem; text-decoration: none;
            transition: background 0.2s;
        }
        .btn-reset:hover { background: #e5e7eb; }

        /* Result bar */
        .result-bar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 16px; flex-wrap: wrap; gap: 8px;
        }
        .result-info { color: #666; font-size: 0.9rem; }
        .result-info strong { color: #333; }
        .active-filters { display: flex; gap: 8px; flex-wrap: wrap; }
        .filter-tag {
            background: #eef2ff; color: #4338ca;
            border: 1px solid #c7d2fe; border-radius: 20px;
            padding: 3px 12px; font-size: 0.78rem; font-weight: 600;
        }

        /* Product grid */
        .product-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: white; border-radius: 12px; padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.3s;
        }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .product-card.hidden { display: none; }
        .product-card h3 { font-size: 1rem; margin-bottom: 12px; color: #1a1a2e; }

        /* Highlight search match */
        .highlight { background: #fef08a; border-radius: 3px; padding: 0 2px; }

        .meta { font-size: 0.84rem; color: #666; margin: 4px 0; }
        .price { font-size: 1.1rem; font-weight: 700; color: #667eea; margin: 12px 0 6px; }
        .qty   { font-size: 0.84rem; color: #888; }
        .badge {
            display: inline-block; padding: 4px 12px;
            border-radius: 20px; font-size: 0.78rem; font-weight: 600; margin-top: 10px;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }

        .no-results {
            grid-column: 1/-1; text-align: center;
            padding: 60px 20px; color: #aaa;
        }
        .no-results .icon { font-size: 3rem; margin-bottom: 12px; }
        .no-results p { font-size: 1rem; }

        footer { text-align: center; padding: 32px; color: #bbb; font-size: 0.85rem; }
    </style>
</head>
<body>

<header>
    <a href="/">← Home</a>
    <h1>🖊️ Product List</h1>
</header>

<div class="container">

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="number"><?= $totalTitles ?></div>
            <div class="label">Total Product Types</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= number_format($totalQty) ?></div>
            <div class="label">Total Units in Stock</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $availableCount ?></div>
            <div class="label">Types Available</div>
        </div>
        <div class="stat-card warning">
            <div class="number"><?= $lowStockCount ?></div>
            <div class="label">⚠️ Low Stock Alert</div>
        </div>
    </div>

    <!-- Search -->
    <form id="filterForm" method="GET" action="/products.php">
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                name="search"
                id="searchInput"
                placeholder="Search by product name or brand..."
                value="<?= htmlspecialchars($search) ?>"
                autocomplete="off"
            >
            <button type="button" class="clear-btn" id="clearSearch" title="Clear">✕</button>
        </div>

        <!-- Filter bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <label>Category</label>
                <select name="category" id="categorySelect" class="<?= $selectedCategory ? 'active' : '' ?>">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" id="statusSelect" class="<?= $selectedStatus ? 'active' : '' ?>">
                    <option value="">All Status</option>
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?= $st ?>" <?= $selectedStatus === $st ? 'selected' : '' ?>>
                            <?= $st ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Sort By</label>
                <select name="sort" id="sortSelect" class="<?= $selectedSort ? 'active' : '' ?>">
                    <?php foreach ($sortOptions as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $selectedSort === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-filter">Apply</button>
            <a href="/products.php" class="btn-reset">Reset All</a>
        </div>
    </form>

    <!-- Result bar + active filter tags -->
    <div class="result-bar">
        <div class="result-info">
            Showing <strong id="resultCount"><?= count($products) ?></strong>
            of <?= $totalTitles ?> products
        </div>
        <div class="active-filters">
            <?php if ($search):           ?><span class="filter-tag">🔍 "<?= htmlspecialchars($search) ?>"</span><?php endif; ?>
            <?php if ($selectedCategory): ?><span class="filter-tag">📂 <?= htmlspecialchars($selectedCategory) ?></span><?php endif; ?>
            <?php if ($selectedStatus):   ?><span class="filter-tag">📌 <?= htmlspecialchars($selectedStatus) ?></span><?php endif; ?>
            <?php if ($selectedSort):     ?><span class="filter-tag">↕️ <?= htmlspecialchars($sortOptions[$selectedSort] ?? $selectedSort) ?></span><?php endif; ?>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="product-grid" id="productGrid">
        <?php if (empty($products)): ?>
            <div class="no-results">
                <div class="icon">😕</div>
                <p>No products match your search.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <?php
                    // Highlight từ khóa search trong tên và brand
                    $displayName  = htmlspecialchars(formatProductName($product['name']));
                    $displayBrand = htmlspecialchars($product['brand']);
                    if ($search !== '') {
                        $safeSearch  = preg_quote(htmlspecialchars($search), '/');
                        $displayName  = preg_replace("/($safeSearch)/i", '<span class="highlight">$1</span>', $displayName);
                        $displayBrand = preg_replace("/($safeSearch)/i", '<span class="highlight">$1</span>', $displayBrand);
                    }
                ?>
                <div class="product-card"
                     data-name="<?= strtolower(htmlspecialchars($product['name'])) ?>"
                     data-brand="<?= strtolower(htmlspecialchars($product['brand'])) ?>">
                    <h3><?= $displayName ?></h3>
                    <div class="meta">🏷️ Brand: <?= $displayBrand ?></div>
                    <div class="meta">📂 <?= htmlspecialchars($product['category']) ?></div>
                    <div class="meta">📅 <?= $product['year'] ?></div>
                    <div class="price"><?= formatPrice($product['price']) ?></div>
                    <div class="qty">📦 Qty: <?= $product['quantity'] ?> units</div>
                    <span class="badge <?= getStatusClass($product['quantity']) ?>">
                        <?= getStockStatus($product['quantity']) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<footer><?= APP_NAME ?> v<?= APP_VERSION ?></footer>

<script>
// ─── JS realtime: debounce search + instant client-side filter ──────────────

const searchInput   = document.getElementById('searchInput');
const clearBtn      = document.getElementById('clearSearch');
const filterForm    = document.getElementById('filterForm');
const categorySelect = document.getElementById('categorySelect');
const statusSelect  = document.getElementById('statusSelect');
const sortSelect    = document.getElementById('sortSelect');
const resultCount   = document.getElementById('resultCount');
const cards         = document.querySelectorAll('.product-card');

// Hiện/ẩn nút clear
function toggleClearBtn() {
    clearBtn.style.display = searchInput.value ? 'block' : 'none';
}
toggleClearBtn();

clearBtn.addEventListener('click', () => {
    searchInput.value = '';
    toggleClearBtn();
    searchInput.focus();
    clientFilter(); // filter ngay lập tức sau khi clear
});

searchInput.addEventListener('input', () => {
    toggleClearBtn();
    debounceFilter();
});

// Debounce: đợi 300ms sau khi user ngừng gõ mới filter
let debounceTimer;
function debounceFilter() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(clientFilter, 300);
}

/**
 * Client-side filter theo search keyword (realtime, không reload trang).
 * Category, status, sort vẫn dùng server-side (cần reload).
 */
function clientFilter() {
    const keyword = searchInput.value.toLowerCase().trim();
    let visible = 0;

    cards.forEach(card => {
        const name  = card.dataset.name  || '';
        const brand = card.dataset.brand || '';
        const match = keyword === '' || name.includes(keyword) || brand.includes(keyword);
        card.classList.toggle('hidden', !match);
        if (match) visible++;
    });

    resultCount.textContent = visible;

    // Nếu không có kết quả, hiện thông báo
    let noResult = document.getElementById('noResultMsg');
    if (visible === 0 && cards.length > 0) {
        if (!noResult) {
            noResult = document.createElement('div');
            noResult.id = 'noResultMsg';
            noResult.className = 'no-results';
            noResult.innerHTML = '<div class="icon">😕</div><p>No products match "<strong id="kw"></strong>".</p>';
            document.getElementById('productGrid').appendChild(noResult);
        }
        document.getElementById('kw').textContent = searchInput.value;
        noResult.style.display = 'block';
    } else if (noResult) {
        noResult.style.display = 'none';
    }
}

// Active state cho select khi có giá trị
[categorySelect, statusSelect, sortSelect].forEach(sel => {
    sel.addEventListener('change', () => {
        sel.classList.toggle('active', sel.value !== '');
    });
});

// Khi thay đổi filter/sort → submit form ngay (server-side)
categorySelect.addEventListener('change', () => filterForm.submit());
statusSelect.addEventListener('change',   () => filterForm.submit());
sortSelect.addEventListener('change',     () => filterForm.submit());
</script>

</body>
</html>