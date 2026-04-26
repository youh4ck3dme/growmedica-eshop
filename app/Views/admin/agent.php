<?php include __DIR__ . '/../header.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🤖 AI Agent Dashboard</h1>
        <span class="badge bg-success">Status: Online</span>
    </div>

    <div class="row">
        <!-- Stat Cards -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Celkové dopyty</h5>
                    <p class="card-text h2">1,248</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">HITL Eskalácie</h5>
                    <p class="card-text h2">12</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tokeny (Dnes)</h5>
                    <p class="card-text h2">45k</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Zablokované (Security)</h5>
                    <p class="card-text h2">3</p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-4">🔔 Nedávne HITL Eskalácie (Vyžadujú zásah človeka)</h3>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Dátum</th>
                    <th>Užívateľ</th>
                    <th>Správa</th>
                    <th>Dôvod</th>
                    <th>Akcia</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($escalations as $esc): ?>
                <tr>
                    <td><?= $esc['timestamp'] ?></td>
                    <td>User #<?= $esc['user_id'] ?></td>
                    <td><small><?= htmlspecialchars($esc['message'] ?? 'N/A') ?></small></td>
                    <td><span class="badge bg-danger">Medical Risk</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary">Odpovedať</button>
                        <button class="btn btn-sm btn-outline-secondary">Zatvoriť</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($escalations)): ?>
                <tr>
                    <td colspan="5" class="text-center">Žiadne nové požiadavky na eskaláciu.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
