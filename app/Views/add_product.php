<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pridať Produkt | Growmedica.sk</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header class="nav-bar">
            <a href="<?php echo $base_url; ?>/index.php?action=index" class="btn btn-outline">← Zrušiť</a>
        </header>

        <div class="card">
            <h1>Pridať Produkt</h1>
            <form method="post" action="<?php echo $base_url; ?>/index.php?action=store">
                <div class="form-group">
                    <label for="name">Názov produktu</label>
                    <input type="text" name="name" id="name" placeholder="Napr. Bezdrôtové slúchadlá" required>
                </div>

                <div class="form-group">
                    <label for="description">Základný popis</label>
                    <textarea name="description" id="description" rows="4" placeholder="Stručný opis produktu..." required></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="price">Cena (€)</label>
                        <input type="number" name="price" id="price" step="0.01" value="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Počet na sklade</label>
                        <input type="number" name="stock" id="stock" value="0" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Uložiť produkt
                </button>
            </form>
        </div>
    </div>

    <!-- Chatbot Widget -->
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
