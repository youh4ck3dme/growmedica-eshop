<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Growmedica</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <style>
        :root {
            --admin-bg: #f8fafc;
            --admin-card: #ffffff;
            --admin-text: #0f172a;
        }
        body.dark-mode {
            --admin-bg: #0f172a;
            --admin-card: #1e293b;
            --admin-text: #f8fafc;
            --border: #334155;
            background: var(--admin-bg);
            color: var(--admin-text);
        }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--secondary); color: white; padding: 2rem 1.5rem; }
        .main-content { flex: 1; padding: 2rem 3rem; background: var(--admin-bg); }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem; }
        .stat-card { background: var(--admin-card); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border); color: var(--admin-text); }
        .stat-card h4 { color: var(--text-muted); margin: 0 0 0.5rem 0; font-size: 0.875rem; }
        .stat-card .value { font-size: 1.5rem; font-weight: 700; }
        .card { background: var(--admin-card); color: var(--admin-text); }
        .admin-nav-item { display: block; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; }
        .admin-nav-item.active { background: rgba(255,255,255,0.1); color: white; }
        .insight-item { padding: 0.75rem; border-left: 3px solid var(--primary); background: rgba(16, 185, 129, 0.05); margin-bottom: 0.75rem; border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2 style="margin-bottom: 2rem; color: var(--primary);">GrowAdmin</h2>
            <nav>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=dashboard" class="admin-nav-item <?php echo (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
                <a href="index.php?action=admin_agent" class="admin-nav-item">🤖 AI Agent Dashboard</a>
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="admin-nav-item">Zobraziť E-shop</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=orders" class="admin-nav-item <?php echo ($_GET['page'] ?? '') == 'orders' ? 'active' : ''; ?>">Objednávky</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=stock" class="admin-nav-item <?php echo ($_GET['page'] ?? '') == 'stock' ? 'active' : ''; ?>">Sklad</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin&page=settings" class="admin-nav-item <?php echo ($_GET['page'] ?? '') == 'settings' ? 'active' : ''; ?>">Nastavenia</a>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <a href="<?php echo $base_url; ?>/index.php?action=logout" class="admin-nav-item" style="color: #f87171;">Odhlásiť sa</a>
            </nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Prehľad systému</h1>
                <div class="ai-badge" style="background: #fef3c7; color: #92400e;">Mistral AI Active</div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Celkový Obrat</h4>
                    <div class="value"><?php echo $stats['total_sales']; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Objednávky</h4>
                    <div class="value"><?php echo $stats['orders_count']; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Nízky stav zásob</h4>
                    <div class="value" style="color: var(--accent);"><?php echo $stats['low_stock']; ?></div>
                </div>
                <div class="stat-card">
                    <h4>AI Automatizácia</h4>
                    <div class="value" style="color: var(--primary);"><?php echo $stats['ai_automated']; ?></div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 3rem;">
                <!-- Main Column -->
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <!-- Sales Chart -->
                    <div class="card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3>Trend Predajov</h3>
                            <button onclick="document.body.classList.toggle('dark-mode')" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Dark Mode</button>
                        </div>
                        <canvas id="salesChart" height="250"></canvas>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card">
                        <h3>Posledné Objednávky</h3>
                        <div style="margin-top: 1rem;">
                            <?php foreach ($recentOrders as $o): ?>
                            <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between;">
                                <div>
                                    <div style="font-weight: 600; font-size: 0.875rem;"><?php echo htmlspecialchars($o['product_name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $o['customer_name']; ?></div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 700; font-size: 0.875rem;"><?php echo $o['total_price']; ?> €</div>
                                    <div style="font-size: 0.75rem; color: var(--primary);"><?php echo $o['status']; ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- AI Insights & ERP -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="card">
                        <h3>AI Insights</h3>
                        <div style="margin-top: 1rem;">
                            <?php foreach ($insights as $insight): ?>
                            <div class="insight-item"><?php echo $insight; ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card" style="padding: 1rem;">
                        <h4 style="margin: 0 0 0.5rem 0;">ERP Status: BluepriNT</h4>
                        <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                            <span>Stav: <strong style="color: var(--primary);"><?php echo $erpStatus['erp_connection']; ?></strong></span>
                            <span>Sync: <?php echo $erpStatus['last_sync']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <section class="card">
                <h3>Všetky Produkty</h3>
                <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid var(--border);">
                            <th style="padding: 1rem;">Názov</th>
                            <th style="padding: 1rem;">Cena</th>
                            <th style="padding: 1rem;">Skladom</th>
                            <th style="padding: 1rem;">Stav</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($p['price']); ?> €</td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($p['stock']); ?> ks</td>
                            <td style="padding: 1rem;">
                                <?php if ($p['stock'] < 10): ?>
                                    <span style="color: var(--accent); font-weight: 600;">Potrebné naskladniť</span>
                                <?php else: ?>
                                    <span style="color: var(--primary);">OK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <!-- Admin Chatbot (Mistral) -->
    <div class="chatbot-launcher" style="background: var(--secondary);">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    </div>

    <div class="chat-container">
        <div class="chat-header" style="background: var(--secondary);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--secondary);">M</div>
                <span style="font-weight: 600;">Mistral Biznis Asistent</span>
            </div>
            <span class="close-chat" style="cursor: pointer; font-size: 1.5rem;">&times;</span>
        </div>
        <div class="chat-messages">
            <div class="message bot">Dobrý deň, pane. Som Mistral AI. Analyzoval som váš e-shop. Máte <?php echo $stats['low_stock']; ?> produkty s nízkym stavom zásob. Chcete pripraviť objednávku pre dodávateľov?</div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="chat-input" placeholder="Opýtajte sa na analytiku...">
            <button id="send-chat" class="btn btn-primary" style="background: var(--secondary); padding: 0.5rem 1rem;">Analyzovať</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart Initialization
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Po', 'Ut', 'St', 'Št', 'Pi', 'So', 'Ne'],
                datasets: [{
                    label: 'Obrat (€)',
                    data: [120, 190, 300, 250, 400, 550, 480],
                    borderColor: '#10b981',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Úprava pre admin chat action
        const ADMIN_CHAT_URL = 'index.php?action=admin_chat';
    </script>
    <script src="<?php echo $base_url; ?>/assets/js/chatbot.js"></script>
</body>
</html>
