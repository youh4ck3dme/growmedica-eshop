# 🌿 GrowMedica.sk — AI-Powered E-commerce Platform

> Autonómny PHP agent pre e-shop s doplnkami výživy, postavený na **Neuron AI** frameworku.

## 🚀 Funkcie

| Modul | Popis |
|---|---|
| **AI Orchestrátor** | Centrálny mozog agenta — spája GDPR, SQL, RAG a pamäť |
| **GDPR Consent** | Automatická detekcia zdravotných dát + výslovný súhlas (Článok 9) |
| **PII Masking** | Maskovanie tel. čísel, emailov a rodných čísel pred AI |
| **SQL Tool** | Agent generuje a spúšťa SQL dopyty na živú databázu |
| **RAG Loader** | Znalostná báza z PDF produktových listov |
| **Memory System** | Epizodická + sémantická pamäť (Atkinson-Shiffrin model) |
| **HITL Escalation** | Automatická eskalácia na človeka pri medicínskom riziku |
| **Shipping Tool** | Kalkulácia dopravy a sledovanie zásielok |
| **Rate Limiting** | Ochrana API (max 5 správ/min na užívateľa) |
| **Inspector.dev** | Observabilita — monitoring výkonu a chýb v produkcii |
| **Prompt Versioning** | Externé JSON súbory pre správu inštrukcií agenta |

## 📁 Štruktúra projektu

```
app/
├── Controllers/        # ChatController, AdminController, ...
├── Models/             # ProductModel, Database (Singleton)
├── Services/
│   ├── AI/
│   │   ├── AgentOrchestrator.php   # 🧠 Jadro agenta
│   │   ├── ConsentManager.php      # GDPR súhlasy
│   │   ├── MedicalDataDetector.php # Detekcia zdravotných tém
│   │   ├── PrivacyLayer.php        # PII maskovanie
│   │   ├── Memory/MemorySystem.php # Pamäťový systém
│   │   ├── RAG/RAGLoader.php       # Znalostná báza
│   │   └── Tools/
│   │       ├── DatabaseTool.php    # SQL nástroj
│   │       └── ShippingTool.php    # Logistika
│   └── MistralClient.php          # AI API klient
├── Views/              # Frontend šablóny
config/
└── prompts/v1/         # Verziované systémové inštrukcie
public/                 # Webroot (index.php, CSS, JS)
```

## ⚡ Inštalácia

```bash
# 1. Klonovanie
git clone https://github.com/VAS_USERNAME/growmedica-eshop.git
cd growmedica-eshop

# 2. Závislosti
composer install

# 3. Konfigurácia
cp .env.example .env
# Upravte .env s vašimi API kľúčmi

# 4. Spustenie
php -S localhost:8000 -t public
```

## 🧪 Testovanie

```bash
php e2e_test_suite.php
```

## 🛡️ Bezpečnosť

- Len `SELECT` SQL dopyty sú povolené
- Tabuľka `users` je blacklistovaná
- Osobné údaje sú maskované pred odoslaním na AI API
- Rate limiting chráni pred zneužitím
- GDPR Článok 9 — výslovný súhlas pre zdravotné dáta

## 📄 Licencia

MIT © GrowMedica s.r.o.
