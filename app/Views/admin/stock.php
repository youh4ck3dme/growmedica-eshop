<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sklad | GrowAdmin</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <style>
        :root { --admin-bg: #f8fafc; --admin-card: #ffffff; --admin-text: #0f172a; }
        body.dark-mode { --admin-bg: #0f172a; --admin-card: #1e293b; --admin-text: #f8fafc; --border: #334155; background: var(--admin-bg); color: var(--admin-text); }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--secondary); color: white; padding: 2rem 1.5rem; }
        .main-content { flex: 1; padding: 2rem 3rem; background: var(--admin-bg); }
        .admin-nav-item { display: block; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; }
        .admin-nav-item.active { background: rgba(255,255,255,0.1); color: white; }
        .progress-bar { height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin-top: 0.5rem; }
        .progress-fill { height: 100%; background: var(--primary); }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2 style="margin-bottom: 2rem; color: var(--primary);">GrowAdmin</h2>
            <nav>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=dashboard" class="admin-nav-item">Dashboard</a>
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="admin-nav-item">Zobraziť E-shop</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=orders" class="admin-nav-item">Objednávky</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=stock" class="admin-nav-item active">Sklad</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=settings" class="admin-nav-item">Nastavenia</a>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <a href="<?php echo $base_url; ?>/index.php?action=logout" class="admin-nav-item" style="color: #f87171;">Odhlásiť sa</a>
            </nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Správa Zásob</h1>
                <button onclick="document.body.classList.toggle('dark-mode')" class="btn btn-outline">Dark Mode</button>
            </header>

            <div class="card">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($products as $p): ?>
                    <div style="padding: 1.5rem; border: 1px solid var(--border); border-radius: 12px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                            <h3 style="margin: 0;"><?php echo htmlspecialchars($p['name']); ?></h3>
                            <span style="font-weight: 700; color: <?php echo ($p['stock'] < 10) ? 'var(--accent)' : 'var(--primary)'; ?>">
                                <?php echo $p['stock']; ?> ks
                            </span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo min(100, $p['stock'] * 2); ?>%; background: <?php echo ($p['stock'] < 10) ? 'var(--accent)' : 'var(--primary)'; ?>;"></div>
                        </div>
                        <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                            <button class="btn btn-outline" style="flex: 1; padding: 0.5rem;">Doplniť</button>
                            <button class="btn btn-outline" style="flex: 1; padding: 0.5rem;">Upraviť</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
