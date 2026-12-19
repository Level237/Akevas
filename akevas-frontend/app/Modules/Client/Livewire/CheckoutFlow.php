<?php

namespace App\Modules\Client\Livewire;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Core\Services\CartSessionService;
use App\Core\Services\GeoApiService;
use App\Core\Services\PaymentApiService;
use Illuminate\View\View;
use Livewire\Component;

class CheckoutFlow extends Component
{
    public const TAX_RATE = 0.03;

    public string $paymentMethod = 'cm.orange';

    public string $deliveryOption = 'localDelivery';

    public string $selectedCity = '';

    public string $contactPhone = '';

    public string $paymentPhone = '';

    public string $quarterDelivery = '';

    public string $address = '';

    public float $shippingFee = 1500;

    /** @var list<array<string, mixed>> */
    public array $quarters = [];

    public ?string $transactionRef = null;

    public ?float $verifiedAmount = null;

    /** 'idle' | 'PENDING' | 'SUCCESS' | 'FAILED' | 'CANCELED' */
    public string $paymentStatus = 'idle';

    public ?string $errorMessage = null;

    public int $pollAttempts = 0;

    private const MAX_POLL_ATTEMPTS = 30;

    public function mount(GeoApiService $geo, PortalSessionManager $sessions, CartSessionService $cart): void
    {
        $this->quarters = $geo->getQuarters();

        $user = $sessions->user(Portal::Client) ?? [];
        $this->contactPhone = $this->sanitizePhone((string) ($user['phone_number'] ?? ''));

        $cities = $this->uniqueCities(array_values($cart->all()));
        if (!empty($cities)) {
            $this->selectedCity = $cities[0];
        }

        $this->recalculateShippingFee($cart);
    }

    public function updatedDeliveryOption(CartSessionService $cart): void
    {
        $this->recalculateShippingFee($cart);
    }

    public function updatedSelectedCity(CartSessionService $cart): void
    {
        $this->recalculateShippingFee($cart);
    }

    public function selectPaymentMethod(string $method): void
    {
        if (in_array($method, ['cm.orange', 'cm.mtn'], true)) {
            $this->paymentMethod = $method;
        }
    }

    public function submitPayment(CartSessionService $cart, PaymentApiService $payments): void
    {
        $this->errorMessage = null;

        $items = array_values($cart->all());
        if (empty($items)) {
            $this->errorMessage = 'Votre panier est vide.';

            return;
        }

        $this->paymentPhone = $this->sanitizePhone($this->paymentPhone);
        $this->recalculateShippingFee($cart);

        $rules = [
            'paymentMethod' => ['required', 'in:cm.orange,cm.mtn'],
            'paymentPhone' => ['required', 'string', 'min:9', 'max:20'],
            'deliveryOption' => ['required', 'in:pickup,localDelivery,remotePickup,remoteDelivery'],
        ];
        $messages = [
            'paymentPhone.required' => 'Veuillez saisir votre numéro Orange Money ou MTN MoMo.',
            'paymentPhone.min' => 'Veuillez saisir un numéro à 9 chiffres valide.',
            'quarterDelivery.required' => 'Veuillez sélectionner votre quartier de livraison.',
            'address.required' => 'Veuillez préciser votre adresse ou point de repère.',
        ];

        if ($this->deliveryOption === 'localDelivery') {
            $rules['quarterDelivery'] = ['required', 'string', 'max:150'];
        }

        if (in_array($this->deliveryOption, ['localDelivery', 'remoteDelivery'], true)) {
            $rules['address'] = ['required', 'string', 'min:3', 'max:255'];
        }

        $this->validate($rules, $messages);

        $cities = $this->uniqueCities($items);
        $isMultiCity = count($cities) > 1;
        $subtotal = $cart->subtotal();
        $taxAmount = round(($subtotal + $this->shippingFee) * self::TAX_RATE);
        $totalWithTax = $subtotal + $this->shippingFee + $taxAmount;

        $payload = $this->buildPayinPayload($items, $totalWithTax, $isMultiCity);
        $response = $payments->initCoolpayProductPayin($payload);

        if ($response->failed()) {
            $this->errorMessage = $response->firstError() ?? 'Impossible d\'initier le paiement Mobile Money.';

            return;
        }

        $data = is_array($response->data) ? $response->data : [];

        if (($data['status'] ?? null) === 'low') {
            $this->errorMessage = $data['message'] ?? 'Solde du compte payeur insuffisant.';

            return;
        }

        $ref = $data['reference'] ?? null;
        if (!is_string($ref) || $ref === '') {
            $this->errorMessage = $data['message'] ?? 'Référence de transaction manquante.';

            return;
        }

        $this->transactionRef = $ref;
        $this->verifiedAmount = isset($data['verified_amount']) ? (float) $data['verified_amount'] : null;
        $this->paymentStatus = 'PENDING';
        $this->pollAttempts = 0;
    }

    public function pollPaymentStatus(CartSessionService $cart, PaymentApiService $payments): void
    {
        if ($this->paymentStatus !== 'PENDING' || !$this->transactionRef) {
            return;
        }

        $this->pollAttempts++;
        if ($this->pollAttempts > self::MAX_POLL_ATTEMPTS) {
            $this->paymentStatus = 'FAILED';
            $this->errorMessage = 'Délai de confirmation dépassé. Si vous avez été débité, contactez le support avec votre référence.';

            return;
        }

        $response = $payments->checkCoolpayStatus($this->transactionRef);
        if ($response->failed() || !is_array($response->data)) {
            return;
        }

        $status = strtoupper((string) ($response->data['status'] ?? 'PENDING'));

        if ($status === 'SUCCESS') {
            $this->paymentStatus = 'SUCCESS';
            $cart->clear();
            $this->dispatch('cart-updated');
        } elseif ($status === 'FAILED' || $status === 'CANCELED') {
            $this->paymentStatus = $status;
            $this->errorMessage = $status === 'CANCELED'
                ? 'Le paiement a été annulé.'
                : 'Le paiement a échoué. Veuillez réessayer.';
        }
    }

    public function resetPayment(): void
    {
        $this->paymentStatus = 'idle';
        $this->transactionRef = null;
        $this->errorMessage = null;
        $this->pollAttempts = 0;
    }

    private function recalculateShippingFee(CartSessionService $cart): void
    {
        $isMultiCity = count($this->uniqueCities(array_values($cart->all()))) > 1;

        if ($isMultiCity && $this->deliveryOption === 'pickup') {
            $this->shippingFee = 1500;

            return;
        }

        $this->shippingFee = match ($this->deliveryOption) {
            'pickup' => 0,
            'localDelivery' => 1500,
            'remotePickup' => 2500,
            'remoteDelivery' => 3500,
            default => 1500,
        };
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<string>
     */
    private function uniqueCities(array $items): array
    {
        $cities = [];
        foreach ($items as $item) {
            $city = trim((string) ($item['residence'] ?? ''));
            if ($city !== '' && !in_array($city, $cities, true)) {
                $cities[] = $city;
            }
        }

        return $cities;
    }

    private function sanitizePhone(string $phone): string
    {
        $cleaned = preg_replace('/^\+?237\s*/', '', trim($phone)) ?? trim($phone);

        return preg_replace('/\D+/', '', $cleaned) ?? '';
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    private function buildPayinPayload(array $items, float $totalWithTax, bool $isMultiCity): array
    {
        $contact = $this->contactPhone !== '' ? $this->contactPhone : $this->paymentPhone;

        $base = [
            'phone' => $contact,
            'paymentPhone' => $this->paymentPhone,
            'paymentMethod' => $this->paymentMethod,
            'methodChanel' => $this->paymentMethod,
            'shipping' => $this->shippingFee,
            'amount' => round($totalWithTax),
            'quarter_delivery' => $this->quarterDelivery !== '' ? $this->quarterDelivery : null,
            'address' => $this->address,
            'isMultiCity' => $isMultiCity ? 'true' : 'false',
        ];

        if ($isMultiCity) {
            $cityLabel = $this->selectedCity !== '' ? $this->selectedCity : 'votre ville';
            $base['delivery_infos'] = $this->shippingFee === 1500.0
                ? "Récupérer en magasin de {$cityLabel}"
                : "Expédition et livraison à domicile dans la ville de {$cityLabel}";
        }

        if (count($items) === 1) {
            $item = $items[0];

            return array_merge($base, [
                's' => '0',
                'productId' => $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'hasVariation' => $item['has_variation'] ? 'true' : 'false',
                'productVariationId' => $item['product_variation_id'],
                'attributeVariationId' => $item['attribute_variation_id'],
            ]);
        }

        return array_merge($base, [
            's' => '1',
            'productsPayments' => array_map(fn (array $item): array => [
                'product_id' => $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'hasVariation' => (bool) $item['has_variation'],
                'productVariationId' => $item['product_variation_id'],
                'attributeVariationId' => $item['attribute_variation_id'],
                'price' => (float) ($item['unit_price'] ?? 0),
                'name' => (string) ($item['product_name'] ?? ''),
            ], $items),
        ]);
    }

    public function render(CartSessionService $cart): View
    {
        $items = array_values($cart->all());
        $uniqueCities = $this->uniqueCities($items);
        $isMultiCity = count($uniqueCities) > 1;
        $subtotal = $cart->subtotal();
        $taxAmount = round(($subtotal + $this->shippingFee) * self::TAX_RATE);

        return view('modules.client.livewire.checkout-flow', [
            'items' => $items,
            'uniqueCities' => $uniqueCities,
            'isMultiCity' => $isMultiCity,
            'subtotal' => $subtotal,
            'taxAmount' => $taxAmount,
            'total' => $subtotal + $this->shippingFee + $taxAmount,
        ]);
    }
}
