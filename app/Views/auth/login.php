<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prihlásenie | GrowAdmin</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <style>
        body { background: #f8fafc; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--secondary); }
        .form-group input { width: 100%; padding: 0.875rem; border: 1px solid var(--border); border-radius: 12px; outline: none; transition: border-color 0.3s; }
        .form-group input:focus { border-color: var(--primary); }
        .error-msg { background: #fef2f2; color: #b91c1c; padding: 0.75rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.875rem; text-align: center; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--primary); margin: 0;">GrowAdmin</h1>
            <p style="color: var(--text-muted);">Prihláste sa do svojej administrácie</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Používateľské meno</label>
                <input type="text" name="username" placeholder="napr. admin" required>
            </div>
            <div class="form-group">
                <label>Heslo</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem; border-radius: 12px;">
                Prihlásiť sa
            </button>
        </form>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="<?php echo $base_url; ?>/index.php?action=index" style="color: var(--text-muted); text-decoration: none; font-size: 0.875rem;">← Späť na e-shop</a>
        </div>
    </div>
</body>
</html>
