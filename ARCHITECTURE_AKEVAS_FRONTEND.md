# Architecture Design — `akevas-frontend` (Laravel 13 Multi-Sous-Domaines BFF)

> **Objectif** : Unifier les 3 frontends React existants (`akevas-client` [Client + Admin], `akevas-seller` et `akevas-delivery`) en **un seul projet Laravel 13 modulaire, sécurisé et extensible** (`akevas-frontend`), reposant sur une architecture **BFF (Backend-For-Frontend)** consommant `akevas-api`.

---

## 1. Vue d'Ensemble de l'Architecture

```mermaid
flowchart TD
    subgraph Navigateurs["Navigateurs (4 Portails Web Distincts)"]
        W1["akevas.com<br/>(Vitrine Client + Compte)"]
        W2["admin.akevas.com<br/>(Back-Office Admin)"]
        W3["seller.akevas.com<br/>(Espace Vendeur)"]
        W4["delivery.akevas.com<br/>(Espace Livreur)"]
    end

    subgraph Mobile["Application Mobile"]
        M1["akevas-mobile<br/>(Expo / React Native)"]
    end

    subgraph BFF["akevas-frontend (Laravel 13 — Blade + Livewire + Alpine.js + Tailwind v4)"]
        R["Subdomain Router<br/>(4 fichiers de routes isolés)"]
        MW["Middlewares d'isolation<br/>(PortalGuard + Session Auth + CSRF)"]
        MOD["Modules Métier<br/>(Client | Admin | Seller | Delivery)"]
        HTTP["Couche ApiClient (BFF)<br/>(HTTP Client typé + DTOs + Cache + Retry)"]
        SESS["Sessions Serveur (Redis/DB)<br/>Tokens Passport par portail"]
    end

    subgraph API["akevas-api (Laravel 10 — Source de Vérité Unique)"]
        REST["API REST /api/v1/*"]
        DB[(MySQL)]
        PAY["Passerelles Paiement<br/>(My-CoolPay / NotchPay / Stripe)"]
        KYC["Stockage Privé KYC"]
    end

    W1 & W2 & W3 & W4 --> R --> MW --> MOD --> HTTP
    HTTP <--> SESS
    HTTP -- "HTTPS + Bearer Token<br/>(Serveur à Serveur)" --> REST
    M1 -- "HTTPS + Bearer Token" --> REST
    REST --> DB & PAY & KYC
```

### Pourquoi cette architecture est idéale pour Akevas ?
1. **Sécurité maximale (Pattern BFF)** :
   - Les tokens OAuth2 (`access_token`, `refresh_token`) de `akevas-api` ne sont **jamais envoyés au navigateur** (pas de `localStorage`, pas de cookies JS, pas de `SameSite=None`).
   - Ils restent stockés **côté serveur** dans la session Laravel chiffrée de `akevas-frontend`, isolés par portail (`portal_auth.client`, `portal_auth.admin`, `portal_auth.seller`, `portal_auth.delivery`).
   - Protection **CSRF native Laravel** sur tous les formulaires et composants Livewire.
2. **SEO Natif & Performances** :
   - Rendu SSR natif (Blade + Livewire) pour la vitrine (`akevas.com`, fiches produits `/produit/{url}`, catégories `/c/{url}`, boutiques `/shop/{id}`). Suppression définitive du hack `SeoBridgeController`.
3. **Source de vérité unique** :
   - `akevas-api` reste l'unique propriétaire des règles métier et de la base de données MySQL, garantissant une cohérence totale entre le Web (`akevas-frontend`) et le Mobile (`akevas-mobile`).
4. **Extensibilité (Modular Monolith)** :
   - Chaque sous-domaine est un **module autonome** partageant un noyau commun (`Core` : `ApiClient`, `DTOs`, `Design System UI`, `Auth BFF`, `Error Handling`). Ajouter un 5e portail (ex: `partners.akevas.com` ou `warehouse.akevas.com`) ne demande qu'un nouveau module + 1 fichier de routes.

---

## 2. Découpage des Sous-Domaines & Isolation

| Portail | Domaine Production | Domaine Local (Dev) | `role_id` requis | Source React à migrer |
|---|---|---|---|---|
| **Client** | `akevas.com` (et `www.akevas.com`) | `akevas.test` (ou `localhost:8000`) | Public + `3` (Customer) | `akevas-client` (hors `/admin`) |
| **Admin** | `admin.akevas.com` | `admin.akevas.test` | `1` (Admin) | `akevas-client/src/pages/admin/*` |
| **Vendeur** | `seller.akevas.com` | `seller.akevas.test` | `2` (Seller) | `akevas-seller` |
| **Livreur** | `delivery.akevas.com` | `delivery.akevas.test` | `4` (Delivery) | `akevas-delivery` |

### Variables d'environnement dans `akevas-frontend/.env`
```env
APP_BASE_DOMAIN=akevas.test
AKEVAS_DOMAIN_CLIENT=akevas.test
AKEVAS_DOMAIN_ADMIN=admin.akevas.test
AKEVAS_DOMAIN_SELLER=seller.akevas.test
AKEVAS_DOMAIN_DELIVERY=delivery.akevas.test

AKEVAS_API_URL=http://127.0.0.1:8001/api
AKEVAS_API_TIMEOUT=15
```
> En local, il suffit d'ajouter `127.0.0.1 akevas.test admin.akevas.test seller.akevas.test delivery.akevas.test` dans `/etc/hosts` (ou utiliser Laravel Herd / Valet / Nginx).

---

## 3. Arborescence Modulaire de `akevas-frontend`

```text
akevas-frontend/
├── app/
│   ├── Core/                              # Socle partagé par tous les portails
│   │   ├── Api/
│   │   │   ├── AkevasApiClient.php        # Client HTTP central (Bearer auto, retry, refresh, gestion 401/422/429)
│   │   │   ├── ApiResponse.php            # Wrapper typé (ok, status, data, errors, message)
│   │   │   └── Exceptions/
│   │   │       ├── ApiUnauthorizedException.php
│   │   │       ├── ApiValidationException.php
│   │   │       └── ApiServiceUnavailableException.php
│   │   ├── Auth/
│   │   │   ├── Portal.php                 # Enum PHP 8.3 : Client(3), Admin(1), Seller(2), Delivery(4)
│   │   │   ├── PortalSessionManager.php   # Stockage/lecture sécurisé des tokens & user par portail en session
│   │   │   └── AuthService.php            # Login, Register, Logout, Forgot/Reset Password via API
│   │   ├── Middleware/
│   │   │   ├── EnsurePortalAuthenticated.php  # Vérifie session + rôle du portail courant
│   │   │   ├── EnsurePortalGuest.php          # Redirige vers le dashboard si déjà connecté
│   │   │   └── SetPortalContext.php           # Injecte le portail actif dans la requête & les vues
│   │   └── Services/                      # Clients métier réutilisables (appelant AkevasApiClient)
│   │       ├── CatalogApiService.php      # Produits, catégories, genres, recherche, filtres
│   │       ├── ShopApiService.php         # Boutiques, catalogues, avis boutiques
│   │       ├── OrderApiService.php        # Commandes client / vendeur / admin / livreur
│   │       ├── PaymentApiService.php      # CoolPay, NotchPay, Stripe, Coins
│   │       └── GeoApiService.php          # Villes (Towns) & Quartiers (Quarters) avec cache
│   │
│   ├── Modules/                           # 1 dossier = 1 sous-domaine métier
│   │   ├── Client/                        # akevas.com
│   │   │   ├── Http/Controllers/          # HomeController, ProductController, ShopController, CartController, CheckoutController, AccountController
│   │   │   └── Livewire/                  # ProductFilters, SearchBar, CartDrawer, CheckoutFlow, OrderTracker
│   │   ├── Admin/                         # admin.akevas.com
│   │   │   ├── Http/Controllers/          # DashboardController, ShopValidationController, ProductModerationController, ...
│   │   │   └── Livewire/                  # ShopsTable, ProductsTable, OrdersTable, ReviewsModeration, GeoManager
│   │   ├── Seller/                        # seller.akevas.com
│   │   │   ├── Http/Controllers/          # DashboardController, ProductController, ShopSettingsController, BoostController, CoinsController
│   │   │   └── Livewire/                  # SellerOnboardingWizard, ProductFormBuilder (variations/gros), OrdersList, CoinRecharge
│   │   └── Delivery/                      # delivery.akevas.com
│   │       ├── Http/Controllers/          # DashboardController, OrderFeedController, DeliveryHistoryController, StatsController
│   │       └── Livewire/                  # DeliveryOnboardingWizard, AvailableOrdersFeed, ActiveDeliveryCountdown
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── config/
│   └── akevas.php                         # Config centralisée des domaines, URLs API, TTL de cache
│
├── routes/
│   ├── web.php                            # Point d'entrée qui charge les 4 fichiers par domaine
│   ├── portals/
│   │   ├── client.php                     # Route::domain(config('akevas.domains.client'))
│   │   ├── admin.php                      # Route::domain(config('akevas.domains.admin'))
│   │   ├── seller.php                     # Route::domain(config('akevas.domains.seller'))
│   │   └── delivery.php                   # Route::domain(config('akevas.domains.delivery'))
│
└── resources/
    └── views/
        ├── components/                    # Design System UI partagé (boutons, inputs, modals, cards, badges, toasts)
        ├── layouts/
        │   ├── client.blade.php           # Header e-commerce, recherche, panier, footer
        │   ├── admin.blade.php            # Sidebar admin, topbar, notifications
        │   ├── seller.blade.php           # Sidebar vendeur, solde coins, statut boutique
        │   ├── delivery.blade.php         # Navigation mobile-first livreur
        │   └── auth.blade.php             # Layout épuré pour login/register/reset
        └── modules/
            ├── client/
            ├── admin/
            ├── seller/
            └── delivery/
```

---

## 4. Flux d'Authentification BFF (Multi-Portails)

1. L'utilisateur se rend sur `seller.akevas.com/login` (le middleware `SetPortalContext` identifie `Portal::Seller`, `role_id = 2`).
2. Il soumet son formulaire (protégé par `@csrf` + Livewire/POST).
3. `AuthService::login(Portal::Seller, $phone, $password)` appelle `POST {AKEVAS_API_URL}/login/mobile` (qui retourne `access_token`, `refresh_token`, `user` en JSON, sans cookie cross-domain).
4. `PortalSessionManager` régénère l'ID de session (`$request->session()->regenerate()`) et stocke en session serveur sous la clé `portals.seller` :
   - `access_token` (chiffré via `Crypt::encryptString`)
   - `refresh_token` (chiffré)
   - `user` (données de profil minimales)
   - `expires_at`
5. Chaque appel ultérieur de `AkevasApiClient::for(Portal::Seller)` injecte automatiquement `Authorization: Bearer <token>` côté serveur.
6. Un utilisateur connecté sur `akevas.com` (Client) peut ouvrir `seller.akevas.com` dans un autre onglet sans conflit de session ni escalade de droits, car chaque portail vérifie strictement son propre `Portal` enum et `role_id`.

---

## 5. Feuille de Route de Migration (Par Lot)

| Lot | Périmètre | Livrable |
|---|---|---|
| **Lot 1 — Socle `akevas-frontend`** | Installation Livewire, `config/akevas.php`, routing des 4 sous-domaines, `Portal` enum, `AkevasApiClient`, `PortalSessionManager`, middlewares, 4 layouts de base + pages Auth unifiées. | Les 4 sous-domaines répondent, l'auth BFF fonctionne contre `akevas-api`. |
| **Lot 2 — Vitrine Client (`akevas.com`)** | Homepage, filtres/catégories/genres, recherche, fiche produit (variations + prix de gros), boutique, panier, checkout sécurisé (CoolPay/NotchPay/Stripe), espace client (commandes, profil, avis). | Remplacement complet de la partie client de `akevas-client` + SEO natif. |
| **Lot 3 — Back-Office Admin (`admin.akevas.com`)** | Dashboard stats, validation boutiques & KYC (via `/api/v1/kyc/document/...`), validation produits, livreurs, clients, commandes, avis, feedbacks, villes/quartiers, attribution de coins. | Remplacement complet de la partie admin de `akevas-client`. |
| **Lot 4 — Espace Vendeur (`seller.akevas.com`)** | Wizard d'inscription vendeur (7 étapes), dashboard, CRUD produits simples/variables/corbeille/rejetés, personnalisation boutique, recharge coins & boost, gestion commandes. | Remplacement complet de `akevas-seller`. |
| **Lot 5 — Espace Livreur (`delivery.akevas.com`)** | Wizard d'inscription livreur (6 étapes), dashboard, flux des commandes par ville/quartier, prise en charge + compte à rebours temps réel (`DeliveryCountDown`), historique & stats. | Remplacement complet de `akevas-delivery`. |
