# Analyse Technique & Audit de Sécurité — Projet Akevas (Focus API)

> **Date de l'analyse** : 18 décembre 2026  
> **Périmètre** : `akevas-api` (audit approfondi) + vue d'ensemble de l'écosystème (`Akevas-frontend` et `akevas-mobile`)  
> **Objectif** : Comprendre le fonctionnement global, identifier les failles de sécurité et la dette technique de l'API avant de sécuriser le socle et migrer le frontend React vers Laravel.

---

## 1. Compréhension Globale du Projet

**Akevas** est une **marketplace e-commerce multi-vendeurs** (ciblant le marché camerounais : fuseau `Africa/Douala`, villes/quartiers, paiements Mobile Money via **My-CoolPay** et **NotchPay**, ainsi que **Stripe**).

### 1.1 Architecture de l'écosystème (3 dépôts)

| Dépôt | Stack Technique | Rôle |
|---|---|---|
| `akevas-api` | **Laravel 10** (PHP 8.1+), Laravel Passport (OAuth2), MySQL, Pusher, Expo Push | **Cœur du système** : API REST consommée par le web, le mobile, et les espaces vendeur/livreur. |
| `Akevas-frontend` | **React 19** + Vite + TypeScript + Redux Toolkit (RTK Query) + Tailwind CSS | **Vitrine Client** (`akevas.com`) + **Back-office Admin** (`/admin/*`). |
| `akevas-mobile` | **React Native / Expo 57** + Expo Router + Redux Toolkit + Google Sign-In | **Application Mobile Client** (iOS/Android) connectée à `akevas-api` (auth Bearer + push Expo). |

> **Remarque importante** : Le code de `akevas-api` fait également référence à des sous-domaines dédiés : `seller.akevas.com` (espace vendeur) et `delivery.akevas.com` (espace livreur), ainsi qu'un pont SEO (`SeoBridgeController` via `/render-seo`) créé pour compenser le manque de SSR de la SPA React.

### 1.2 Les 4 Rôles Métier (`roles` / scopes Passport)

| `role_id` | Scope Passport | Responsabilités principales |
|---|---|---|
| `1` | `admin` | Validation des boutiques, livreurs, produits, avis clients/boutiques ; gestion des villes, quartiers, catégories, commandes, feedbacks ; attribution manuelle de coins. |
| `2` | `seller` | Gestion de sa boutique (`Shop`), création/édition de produits simples et variables (couleurs, tailles, pointures, prix de gros), suivi des commandes/revenus, achat et dépense de **Coins** (boost boutique / abonnements), upload des documents KYC (CNI). |
| `3` | `customer` | Navigation par genre/catégorie, recherche, panier, commande, paiement (My-CoolPay, NotchPay, Stripe), suivi des commandes, avis produits et boutiques. |
| `4` | `delivery` | Gestion des véhicules et zones (villes/quartiers), prise en charge (`takeOrder`), livraison (`orderCompleted`) ou annulation de commandes, statistiques de livraison, documents KYC. |

### 1.3 Modèle de Données & Domaines Fonctionnels

L'API s'appuie sur ~35 modèles Eloquent couvrant :
- **Utilisateurs & Accès** : `User`, `Role`, `Guest`, `FeedBack`, `Notification`, `History`.
- **Catalogue Produits** : `Shop`, `ShopType`, `ShopVisit`, `Product`, `ProductVariation`, `VariationAttribute`, `Attribute`, `AttributeValue`, `AttributeValueGroup`, `Category`, `Gender`, `Brand`, `WholeSalePrice`, `Image`, `VariationImage`.
- **Commandes & Livraison** : `Order`, `OrderDetail`, `OrderVariation`, `Delivery`, `Vehicle`, `Town`, `Quarter`, `Country`, table pivot `delivery_order`.
- **Monétisation & Paiements** : `Payment`, `Subscription`, `SubscriptionUser`, `Description` (système de **Coins** sur `Shop` pour booster les boutiques/produits).
- **Social / Confiance** : `Review` (produits), `ShopReview` (boutiques).

---

## 2. Audit de Sécurité de l'API (Failles Identifiées)

L'audit de `akevas-api` a mis en évidence **plusieurs failles critiques** exploitables directement en production. Elles doivent être corrigées **en priorité absolue** avant la migration du frontend.

### 🔴 Failles Critiques (Priorité Immédiate — P0)

#### 1. Escalade de Privilèges : Création libre d'un compte Administrateur
- **Fichier** : `akevas-api/app/Http/Controllers/Auth/LoginController.php` (lignes 105–140, méthode `linkGoogleWithPhone`)
- **Problème** : La route publique `POST /api/login/google/link` accepte `role_id` directement depuis le client sans restreindre sa valeur :
  ```php
  'role_id' => 'required|integer'
  // ...
  'role_id' => $request->role_id,
  ```
  Puis `GenerateTokenUserService` attribue le scope Passport `admin` si `role_id === 1`.
- **Impact** : N'importe qui disposant d'un compte Google valide peut envoyer `role_id: 1` et obtenir immédiatement un compte **Administrateur** avec un token OAuth2 `scope: admin`.
- **Correction** : Forcer `'role_id' => 3` (client) côté serveur dans `linkGoogleWithPhone` et retirer `role_id` de `$fillable` dans `App\Models\User`.

#### 2. Contournement Complet de Paiement (Commandes Gratuites)
- **Fichier** : `akevas-api/app/Http/Controllers/Product/Payment/SucessPaymentController.php` (lignes 17–129)
- **Route** : `POST /api/v1/success/payment` (accessible à tout utilisateur authentifié `auth:api`)
- **Problème** : Ce endpoint crée une commande marquée payée (`$order->isPay = 1`) et décrémente les stocks en se basant **uniquement sur les données envoyées par le client**, sans aucune vérification auprès d'une passerelle de paiement.
- **Impact** : Tout utilisateur connecté peut passer des commandes gratuites et vider les stocks de n'importe quelle boutique.
- **Correction** : Supprimer cet endpoint. La validation d'une commande et le passage à `isPay = 1` doivent se faire **exclusivement** côté serveur après vérification cryptographique/API de la transaction auprès de la passerelle.

#### 3. Génération Illimitée de Coins Gratuits par les Vendeurs
- **Fichiers** :
  - `akevas-api/app/Http/Controllers/Coins/ValidatePaymentCoinController.php` (lignes 12–16)
  - `akevas-api/app/Services/Payment/ValidatePaymentCoinService.php` (lignes 12–33)
- **Route** : `POST /api/v1/validate/payment/coins` (accessible à tout vendeur)
- **Problème** : Le contrôleur passe `$request->reference` et `$request->amount` directement à `ValidatePaymentCoinService`, qui crédite `$shop->coins += $amount` dès que `transaction_ref` n'existe pas encore en base — **sans vérifier le paiement auprès de NotchPay/Coolpay**.
- **Impact** : N'importe quel vendeur peut s'attribuer un nombre infini de coins gratuits et booster sa boutique à vie.
- **Correction** : Supprimer cette route ou exiger une vérification serveur obligatoire auprès du prestataire de paiement (statut `complete`/`SUCCESS` + correspondance du montant vérifié).

#### 4. Manipulation des Prix (Price Tampering) sur Tous les Flux de Paiement
- **Fichiers** :
  - `akevas-api/app/Http/Controllers/Payment/Stripe/PaymentController.php` (lignes 23–55)
  - `akevas-api/app/Http/Controllers/Payment/Coolpay/Product/PayinController.php` (lignes 20–27)
  - `akevas-api/app/Http/Controllers/Coins/HandleWebhookController.php` (ligne 35)
- **Problème** : Les montants (`amount`, `price`, `payinAmount`, `shipping`) proviennent directement du `$request` client. Le backend ne recalcule jamais le total depuis les prix enregistrés en base de données (`products`, `product_variations`, `variation_attributes`, `whole_sale_prices`).
- **Impact** : Un acheteur peut payer 1 FCFA (ou 1 €) pour un produit valant 500 000 FCFA.
- **Correction** : Toujours calculer le montant total côté serveur à partir des IDs produits/variations et quantités demandées, puis comparer avec le montant réellement encaissé par la passerelle.

#### 5. Webhooks de Paiement Non Signés (Absence de Vérification Cryptographique)
- **Fichiers** :
  - `akevas-api/app/Http/Controllers/Coins/HandleWebhookController.php`
  - `akevas-api/app/Http/Controllers/Product/Payment/HandleWebhookProductPaymentController.php`
- **Problème** : Aucune vérification de la signature HMAC (`X-Notch-Signature`) des webhooks NotchPay. De plus, `HandleWebhookController` utilise `$payload['amount']` (issu du corps de la requête) au lieu du montant retourné par l'API de vérification NotchPay.
- **Correction** : Vérifier systématiquement la signature HMAC du webhook avec le secret webhook configuré et n'utiliser que les montants/métadonnées validés côté serveur.

#### 6. Exposition Publique des Documents KYC (Cartes Nationales d'Identité)
- **Fichiers** :
  - `akevas-api/app/Http/Controllers/Seller/UpdateSellerController.php` (lignes 34–53)
  - `akevas-api/app/Http/Controllers/Seller/CreateSellerController.php` (lignes 28–33, 68)
- **Problème** : Les pièces d'identité (`identity_card_in_front`, `identity_card_in_back`, `identity_card_with_the_person`) sont stockées sur le disque `public` (`storage/app/public/cni/...` et `temp/...`), qui est exposé publiquement via `public/storage`.
- **Impact** : Fuite massive de données personnelles sensibles (CNI + selfies des vendeurs/livreurs) accessibles sans authentification.
- **Correction** : Déplacer tous les documents KYC sur un disque **privé** (`local` ou S3 privé) et les servir uniquement via une route protégée (`admin` ou propriétaire) avec contrôle d'accès.

#### 7. Secrets et Clés Exposés dans les Dépôts
- **Constatations** :
  - `akevas-api/database/sql_files/oauth_client.sql` est suivi par Git (`git ls-files`) et contient des identifiants/secrets de clients OAuth Passport.
  - `akevas-mobile/react-native-course-d0a2f-firebase-adminsdk-e2byj-3c4a39e1a5.json` (clé privée Admin SDK Firebase) est présent dans le dossier mobile.
  - `akevas-mobile/.env` est suivi par Git (`git ls-files`).
  - `akevas-api/app/Http/Controllers/Auth/LoginController.php` (lignes 286–293) écrit les **access tokens et refresh tokens en clair dans `laravel.log`** à chaque connexion.
- **Correction** : Retirer ces fichiers de Git, purger l'historique si nécessaire, **effectuer une rotation complète de toutes les clés** (Firebase Admin, OAuth clients, NotchPay, CoolPay, Stripe, APP_KEY) et supprimer immédiatement le `Log::info` contenant les tokens.

---

### 🟠 Failles Élevées (Priorité Haute — P1)

#### 8. Multiples Failles IDOR (Accès/Modification des Ressources d'Autrui)
Aucune Laravel **Policy** n'est définie (`AuthServiceProvider::$policies = []`). Plusieurs contrôleurs ne vérifient pas que la ressource appartient à l'utilisateur connecté :
- **`User\ShowOrderController::showOrder($id)`** : `Payment::where('order_id', $id)->first()` sans vérifier `user_id` → un client peut consulter les paiements/commandes de tous les autres clients.
- **`Seller\ProductController::putInTrash($id)` & `restoreProduct($id)`** (lignes 514–529) : `Product::find($id)` sans vérifier `shop_id` → un vendeur peut mettre à la corbeille ou restaurer les produits de ses concurrents.
- **`Seller\ProductController::getEditProduct($url)`** (lignes 531–535) : ne vérifie pas que le produit appartient à la boutique du vendeur.
- **`Delivery\OrderCompletedController::orderCompleted()` & `cancelOrder()`** (lignes 14–56) : un livreur peut marquer comme livrée ou annuler **n'importe quelle commande** de la plateforme sans vérification d'assignation.
- **`GET /api/v1/orders/towns`** (`routes/api.php:342`) : placé dans le groupe `auth:api` générique au lieu du groupe `scopes:delivery`.

#### 9. Configuration CORS Dangereuse + Faille CSRF sur les Cookies d'Authentification
- **Fichiers** :
  - `akevas-api/config/cors.php` (lignes 20–33)
  - `akevas-api/app/Http/Middleware/AttachAccessTokenFromCookieUser.php`
  - `akevas-api/app/Http/Controllers/Auth/LoginController.php` (lignes 294–315)
- **Problème** :
  - `allowed_origins` contient `'*'` en même temps que `'supports_credentials' => true` (et une erreur de syntaxe dans `'allowed_methods' => ['GET, POST, PUT, DELETE, OPTIONS', 'PATCH']`).
  - L'API lit automatiquement les tokens Passport depuis les cookies (`accessToken`, `accessTokenSeller`, `accessTokenDelivery`) posés avec `SameSite=None` et `domain=.akevas.com`, puis les injecte dans `Authorization: Bearer` — **sans aucune protection CSRF** sur le groupe `api`.
  - `AttachAccessTokenFromCookieUser` utilise `str_contains($host, 'seller.akevas.com')` sur le header `Origin` (facilement contournable par un domaine malveillant type `seller.akevas.com.evil.tld`, et `$host` peut être `null`).
- **Correction** : Retirer `'*'` de `allowed_origins`, lister uniquement les domaines exacts, corriger `allowed_methods`, et utiliser `SameSite=Lax` + CSRF (ou les sessions web natives de Laravel lors de la migration du frontend).

#### 10. Upload de Fichiers Non Validé (Risque XSS / RCE / DoS)
- **Fichiers** : `Seller\ProductController.php` (`store`, `update`), `Seller\UpdateSellerController.php` (`updateDocuments`, `updateGalerieImages`), `Seller\CreateSellerController.php` (`create`).
- **Problème** : Aucune validation MIME, extension ou taille (`image|mimes:jpeg,png,webp|max:2048`) sur les fichiers uploadés directement dans `public/storage`. `CreateSellerController::create` importe `NewSellerRequest` mais ne l'utilise pas dans la signature (`Request $request`).
- **Impact** : Possibilité d'uploader des fichiers SVG malveillants (XSS stocké), des scripts exécutables selon la config serveur, ou des fichiers géants saturant le disque.

#### 11. Endpoints Publics Dangereux (DoS & Spam)
- `GET /api/resize/products` (`ResizeAllProductImageController`) : **public**, sans authentification ! Charge tous les produits (`Product::all()`) et dispatch un job de redimensionnement pour chacun → déni de service trivial sur la file d'attente et le CPU.
- `GET /api/send/notification` (`SendNotificationController`) : route de test (`"Hello, my name is John Doe"`) laissée publique en production.
- `POST /api/notifications/welcome` (`NotificationController`) : **sans authentification ni rate limiting** → abus de notifications push Expo.
- `GET /api/search/{query}/{userId}` (`SearchController`) : public, accepte un `$userId` arbitraire dans l'URL et écrit dans la table `histories` pour cet utilisateur → pollution de l'historique d'autres utilisateurs.

---

### 🟡 Failles Moyennes & Faiblesses de Sécurité (P2)

1. **Contournement du Rate Limiting Auth (`RouteServiceProvider.php:28`)** : Fait confiance au header `CF-Connecting-IP` sans vérifier que la requête provient réellement de Cloudflare (spoofing d'IP trivial).
2. **Faiblesses sur le Reset Password (`ForgotPasswordController.php`)** :
   - OTP généré avec `rand()` au lieu de `random_int()`.
   - OTP stocké en clair en base.
   - `resetPassword()` ne vérifie pas l'expiration du `temp_token` et **ne révoque pas les tokens Passport actifs** après changement de mot de passe.
   - Énumération d'utilisateurs sur `login`, `sendForgotPasswordOtp`, `verifyOtp`, `resetPassword`.
3. **Absence de Validation sur les Entrées** :
   - `ProfileController::updateUser()` : aucune validation sur `email`, `phone_number`, `userName`.
   - `RegisterController::register()` : pas de vérification d'unicité (`unique:users`) ni de longueur minimale de mot de passe.
   - `Admin\GiveCoinsController::giveCoins()` : aucune validation du montant (peut être négatif ou nul), aucune trace d'audit dans `payments`.
4. **Conditions de Course (Race Conditions)** :
   - `BoostShopController::boost()` vérifie et décrémente `$shop->coins` sans transaction DB ni `lockForUpdate()` (double dépense possible en requêtes parallèles).
   - Décrémentation de stock sans verrouillage atomique (`decrement()` avec vérification `>= quantity`).
5. **Fuite d'Erreurs Internes** : De nombreux contrôleurs retournent `$e->getMessage()` ou l'objet `$e` brut en JSON (500) au client.

---

## 3. Bugs Critiques & Dette Technique de l'API

En plus des failles de sécurité, l'analyse a relevé plusieurs bugs et problèmes d'architecture qui compromettent la stabilité du socle :

| Catégorie | Fichier | Problème |
|---|---|---|
| **Migration cassée** | `database/migrations/2025_03_15_082646_create_shop_reviews_table copy.php` | Fichier de migration dupliqué (fait planter `migrate:fresh`). |
| **Config Passport cassée** | `app/Providers/AuthServiceProvider.php:36-41` | `Passport::personalAccessClient()` est appelé deux fois de suite (le secret écrase l'ID). De plus, `laravel/sanctum` est installé mais inutilisé. |
| **Bug Login Google** | `app/Http/Controllers/Auth/LoginController.php:51-56, 189-226` | `checkGoogleLogin` **écrase le mot de passe** de l'utilisateur à chaque connexion Google. `loginWithGoogle` appelle `->plainTextToken` (syntaxe Sanctum) sur un modèle Passport. |
| **Bug Login local/staging** | `app/Http/Controllers/Auth/LoginController.php:260-294` | `$cookieNameAccess` et `$cookieNameRefresh` ne sont définis que si `APP_ENV === 'production'` → crash en local/staging. |
| **Webhooks cassés** | `HandleWebhookProductPaymentController.php` & `HandleWebhookController.php` | Classes `Order` et `Product` non importées, variables `$quantity` / `$price` non définies, `return $order;` dans la boucle `foreach` de `multipleOrder()` (arrête au 1er produit). |
| **Boucle infinie Queue** | `app/Jobs/PaymentProcessingJob.php:62-69` | Si un paiement CoolPay reste `PENDING`, le job se relance toutes les 15 secondes **indéfiniment** (aucune limite de tentatives/timeout). |
| **Cache de config cassé** | 22 occurrences de `env(...)` dans `app/` | Utiliser `env()` hors de `config/` renvoie `null` dès qu'on exécute `php artisan config:cache` en production. |
| **Types SQL & Perf** | `ProductListController.php`, `ProductByCategoryController.php` | Les prix sont stockés en `VARCHAR` (obligeant à faire `CAST(product_price AS DECIMAL(10,2))`), ce qui empêche l'utilisation d'index MySQL. |
| **Routes dupliquées / mortes** | `routes/api.php:286-287`, `AuthController.php` | `GET /admin/all/categories` déclaré 2 fois ; `AuthController::refresh` utilise un ancien cookie `level_token` et `$user->role` (qui est une relation, pas une string). |
| **Absence de tests** | `akevas-api/tests/` | Aucun test automatisé sur les flux critiques (auth, paiements, commandes, droits d'accès). |

---

## 4. Impact sur la Migration du Frontend (React → Laravel)

Migrer `Akevas-frontend` (React) vers Laravel est une **excellente décision stratégique** pour ce projet :
1. **Unification du socle** : `akevas-api` est déjà en Laravel 10. Intégrer le frontend web (Vitrine Client + Back-office Admin) directement dans Laravel (via **Blade + Livewire/Alpine.js** ou **Inertia.js**) supprime la complexité des cookies cross-domain (`SameSite=None`), du CORS complexe et du bricolage `SeoBridgeController`.
2. **SEO natif** : Les pages produits (`/produit/{url}`), catégories (`/c/{url}`), et boutiques (`/shop/{id}`) seront rendues côté serveur (SSR natif Blade), résolvant instantanément les problèmes de référencement.
3. **Sécurité simplifiée pour le Web** : Le frontend web Laravel utilisera l'authentification par **session Laravel (`guard: web`) avec protection CSRF native**, éliminant les failles liées aux tokens Passport injectés par cookie.
4. **Attention à `akevas-mobile` (et `seller`/`delivery`)** : L'application mobile Expo (`akevas-mobile`) ainsi que les espaces vendeur/livreur continuent de consommer `akevas-api` via Bearer Token. Il faut donc **conserver et sécuriser les endpoints API** tout en partageant la logique métier (Services, Repositories, Models, Policies) entre les contrôleurs Web et les contrôleurs API.

---

## 5. Plan d'Action Recommandé (Feuille de Route)

### Phase 0 — Urgences Sécurité (Avant toute nouvelle fonctionnalité)
1. **Corriger `linkGoogleWithPhone`** : forcer `role_id = 3` et retirer `role_id` de `User::$fillable`.
2. **Désactiver/Supprimer les failles financières** :
   - Supprimer `POST /api/v1/success/payment`.
   - Supprimer ou sécuriser `POST /api/v1/validate/payment/coins` (vérification serveur obligatoire).
   - Recalculer tous les montants côté serveur depuis la base de données dans tous les contrôleurs de paiement (CoolPay, NotchPay, Stripe).
   - Ajouter la vérification de signature HMAC sur les webhooks NotchPay et corriger les bugs de `HandleWebhookProductPaymentController`.
3. **Sécuriser les fichiers sensibles & secrets** :
   - Déplacer les CNI (`cni/*`) hors du disque `public` vers un disque privé avec contrôleur autorisé.
   - Supprimer le logging des `accessToken`/`refreshToken` dans `LoginController.php`.
   - Retirer `oauth_client.sql`, `akevas-mobile/.env` et la clé Firebase Admin SDK de Git, puis **régénérer toutes les clés/secrets**.
4. **Fermer les routes publiques dangereuses** :
   - Protéger (admin uniquement) ou supprimer `GET /api/resize/products` et `GET /api/send/notification`.
   - Ajouter un rate limiter sur `POST /api/notifications/welcome`.
   - Ne plus accepter `$userId` dans l'URL de `SearchController::search`.

### Phase 1 — Durcissement & Assainissement de l'API
1. **Autorisation (Policies)** : Créer des `Policy` Laravel pour `Product`, `Shop`, `Order`, `Payment` et corriger tous les IDOR (`ShowOrderController`, `ProductController`, `OrderCompletedController`).
2. **Validation stricte (FormRequests)** : Créer des `FormRequest` dédiés pour tous les endpoints d'écriture et tous les uploads d'images (`image|mimes:jpeg,png,webp|max:2048`).
3. **CORS & Auth** : Nettoyer `config/cors.php` (retirer `*`), corriger `AuthServiceProvider` (Passport), retirer `laravel/sanctum`, sécuriser `ForgotPasswordController` (`random_int`, expiration `temp_token`, révocation des tokens).
4. **Fiabilité** : Supprimer la migration dupliquée `copy.php`, remplacer les 22 appels `env()` par `config()`, borner les retries de `PaymentProcessingJob`, utiliser des transactions + `lockForUpdate()` pour les coins et les stocks.
5. **Tests de sécurité (PHPUnit/Pest)** : Écrire des Feature Tests couvrant les accès par rôle, les IDOR, et les paiements.

### Phase 2 — Migration du Frontend React (`Akevas-frontend`) vers Laravel
1. **Choisir l'architecture Frontend Laravel** :
   - **Vitrine Client** : Blade + Tailwind CSS + Alpine.js (ou Livewire) pour un SEO optimal et une légèreté maximale.
   - **Back-office Admin** : Laravel Blade/Livewire ou **FilamentPHP** (gain de temps énorme pour les CRUD produits, boutiques, livreurs, commandes, avis, villes/quartiers).
2. **Découpler la logique métier** : Extraire la logique des contrôleurs API vers des classes `Service` / `Action` réutilisables aussi bien par les contrôleurs Web Laravel que par l'API mobile.
3. **Migrer par module** : Auth & Profil → Catalogue & Recherche → Panier & Checkout sécurisé → Espace Client → Back-office Admin → Suppression de `SeoBridgeController`.
