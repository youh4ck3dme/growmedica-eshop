<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Growmedica.sk | Doplnky výživy</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
    <div class="container">
        <?php if (isset($_GET['ordered'])): ?>
            <div style="background: #ecfdf5; color: #065f46; padding: 1rem; border-radius: var(--radius); margin-bottom: 2rem; border: 1px solid #10b981; text-align: center; font-weight: 600;">
                ✅ Objednávka bola úspešne vytvorená! GrowBot ju práve spracováva.
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <section class="hero">
            <h1>Zdravie a Krása <br><span style="color: var(--primary);">riadená Umelou Inteligenciou</span></h1>
            <p style="max-width: 700px; margin: 0 auto 2.5rem; font-size: 1.25rem; color: #64748b;">
                Objavte novú generáciu e-shopu Growmedica.sk, kde sa prémiové doplnky výživy stretávajú s autonómnou AI technológiou.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="#produkty" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.125rem;">Preskúmať ponuku</a>
                <a href="<?php echo $base_url; ?>/index.php?action=admin" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.125rem;">Admin Panel</a>
            </div>
        </section>

        <!-- Features Section -->
        <div class="features-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 5rem;">
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Certifikovaná Kvalita</h3>
                <p style="font-size: 0.875rem; color: #64748b;">Všetky naše produkty prechádzajú prísnym klinickým testovaním.</p>
            </div>
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                </div>
                <h3>AI Odporúčania</h3>
                <p style="font-size: 0.875rem; color: #64748b;">Náš GrowBot vám poradí s výberom presne podľa vašich potrieb.</p>
            </div>
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polyline points="16 8 20 8 23 11 23 16 16 16"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <h3>Expresné Doručenie</h3>
                <p style="font-size: 0.875rem; color: #64748b;">Objednávky spracované AI odosielame ešte v ten istý deň.</p>
            </div>
        </div>

        <div id="produkty" style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <h2 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Prémiová Ponuka</h2>
                <p style="color: #64748b;">Vyberte si z našich starostlivo vyvinutých doplnkov.</p>
            </div>
            <a href="<?php echo $base_url; ?>/index.php?action=store" class="btn btn-outline">+ Nový produkt</a>
        </div>

        <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;">
            <?php foreach ($products as $product): ?>
            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="height: 200px; background: rgba(16, 185, 129, 0.03); border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <span style="font-size: 4rem;">🍃</span>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.75rem;"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem; line-height: 1.6;">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>
                </div>
                
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <span style="font-size: 1.5rem; font-weight: 800; color: var(--secondary);"><?php echo htmlspecialchars($product['price']); ?> €</span>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?php echo $base_url; ?>/index.php?action=show&id=<?php echo $product['id']; ?>" class="btn btn-outline" style="padding: 0.5rem 1rem;">Detail</a>
                            <a href="<?php echo $base_url; ?>/index.php?action=buy&id=<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Kúpiť</a>
                        </div>
                    </div>

                    <form method="post" action="<?php echo $base_url; ?>/index.php?action=generate_ai">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; font-size: 0.75rem; border-style: dashed; opacity: 0.8;">
                            ✨ Mistral AI Optimalizácia
                        </button>
                    </form>
                </div>
            </article>
            <?php endforeach; ?>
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
