<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Growmedica.sk</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 900px;">
        <header style="margin-bottom: 2rem;">
            <a href="<?php echo $base_url; ?>/index.php?action=index" class="btn btn-outline">← Späť do ponuky</a>
        </header>

        <div class="card" style="padding: 3rem; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
            <div style="background: rgba(16, 185, 129, 0.03); border-radius: 20px; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; font-size: 8rem; border: 1px solid var(--glass-border);">
                🍃
            </div>
            
            <div>
                <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--secondary);"><?php echo htmlspecialchars($product['name']); ?></h1>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                    <span style="font-size: 2.5rem; font-weight: 800; color: var(--primary);"><?php echo htmlspecialchars($product['price']); ?> €</span>
                    <span style="padding: 0.25rem 0.75rem; background: #dcfce7; color: #166534; border-radius: 99px; font-size: 0.75rem; font-weight: 700;">NA SKLADE</span>
                </div>

                <p style="color: #64748b; font-size: 1.125rem; margin-bottom: 2rem; line-height: 1.7;">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <div style="display: flex; gap: 1rem;">
                    <a href="<?php echo $base_url; ?>/index.php?action=buy&id=<?php echo $product['id']; ?>" class="btn btn-primary" style="flex: 2; justify-content: center; padding: 1.25rem;">Kúpiť teraz</a>
                    <button class="btn btn-outline" style="flex: 1; justify-content: center;">🤍</button>
                </div>
            </div>
        </div>

        <?php if (!empty($product['mistral_response'])): ?>
        <div class="ai-content" style="margin-top: 3rem; padding: 2.5rem;">
            <div class="ai-badge" style="padding: 0.5rem 1rem; font-size: 0.875rem;">✨ MISTRAL AI MARKETINGOVÝ POPIS</div>
            <div style="font-size: 1.125rem; color: #334155; line-height: 1.8; font-style: italic;">
                <?php echo nl2br(htmlspecialchars($product['mistral_response'])); ?>
            </div>
        </div>
        <?php else: ?>
        <div class="card" style="margin-top: 3rem; text-align: center; border-style: dashed; padding: 3rem;">
            <p style="color: #64748b; margin-bottom: 1.5rem;">Tento produkt ešte nemá AI optimalizovaný popis.</p>
            <form method="post" action="<?php echo $base_url; ?>/index.php?action=generate_ai">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="btn btn-primary">✨ Generovať Mistral AI Popis</button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <!-- Chatbot launcher a container ostanú rovnaké, štýlované cez style.css -->
    <div class="chatbot-launcher">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
    </div>

    <div class="chat-container">
        <div class="chat-header">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <img src="<?php echo $base_url; ?>/assets/images/avatar.png" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%; background: white;">
                <span style="font-weight: 600;">GrowBot Asistent</span>
            </div>
            <span class="close-chat" style="cursor: pointer; font-size: 1.5rem;">&times;</span>
        </div>
        <div class="chat-messages">
            <div class="message bot">Ahoj! Som tvoj nákupný asistent Growmedica. S čím ti môžem pomôcť?</div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="chat-input" placeholder="Napíšte správu...">
            <button id="send-chat" class="btn btn-primary" style="padding: 0.5rem 1rem;">Odoslať</button>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/assets/js/chatbot.js"></script>
</body>
</html>
