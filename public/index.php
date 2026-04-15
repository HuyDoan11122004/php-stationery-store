<?php
require __DIR__ . '/../src/Config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; color: #333; }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; text-align: center;
            padding: 80px 20px;
        }
        .hero h1 { font-size: 2.5rem; margin-bottom: 12px; }
        .hero p  { font-size: 1.1rem; opacity: 0.9; margin-bottom: 32px; }
        .btn {
            display: inline-block;
            background: white; color: #667eea;
            padding: 14px 32px; border-radius: 30px;
            text-decoration: none; font-weight: 700;
            font-size: 1rem;
            transition: transform 0.2s;
        }
        .btn:hover { transform: scale(1.05); }
        .features {
            display: flex; justify-content: center; gap: 24px;
            flex-wrap: wrap; padding: 48px 24px;
            max-width: 900px; margin: 0 auto;
        }
        .feature-card {
            background: white; border-radius: 12px;
            padding: 28px 24px; flex: 1; min-width: 200px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            text-align: center;
        }
        .feature-card .icon { font-size: 2rem; margin-bottom: 12px; }
        .feature-card h3 { margin-bottom: 8px; }
        .feature-card p  { color: #666; font-size: 0.9rem; }
        footer { text-align: center; padding: 24px; color: #999; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="hero">
        <h1>🖊️ <?= APP_NAME ?></h1>
        <p>Manage your stationery stock simply and efficiently.</p>
        <a href="/products.php" class="btn">View All Products →</a>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="icon">📦</div>
            <h3>Stock Tracking</h3>
            <p>Monitor inventory levels with real-time status indicators.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🔍</div>
            <h3>Filter & Search</h3>
            <p>Quickly find products by category or availability.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📊</div>
            <h3>Statistics</h3>
            <p>Get a quick overview of your store's inventory health.</p>
        </div>
    </div>

    <footer><?= APP_NAME ?> v<?= APP_VERSION ?></footer>
</body>
</html>