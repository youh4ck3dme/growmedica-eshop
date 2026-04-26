<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Objednávky | GrowAdmin</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <style>
        :root { --admin-bg: #f8fafc; --admin-card: #ffffff; --admin-text: #0f172a; }
        body.dark-mode { --admin-bg: #0f172a; --admin-card: #1e293b; --admin-text: #f8fafc; --border: #334155; background: var(--admin-bg); color: var(--admin-text); }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--secondary); color: white; padding: 2rem 1.5rem; }
        .main-content { flex: 1; padding: 2rem 3rem; background: var(--admin-bg); }
        .admin-nav-item { display: block; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; }
        .admin-nav-item.active { background: rgba(255,255,255,0.1); color: white; }
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
        .status-new { background: #dcfce7; color: #166534; }
        .status-processing { background: #fef9c3; color: #854d0e; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2 style="margin-bottom: 2rem; color: var(--primary);">GrowAdmin</h2>
            <nav>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=dashboard" class="admin-nav-item">Dashboard</a>
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="admin-nav-item">Zobraziť E-shop</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=orders" class="admin-nav-item active">Objednávky</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=stock" class="admin-nav-item">Sklad</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=settings" class="admin-nav-item">Nastavenia</a>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <a href="<?php echo $base_url; ?>/index.php?action=logout" class="admin-nav-item" style="color: #f87171;">Odhlásiť sa</a>
            </nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Správa Objednávok</h1>
                <button onclick="document.body.classList.toggle('dark-mode')" class="btn btn-outline">Dark Mode</button>
            </header>

            <div class="card">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid var(--border);">
                            <th style="padding: 1rem;">ID</th>
                            <th style="padding: 1rem;">Zákazník</th>
                            <th style="padding: 1rem;">Produkt</th>
                            <th style="padding: 1rem;">Suma</th>
                            <th style="padding: 1rem;">Dátum</th>
                            <th style="padding: 1rem;">Stav</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem;">#<?php echo $o['id']; ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($o['customer_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($o['product_name']); ?></td>
                            <td style="padding: 1rem; font-weight: 700;"><?php echo $o['total_price']; ?> €</td>
                            <td style="padding: 1rem; font-size: 0.875rem; color: var(--text-muted);"><?php echo $o['created_at']; ?></td>
                            <td style="padding: 1rem;">
                                <span class="status-badge <?php echo ($o['status'] == 'Nová') ? 'status-new' : 'status-processing'; ?>">
                                    <?php echo $o['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
