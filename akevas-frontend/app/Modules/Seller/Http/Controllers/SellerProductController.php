<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\GeoApiService;
use App\Core\Services\SellerApiService;
use App\Core\Support\ProductNormalizer;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SellerProductController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
        private readonly GeoApiService $geo,
    ) {}

    public function index(Request $request): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $isSeller = (int) ($sellerData['isSeller'] ?? 0);
        $storeState = (string) ($shop['state'] ?? '0');
        $isSellerValidated = $this->isSellerValidated($sellerData);
        $rejectedCount = (int) ($sellerData['last_feedbacks_product_verification'] ?? 0);

        $isTrash = $request->query('s') === '1';
        $isRejected = $request->query('r') === '1';
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $products = [];
        if ($isSellerValidated) {
            if ($isTrash) {
                $products = $this->sellers->getTrashProducts();
            } elseif ($isRejected) {
                $products = $this->sellers->getRejectedProducts();
            } else {
                $products = $this->sellers->getProducts();
            }
        }

        // Normalisation légère pour le rendu cartes + filtrage instantané côté client (Alpine)
        $normalizedProducts = array_map(function (array $product) use ($isRejected): array {
            $variations = is_array($product['variations'] ?? null) ? array_values($product['variations']) : [];
            $isVariable = count($variations) > 0;
            $isWholesale = !empty($product['isWholeSale']) || !empty($product['is_wholesale']);
            $isRejet = $isRejected || !empty($product['isRejet']);

            // Résoudre l'image d'affichage : priorité à une image de variation si produit varié
            $displayImage = null;
            if ($isVariable) {
                foreach ($variations as $variation) {
                    if (!empty($variation['images']) && is_array($variation['images'])) {
                        foreach ($variation['images'] as $img) {
                            $candidate = is_array($img) ? ($img['path'] ?? $img['image_path'] ?? $img['url'] ?? null) : $img;
                            $valid = ProductNormalizer::validImageUrl($candidate);
                            if ($valid !== null) {
                                $displayImage = $valid;
                                break 2;
                            }
                        }
                    }
                }
            }
            if ($displayImage === null) {
                $displayImage = ProductNormalizer::validImageUrl($product['product_profile'] ?? null)
                    ?? asset('images/favicon.png');
            }

            // Résoudre le statut (fidèle à ProductListOverview.tsx)
            $rawStatus = $product['status'] ?? $product['state'] ?? 0;
            $isActiveStatus = ($rawStatus === true || $rawStatus === 1 || $rawStatus === '1' || $rawStatus === 'active');
            $qty = (int) ($product['product_quantity'] ?? 0);

            if ($isRejet) {
                $statusKey = 'rejected';
            } elseif (!$isActiveStatus) {
                $statusKey = 'draft';
            } elseif (!$isVariable && $qty <= 0) {
                $statusKey = 'out_of_stock';
            } else {
                $statusKey = 'active';
            }

            // Catégories
            $categories = is_array($product['product_categories'] ?? null)
                ? array_values(array_filter($product['product_categories'], 'is_array'))
                : [];

            // Message de rejet
            $feedbackMessage = '';
            if (is_array($product['feedbacks'] ?? null)) {
                $feedbackMessage = (string) ($product['feedbacks']['message'] ?? '');
            } elseif (is_string($product['feedbacks'] ?? null)) {
                $feedbackMessage = $product['feedbacks'];
            } elseif (is_array($product['feedback'] ?? null)) {
                $feedbackMessage = (string) ($product['feedback']['message'] ?? '');
            } elseif (is_string($product['feedback'] ?? null)) {
                $feedbackMessage = $product['feedback'];
            }

            return [
                'id' => (string) ($product['id'] ?? ''),
                'product_name' => (string) ($product['product_name'] ?? 'Produit'),
                'product_url' => (string) ($product['product_url'] ?? ($product['id'] ?? '')),
                'product_price' => (float) ($product['product_price'] ?? 0),
                'product_quantity' => $qty,
                'display_image' => $displayImage,
                'is_variable' => $isVariable,
                'is_wholesale' => $isWholesale,
                'is_rejet' => $isRejet,
                'status_key' => $statusKey,
                'categories' => array_map(fn (array $cat) => [
                    'id' => (string) ($cat['id'] ?? ''),
                    'category_name' => (string) ($cat['category_name'] ?? $cat['name'] ?? ''),
                ], $categories),
                'feedback_message' => trim($feedbackMessage),
                'created_at' => (string) ($product['created_at'] ?? ''),
            ];
        }, $products);

        // Filtrage initial côté serveur pour cohérence si rechargé avec ?q=... ou ?status=...
        $filteredProducts = $normalizedProducts;
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filteredProducts = array_values(array_filter($filteredProducts, function (array $product) use ($needle): bool {
                if (str_contains(mb_strtolower($product['product_name']), $needle)) {
                    return true;
                }
                foreach ($product['categories'] as $cat) {
                    if (str_contains(mb_strtolower($cat['category_name']), $needle)) {
                        return true;
                    }
                }

                return false;
            }));
        }

        if ($statusFilter !== 'all' && !$isTrash && !$isRejected) {
            $filteredProducts = array_values(array_filter(
                $filteredProducts,
                fn (array $product): bool => $product['status_key'] === $statusFilter,
            ));
        }

        return view('modules.seller.products.index', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'isSeller' => $isSeller,
            'isSellerValidated' => $isSellerValidated,
            'storeState' => $storeState,
            'rejectedCount' => $rejectedCount,
            'products' => $filteredProducts,
            'allProducts' => $normalizedProducts,
            'isTrash' => $isTrash,
            'isRejected' => $isRejected,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'clientDomain' => (string) config('akevas.domains.client'),
        ]);
    }

    public function subCategories(Request $request): JsonResponse
    {
        $raw = $request->query('categories', '');
        $ids = [];
        if (is_array($raw)) {
            $ids = $raw;
        } elseif (is_string($raw) && trim($raw) !== '') {
            $ids = explode(',', $raw);
        }

        $ids = array_values(array_filter(array_map('intval', $ids), fn (int $id) => $id > 0));
        $genderId = (int) $request->query('gender', 0);

        if (empty($ids) || $genderId <= 0) {
            return response()->json(['categories' => []]);
        }

        return response()->json([
            'categories' => $this->sellers->getSubCategories($ids, $genderId),
        ]);
    }

    public function attributeValuesByGroup(string $attributeId): JsonResponse
    {
        $id = (int) $attributeId;
        if ($id <= 0) {
            return response()->json(['groups' => []]);
        }

        return response()->json([
            'groups' => $this->sellers->getAttributeValueByGroup($id),
        ]);
    }

    public function create(Request $request): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $isSeller = (int) ($sellerData['isSeller'] ?? 0);
        $storeState = (string) ($shop['state'] ?? '0');

        if (!$this->isSellerValidated($sellerData)) {
            return view('modules.seller.products.form', [
                'mode' => 'create',
                'sellerData' => $sellerData,
                'shop' => $shop,
                'coins' => (int) ($shop['coins'] ?? 0),
                'isSeller' => $isSeller,
                'isSellerValidated' => false,
                'storeState' => $storeState,
                'product' => null,
                'towns' => [],
                'formConfig' => [],
            ]);
        }

        $towns = $this->geo->getTowns();
        $attributeSets = $this->sellers->getAttributeValues(1);
        $availableAttributes = $this->sellers->getAttributeByCategory();
        $colors = $this->extractColors($attributeSets);

        $typeParam = $request->query('type');
        $saleParam = $request->query('sale');
        $isOnlyWholeParam = $request->query('isOnlyWhole');

        $hasInitialChoice = in_array($typeParam, ['simple', 'variable'], true) && $saleParam !== null;

        $formConfig = [
            'mode' => 'create',
            'submitUrl' => route('seller.products.store'),
            'cancelUrl' => route('seller.products.index'),
            'categoriesUrlTemplate' => url('/_seller/categories-by-gender/__GENDER__'),
            'subCategoriesUrl' => route('seller.products.sub-categories'),
            'attributeValuesUrlTemplate' => url('/_seller/products/attribute-values/__ATTR__'),
            'showTypeModal' => !$hasInitialChoice,
            'productType' => in_array($typeParam, ['simple', 'variable'], true) ? $typeParam : 'simple',
            'isWholesale' => $saleParam !== null ? ($saleParam === '1') : null,
            'isOnlyWhole' => $isOnlyWholeParam !== null ? ($isOnlyWholeParam === '1') : null,
            'colors' => $colors,
            'availableAttributes' => $availableAttributes,
            'towns' => $towns,
            'initialCategories' => [],
            'initialSubCategories' => [],
            'initialAttributeGroups' => [],
            'product' => [
                'id' => null,
                'name' => '',
                'price' => '',
                'stock' => '',
                'description' => '',
                'gender' => 0,
                'whatsapp_number' => (string) ($shop['phone_number'] ?? $sellerData['phone_number'] ?? ''),
                'city' => '',
                'categories' => [],
                'sub_categories' => [],
                'wholesale_prices' => [['min_quantity' => 10, 'wholesale_price' => 0]],
                'featured_image_url' => null,
                'existing_images' => [],
                'attribute_type' => null,
                'attribute_id' => null,
                'global_color_price' => 0,
                'variation_frames' => [],
                'attribute_value_prices' => (object) [],
                'attribute_value_wholesale_prices' => (object) [],
            ],
        ];

        return view('modules.seller.products.form', [
            'mode' => 'create',
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'isSeller' => $isSeller,
            'isSellerValidated' => true,
            'storeState' => $storeState,
            'product' => null,
            'towns' => $towns,
            'formConfig' => $formConfig,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        if (!$this->isSellerValidated($sellerData)) {
            return $this->blockedSellerResponse($request);
        }

        $productType = $request->input('type') === 'variable' ? 'variable' : 'simple';
        $isWholesale = $request->input('is_wholesale') === '1' || $request->input('is_wholesale') === true || $request->input('sale_mode') === 'wholesale';
        $isOnlyWhole = $request->input('is_only_wholesale') === '1' || $request->input('is_only_wholesale') === true;

        // Compatibilité avec anciens champs éventuels
        $gender = $request->input('product_gender', $request->input('gender_id'));
        $rawCategories = $request->input('categories', []);
        if ((!is_array($rawCategories) || empty($rawCategories)) && $request->filled('category_id')) {
            $rawCategories = [$request->input('category_id')];
        }
        $rawSubCategories = $request->input('sub_categories', []);

        $rules = [
            'product_name' => ['required', 'string', 'max:255'],
            'product_description' => ['required', 'string', 'max:5000'],
            'type' => ['nullable', 'in:simple,variable'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'product_residence' => ['nullable', 'string', 'max:40'],
            'wholesale_prices' => ['nullable', 'string'],
            'product_profile' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array', 'max:15'],
            'images.*' => ['image', 'max:5120'],
        ];

        if ($productType === 'simple') {
            $rules['product_quantity'] = ['required', 'integer', 'min:0'];
            $rules['product_price'] = ($isWholesale && $isOnlyWhole)
                ? ['nullable', 'numeric', 'min:0']
                : ['required', 'numeric', 'min:0'];
        } else {
            $rules['variations'] = ['required', 'string'];
        }

        $messages = [
            'product_name.required' => 'Le nom du produit est obligatoire.',
            'product_description.required' => 'La description du produit est obligatoire.',
            'product_price.required' => 'Le prix du produit est obligatoire.',
            'product_quantity.required' => 'La quantité de stock est obligatoire.',
            'variations.required' => 'Veuillez configurer au moins une variation.',
            'product_profile.image' => 'La photo mise en avant doit être une image valide.',
            'images.*.image' => 'Chaque fichier de la galerie doit être une image valide.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $this->errorResponse($request, $validator->errors()->first(), $validator->errors()->toArray(), 422);
        }

        $categories = is_array($rawCategories)
            ? array_values(array_filter(array_map('strval', $rawCategories), fn (string $v) => $v !== ''))
            : [];
        $subCategories = is_array($rawSubCategories)
            ? array_values(array_filter(array_map('strval', $rawSubCategories), fn (string $v) => $v !== ''))
            : [];

        $fields = [
            'product_name' => (string) $request->input('product_name'),
            'product_description' => (string) $request->input('product_description'),
            'type' => $productType,
            'product_gender' => $gender !== null && $gender !== '' ? (string) $gender : null,
            'whatsapp_number' => $request->input('whatsapp_number'),
            'product_residence' => $request->input('product_residence'),
            'is_wholesale' => $isWholesale ? '1' : '0',
            'is_only_wholesale' => $isOnlyWhole ? '1' : '0',
            'product_price' => $request->input('product_price'),
            'product_quantity' => $request->input('product_quantity'),
            'categories' => $categories,
            'sub_categories' => $subCategories,
        ];

        if ($isWholesale && $request->filled('wholesale_prices')) {
            $fields['wholesale_prices'] = (string) $request->input('wholesale_prices');
        }

        if ($productType === 'variable' && $request->filled('variations')) {
            $fields['variations'] = (string) $request->input('variations');
        }

        $files = [];
        if ($request->hasFile('product_profile')) {
            $files['product_profile'] = $request->file('product_profile');
        }
        if ($request->hasFile('images')) {
            $files['images'] = $request->file('images');
        }

        // Récupérer et valider les images de variations dynamiques color_{colorId}_image_{idx}
        foreach ($request->allFiles() as $key => $file) {
            if (is_string($key) && preg_match('/^color_\d+_image_\d+$/', $key) && $file instanceof UploadedFile) {
                $fileValidator = Validator::make(['file' => $file], ['file' => ['image', 'max:5120']]);
                if ($fileValidator->fails()) {
                    return $this->errorResponse($request, 'Une image de variation est invalide ou trop volumineuse (max 5 Mo).', [$key => $fileValidator->errors()->all()], 422);
                }
                $files[$key] = $file;
            }
        }

        $response = $this->sellers->addProduct($fields, $files);
        if ($response->failed()) {
            $message = $response->firstError() ?? $response->message ?? 'Erreur lors de la création du produit.';

            return $this->errorResponse($request, $message, $response->errors, $response->status >= 400 ? $response->status : 422);
        }

        $successMessage = 'Produit créé avec succès. Il sera examiné avant publication.';
        if ($request->expectsJson()) {
            session()->flash('success', $successMessage);

            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'redirect' => route('seller.products.index'),
            ], 201);
        }

        return redirect()->route('seller.products.index')->with('success', $successMessage);
    }

    public function edit(string $url): View|RedirectResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $isSeller = (int) ($sellerData['isSeller'] ?? 0);
        $storeState = (string) ($shop['state'] ?? '0');

        if (!$this->isSellerValidated($sellerData)) {
            return view('modules.seller.products.form', [
                'mode' => 'edit',
                'sellerData' => $sellerData,
                'shop' => $shop,
                'coins' => (int) ($shop['coins'] ?? 0),
                'isSeller' => $isSeller,
                'isSellerValidated' => false,
                'storeState' => $storeState,
                'product' => null,
                'towns' => [],
                'formConfig' => [],
            ]);
        }

        $raw = $this->sellers->getEditProduct($url);
        if ($raw === null) {
            return redirect()->route('seller.products.index')
                ->withErrors(['product' => 'Produit introuvable.']);
        }

        $product = is_array($raw['product'] ?? null) ? $raw['product'] : $raw;
        $towns = $this->geo->getTowns();
        $attributeSets = $this->sellers->getAttributeValues(1);
        $availableAttributes = $this->sellers->getAttributeByCategory();
        $colors = $this->extractColors($attributeSets);

        // Parent & child categories
        $parentCategories = is_array($product['parent_category'] ?? null) ? $product['parent_category'] : [];
        $childCategories = is_array($product['child_category'] ?? null) ? $product['child_category'] : [];
        $parentIds = array_values(array_filter(array_map(fn ($c) => (int) ($c['id'] ?? 0), $parentCategories)));
        $childIds = array_values(array_filter(array_map(fn ($c) => (int) ($c['id'] ?? 0), $childCategories)));

        // Genre initial (depuis product_gender ou déduit des catégories parentes comme EditProductPage.tsx)
        $initialGender = (int) ($product['product_gender'] ?? 0);
        if ($initialGender <= 0 && !empty($parentCategories)) {
            $names = mb_strtolower(implode(' ', array_map(fn ($c) => (string) ($c['category_name'] ?? ''), $parentCategories)));
            if (str_contains($names, 'femme')) {
                $initialGender = 2;
            } elseif (str_contains($names, 'homme')) {
                $initialGender = 1;
            } elseif (str_contains($names, 'enfant')) {
                $initialGender = 3;
            } else {
                $initialGender = 4;
            }
        }

        // Ville initiale par correspondance de nom avec $towns
        $cityId = '';
        $residence = trim((string) ($product['residence'] ?? ''));
        if ($residence !== '') {
            if (ctype_digit($residence)) {
                $cityId = $residence;
            } else {
                $needle = mb_strtolower($residence);
                foreach ($towns as $town) {
                    if (mb_strtolower(trim((string) ($town['town_name'] ?? ''))) === $needle) {
                        $cityId = (string) ($town['id'] ?? '');
                        break;
                    }
                }
            }
        }

        // Préchargement des catégories et sous-catégories
        $initialCategories = $initialGender > 0 ? $this->sellers->getCategoryByGender($initialGender) : [];
        $initialSubCategories = ($initialGender > 0 && !empty($parentIds))
            ? $this->sellers->getSubCategories($parentIds, $initialGender)
            : [];

        // Variations existantes
        $rawVariations = is_array($product['variations'] ?? null) ? array_values($product['variations']) : [];
        $hasVariations = count($rawVariations) > 0;
        $productType = $hasVariations ? 'variable' : 'simple';

        $attributeType = null;
        $attributeId = null;
        $initialAttributeGroups = [];
        $globalColorPrice = 0;
        $attributeValuePrices = [];
        $attributeValueWholesalePrices = [];
        $variationFrames = [];

        if ($hasVariations) {
            $firstVar = $rawVariations[0];
            $isColorOnly = !empty($firstVar['isColorOnly']);
            $attributeType = $isColorOnly ? 'colorOnly' : 'colorAndAttribute';

            if (!$isColorOnly && !empty($firstVar['attributes']) && is_array($firstVar['attributes'])) {
                $firstGroup = (string) ($firstVar['attributes'][0]['group'] ?? '');
                foreach ($availableAttributes as $attr) {
                    $catName = (string) ($attr['category_name'] ?? '');
                    $attrName = (string) ($attr['attribute_name'] ?? '');
                    if (($firstGroup !== '' && $catName === $firstGroup) || str_contains(mb_strtolower($attrName), 'taille')) {
                        $attributeId = (int) ($attr['attribute_id'] ?? 0);
                        break;
                    }
                }
                if (!$attributeId && !empty($availableAttributes[0]['attribute_id'])) {
                    $attributeId = (int) $availableAttributes[0]['attribute_id'];
                }
                if ($attributeId > 0) {
                    $initialAttributeGroups = $this->sellers->getAttributeValueByGroup($attributeId);
                }
            }

            // Indexer les valeurs d'attribut par value pour retrouver attribute_value_id depuis ProductEditResource
            $attrValueIdByName = [];
            foreach ($initialAttributeGroups as $group) {
                foreach ($group['values'] ?? [] as $val) {
                    $key = mb_strtolower(trim((string) ($val['value'] ?? '')));
                    if ($key !== '') {
                        $attrValueIdByName[$key] = (int) ($val['id'] ?? 0);
                    }
                }
            }

            foreach ($rawVariations as $var) {
                $sizes = [];
                if (!empty($var['attributes']) && is_array($var['attributes'])) {
                    foreach ($var['attributes'] as $attr) {
                        $valLabel = (string) ($attr['value'] ?? $attr['label'] ?? '');
                        $resolvedAttrId = $attrValueIdByName[mb_strtolower(trim($valLabel))] ?? (int) ($attr['id'] ?? 0);
                        $priceVal = (float) ($attr['price'] ?? 0);
                        $wpList = is_array($attr['wholesale_prices'] ?? null) ? array_values($attr['wholesale_prices']) : [];

                        $sizes[] = [
                            'id' => $resolvedAttrId,
                            'name' => $valLabel,
                            'quantity' => (int) ($attr['quantity'] ?? 0),
                            'price' => $priceVal,
                            'wholesalePrices' => $wpList,
                        ];

                        if ($resolvedAttrId > 0) {
                            if (!isset($attributeValuePrices[$resolvedAttrId])) {
                                $attributeValuePrices[$resolvedAttrId] = $priceVal;
                            }
                            if (!empty($wpList) && !isset($attributeValueWholesalePrices[$resolvedAttrId])) {
                                $attributeValueWholesalePrices[$resolvedAttrId] = $wpList;
                            }
                        }
                    }
                }

                $existingVarImages = [];
                if (!empty($var['images']) && is_array($var['images'])) {
                    foreach ($var['images'] as $img) {
                        if (is_string($img) && trim($img) !== '') {
                            $existingVarImages[] = ['type' => 'existing', 'url' => $img, 'id' => null];
                        } elseif (is_array($img)) {
                            $imgUrl = $img['path'] ?? $img['image_path'] ?? $img['url'] ?? null;
                            if (is_string($imgUrl) && trim($imgUrl) !== '') {
                                $existingVarImages[] = ['type' => 'existing', 'url' => $imgUrl, 'id' => $img['id'] ?? null];
                            }
                        }
                    }
                }

                $variationFrames[] = [
                    'id' => (string) ($var['id'] ?? ('frame-'.uniqid())),
                    'isNew' => false,
                    'color' => [
                        'id' => (int) ($var['color']['id'] ?? 0),
                        'name' => (string) ($var['color']['name'] ?? ''),
                        'hex' => (string) ($var['color']['hex'] ?? '#000000'),
                    ],
                    'sizes' => $sizes,
                    'images' => $existingVarImages,
                    'quantity' => $isColorOnly ? (int) ($var['quantity'] ?? 0) : 0,
                    'price' => $isColorOnly ? (float) ($var['price'] ?? 0) : 0,
                    'isColorOnly' => $isColorOnly,
                ];
            }

            if ($isColorOnly && !empty($variationFrames)) {
                $globalColorPrice = (float) ($variationFrames[0]['price'] ?? 0);
            }
        }

        // Images galerie existantes
        $existingImages = [];
        if (!empty($product['product_images']) && is_array($product['product_images'])) {
            foreach ($product['product_images'] as $img) {
                if (is_array($img)) {
                    $path = $img['path'] ?? $img['image_path'] ?? $img['url'] ?? null;
                    if (is_string($path) && trim($path) !== '') {
                        $existingImages[] = [
                            'id' => $img['id'] ?? null,
                            'url' => $path,
                        ];
                    }
                } elseif (is_string($img) && trim($img) !== '') {
                    $existingImages[] = ['id' => null, 'url' => $img];
                }
            }
        }

        // Paliers prix de gros
        $wholesalePrices = is_array($product['productWholeSales'] ?? null) && !empty($product['productWholeSales'])
            ? array_values(array_map(fn ($wp) => [
                'min_quantity' => (int) ($wp['min_quantity'] ?? 10),
                'wholesale_price' => (float) ($wp['wholesale_price'] ?? 0),
            ], $product['productWholeSales']))
            : [['min_quantity' => 10, 'wholesale_price' => 0]];

        $isWholesale = !empty($product['isWholeSale']) || !empty($product['is_wholesale']);
        $isOnlyWhole = !empty($product['is_only_wholesale']);

        $formConfig = [
            'mode' => 'edit',
            'submitUrl' => route('seller.products.update', (string) ($product['id'] ?? '')),
            'cancelUrl' => route('seller.products.index'),
            'categoriesUrlTemplate' => url('/_seller/categories-by-gender/__GENDER__'),
            'subCategoriesUrl' => route('seller.products.sub-categories'),
            'attributeValuesUrlTemplate' => url('/_seller/products/attribute-values/__ATTR__'),
            'showTypeModal' => false,
            'productType' => $productType,
            'isWholesale' => $isWholesale,
            'isOnlyWhole' => $isOnlyWhole,
            'colors' => $colors,
            'availableAttributes' => $availableAttributes,
            'towns' => $towns,
            'initialCategories' => $initialCategories,
            'initialSubCategories' => $initialSubCategories,
            'initialAttributeGroups' => $initialAttributeGroups,
            'product' => [
                'id' => $product['id'] ?? null,
                'name' => (string) ($product['product_name'] ?? ''),
                'price' => $product['product_price'] !== null ? (string) $product['product_price'] : '',
                'stock' => $product['product_quantity'] !== null ? (string) $product['product_quantity'] : '',
                'description' => (string) ($product['product_description'] ?? ''),
                'gender' => $initialGender,
                'whatsapp_number' => (string) ($product['whatsapp_number'] ?? ''),
                'city' => $cityId,
                'categories' => $parentIds,
                'sub_categories' => $childIds,
                'wholesale_prices' => $wholesalePrices,
                'featured_image_url' => ProductNormalizer::validImageUrl($product['product_profile'] ?? null),
                'existing_images' => $existingImages,
                'attribute_type' => $attributeType,
                'attribute_id' => $attributeId,
                'global_color_price' => $globalColorPrice,
                'variation_frames' => $variationFrames,
                'attribute_value_prices' => (object) $attributeValuePrices,
                'attribute_value_wholesale_prices' => (object) $attributeValueWholesalePrices,
            ],
        ];

        return view('modules.seller.products.form', [
            'mode' => 'edit',
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'isSeller' => $isSeller,
            'isSellerValidated' => true,
            'storeState' => $storeState,
            'product' => $product,
            'towns' => $towns,
            'formConfig' => $formConfig,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        if (!$this->isSellerValidated($sellerData)) {
            return $this->blockedSellerResponse($request);
        }

        $productType = $request->input('type') === 'variable' ? 'variable' : 'simple';
        $isWholesale = $request->input('is_wholesale') === '1' || $request->input('is_wholesale') === true || $request->input('sale_mode') === 'wholesale';
        $isOnlyWhole = $request->input('is_only_wholesale') === '1' || $request->input('is_only_wholesale') === true;

        $gender = $request->input('product_gender', $request->input('gender_id'));
        $rawCategories = $request->input('categories', []);
        if ((!is_array($rawCategories) || empty($rawCategories)) && $request->filled('category_id')) {
            $rawCategories = [$request->input('category_id')];
        }
        $rawSubCategories = $request->input('sub_categories', []);

        $rules = [
            'product_name' => ['required', 'string', 'max:255'],
            'product_description' => ['required', 'string', 'max:5000'],
            'type' => ['nullable', 'in:simple,variable'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'product_residence' => ['nullable', 'string', 'max:40'],
            'wholesale_prices' => ['nullable', 'string'],
            'images_to_delete' => ['nullable', 'string'],
            'variation_images_to_delete' => ['nullable', 'string'],
            'variations' => ['nullable', 'string'],
            'product_profile' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array', 'max:15'],
            'images.*' => ['image', 'max:5120'],
        ];

        if ($productType === 'simple') {
            $rules['product_quantity'] = ['required', 'integer', 'min:0'];
            $rules['product_price'] = ($isWholesale && $isOnlyWhole)
                ? ['nullable', 'numeric', 'min:0']
                : ['required', 'numeric', 'min:0'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'product_name.required' => 'Le nom du produit est obligatoire.',
            'product_description.required' => 'La description du produit est obligatoire.',
            'product_price.required' => 'Le prix du produit est obligatoire.',
            'product_quantity.required' => 'La quantité de stock est obligatoire.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($request, $validator->errors()->first(), $validator->errors()->toArray(), 422);
        }

        $categories = is_array($rawCategories)
            ? array_values(array_filter(array_map('strval', $rawCategories), fn (string $v) => $v !== ''))
            : [];
        $subCategories = is_array($rawSubCategories)
            ? array_values(array_filter(array_map('strval', $rawSubCategories), fn (string $v) => $v !== ''))
            : [];

        $fields = [
            'product_name' => (string) $request->input('product_name'),
            'product_description' => (string) $request->input('product_description'),
            'type' => $productType,
            'product_gender' => $gender !== null && $gender !== '' ? (string) $gender : null,
            'whatsapp_number' => $request->input('whatsapp_number'),
            'product_residence' => $request->input('product_residence'),
            'is_wholesale' => $isWholesale ? '1' : '0',
            'is_only_wholesale' => $isOnlyWhole ? '1' : '0',
            'product_price' => $request->input('product_price'),
            'product_quantity' => $request->input('product_quantity'),
            'categories' => $categories,
            'sub_categories' => $subCategories,
        ];

        if ($isWholesale && $request->filled('wholesale_prices')) {
            $fields['wholesale_prices'] = (string) $request->input('wholesale_prices');
        }
        if ($request->filled('images_to_delete')) {
            $fields['images_to_delete'] = (string) $request->input('images_to_delete');
        }
        if ($request->filled('variation_images_to_delete')) {
            $fields['variation_images_to_delete'] = (string) $request->input('variation_images_to_delete');
        }
        if ($productType === 'variable' && $request->filled('variations')) {
            $fields['variations'] = (string) $request->input('variations');
        }

        $files = [];
        if ($request->hasFile('product_profile')) {
            $files['product_profile'] = $request->file('product_profile');
        }
        if ($request->hasFile('images')) {
            $files['images'] = $request->file('images');
        }
        $variationImages = $request->file('variation_images');
        if (is_array($variationImages) && !empty($variationImages)) {
            $files['variation_images'] = $variationImages;
        }

        $response = $this->sellers->updateProduct($id, $fields, $files);
        if ($response->failed()) {
            $message = $response->firstError() ?? $response->message ?? 'Erreur lors de la mise à jour du produit.';

            return $this->errorResponse($request, $message, $response->errors, $response->status >= 400 ? $response->status : 422);
        }

        $successMessage = 'Produit mis à jour avec succès.';
        if ($request->expectsJson()) {
            session()->flash('success', $successMessage);

            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'redirect' => route('seller.products.index'),
            ]);
        }

        return redirect()->route('seller.products.index')->with('success', $successMessage);
    }

    public function trash(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        if (!$this->isSellerValidated($sellerData)) {
            return $this->blockedSellerResponse($request);
        }

        $response = $this->sellers->putInTrash($id);
        if ($response->failed()) {
            return back()->withErrors(['product' => $response->firstError() ?? 'Impossible de déplacer le produit dans la corbeille.']);
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Produit ajouté à la corbeille.');
    }

    public function restore(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        if (!$this->isSellerValidated($sellerData)) {
            return $this->blockedSellerResponse($request);
        }

        $response = $this->sellers->restoreProduct($id);
        if ($response->failed()) {
            return back()->withErrors(['product' => $response->firstError() ?? 'Impossible de restaurer ce produit.']);
        }

        return redirect()->route('seller.products.index', ['s' => 1])
            ->with('success', 'Produit restauré avec succès.');
    }

    /**
     * @param  array<string, mixed>  $sellerData
     */
    private function isSellerValidated(array $sellerData): bool
    {
        if (empty($sellerData)) {
            return false;
        }

        if ((int) ($sellerData['isSeller'] ?? 0) !== 1) {
            return false;
        }

        if (
            isset($sellerData['shop'])
            && is_array($sellerData['shop'])
            && array_key_exists('state', $sellerData['shop'])
            && (string) $sellerData['shop']['state'] !== '1'
        ) {
            return false;
        }

        return true;
    }

    private function blockedSellerResponse(Request $request): RedirectResponse|JsonResponse
    {
        $message = 'Votre compte vendeur n\'est pas encore validé. Vous ne pouvez pas gérer ou créer de produits pour le moment.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $message,
            ], 403);
        }

        return redirect()->route('seller.products.index')->withErrors(['product' => $message]);
    }

    /**
     * @param  list<array<string, mixed>>  $attributeSets
     * @return list<array<string, mixed>>
     */
    private function extractColors(array $attributeSets): array
    {
        foreach ($attributeSets as $set) {
            $name = mb_strtolower((string) ($set['name'] ?? ''));
            if ((int) ($set['id'] ?? 0) === 1 || str_contains($name, 'couleur')) {
                return is_array($set['values'] ?? null) ? array_values($set['values']) : [];
            }
        }

        return is_array($attributeSets[0]['values'] ?? null) ? array_values($attributeSets[0]['values']) : [];
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    private function errorResponse(Request $request, string $message, array $errors = [], int $status = 422): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $message,
                'errors' => $errors,
            ], $status);
        }

        return back()->withInput()->withErrors(['product' => $message]);
    }
}
