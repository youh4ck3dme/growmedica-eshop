<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nastavenia | GrowAdmin</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <style>
        :root { --admin-bg: #f8fafc; --admin-card: #ffffff; --admin-text: #0f172a; }
        body.dark-mode { --admin-bg: #0f172a; --admin-card: #1e293b; --admin-text: #f8fafc; --border: #334155; background: var(--admin-bg); color: var(--admin-text); }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--secondary); color: white; padding: 2rem 1.5rem; }
        .main-content { flex: 1; padding: 2rem 3rem; background: var(--admin-bg); }
        .admin-nav-item { display: block; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; }
        .admin-nav-item.active { background: rgba(255,255,255,0.1); color: white; }
        .settings-section { margin-bottom: 2.5rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; background: var(--admin-card); color: var(--admin-text); }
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
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=stock" class="admin-nav-item">Sklad</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=settings" class="admin-nav-item active">Nastavenia</a>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <a href="<?php echo $base_url; ?>/index.php?action=logout" class="admin-nav-item" style="color: #f87171;">Odhlásiť sa</a>
            </nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Nastavenia Systému</h1>
                <button onclick="document.body.classList.toggle('dark-mode')" class="btn btn-outline">Dark Mode</button>
            </header>

            <div class="card" style="max-width: 600px;">
                <div class="settings-section">
                    <h3>Konfigurácia AI</h3>
                    <div class="form-group">
                        <label>Mistral API Key</label>
                        <input type="password" value="************************" readonly>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">Kľúč je načítaný zo súboru .env.local</p>
                    </div>
                </div>

                <div class="settings-section">
                    <h3>Integrácia ERP</h3>
                    <div class="form-group">
                        <label>BluepriNT API Endpoint</label>
                        <input type="text" value="https://api.blueprint-erp.com/v2" readonly>
                    </div>
                </div>

                <div class="settings-section">
                    <h3>E-mailové Notifikácie</h3>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <input type="checkbox" checked style="width: auto;">
                        <span>Posielať upozornenia na nízky stav zásob</span>
                    </div>
                </div>

                <button class="btn btn-primary" style="width: 100%; padding: 1rem;">Uložiť nastavenia</button>
            </div>
        </main>
    </div>
</body>
</html>
