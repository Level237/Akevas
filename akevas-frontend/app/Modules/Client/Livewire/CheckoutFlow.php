<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CartSessionService;
use App\Core\Services\GeoApiService;
use App\Core\Services\PaymentApiService;
use Illuminate\View\View;
use Livewire\Component;

class CheckoutFlow extends Component
{
    public string $paymentPhone = '';

    public string $quarterDelivery = '';

    public string $address = '';

    public float $shippingFee = 1000;

    /** @var list<array<string, mixed>> */
    public array $quarters = [];

    public ?string $transactionRef = null;

    public ?float $verifiedAmount = null;

    /** 'idle' | 'PENDING' | 'SUCCESS' | 'FAILED' | 'CANCELED' */
    public string $paymentStatus = 'idle';

    public ?string $errorMessage = null;

    public int $pollAttempts = 0;

    private const MAX_POLL_ATTEMPTS = 30;

    public function mount(GeoApiService $geo): void
    {
        $this->quarters = $geo->getQuarters();
    }

    public function submitPayment(CartSessionService $cart, PaymentApiService $payments): void
    {
        $this->errorMessage = null;

        $items = array_values($cart->all());
        if (empty($items)) {
            $this->errorMessage = 'Votre panier est vide.';

            return;
        }

        $this->validate([
            'paymentPhone' => ['required', 'string', 'min:9', 'max:20'],
            'quarterDelivery' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'paymentPhone.required' => 'Veuillez saisir votre numéro Orange Money ou MTN MoMo.',
            'quarterDelivery.required' => 'Veuillez sélectionner votre quartier de livraison.',
            'address.required' => 'Veuillez préciser votre adresse ou point de repère.',
        ]);

        $payload = $this->buildPayinPayload($items);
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

    /**
     * @param  list<array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    private function buildPayinPayload(array $items): array
    {
        $base = [
            'paymentPhone' => preg_replace('/\s+/', '', $this->paymentPhone),
            'shipping' => $this->shippingFee,
            'quarter_delivery' => $this->quarterDelivery,
            'address' => $this->address,
        ];

        if (count($items) === 1) {
            $item = $items[0];

            return array_merge($base, [
                'productId' => $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'hasVariation' => $item['has_variation'] ? 'true' : 'false',
                'productVariationId' => $item['product_variation_id'],
                'attributeVariationId' => $item['attribute_variation_id'],
            ]);
        }

        return array_merge($base, [
            'productsPayments' => array_map(fn (array $item): array => [
                'product_id' => $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'hasVariation' => (bool) $item['has_variation'],
                'productVariationId' => $item['product_variation_id'],
                'attributeVariationId' => $item['attribute_variation_id'],
            ], $items),
        ]);
    }

    public function render(CartSessionService $cart): View
    {
        return view('modules.client.livewire.checkout-flow', [
            'items' => array_values($cart->all()),
            'subtotal' => $cart->subtotal(),
            'total' => $cart->subtotal() + $this->shippingFee,
        ]);
    }
}
