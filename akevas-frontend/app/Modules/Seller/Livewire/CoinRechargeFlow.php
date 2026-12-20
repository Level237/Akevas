<?php

namespace App\Modules\Seller\Livewire;

use App\Core\Services\SellerApiService;
use Livewire\Component;

class CoinRechargeFlow extends Component
{
    public int $initialCoins = 0;

    /** @var list<array{id: int, credits: int, price: int, popular: bool}> */
    public array $packages = [
        ['id' => 1, 'credits' => 500, 'price' => 500, 'popular' => false],
        ['id' => 2, 'credits' => 5000, 'price' => 5000, 'popular' => true],
        ['id' => 3, 'credits' => 10000, 'price' => 10000, 'popular' => false],
    ];

    public ?int $selectedPackage = 2;

    public ?int $customCredits = null;

    public bool $isCustom = false;

    public string $operator = 'cm.orange';

    public string $phone = '';

    public string $status = 'idle'; // idle | pending | success | failed

    public ?string $transactionRef = null;

    public ?string $errorMessage = null;

    public function mount(int $initialCoins = 0): void
    {
        $this->initialCoins = $initialCoins;
    }

    public function selectPackage(int $packageId): void
    {
        $this->selectedPackage = $packageId;
        $this->isCustom = false;
        $this->errorMessage = null;
    }

    public function enableCustom(): void
    {
        $this->isCustom = true;
        $this->selectedPackage = null;
        if ($this->customCredits === null) {
            $this->customCredits = 1000;
        }
        $this->errorMessage = null;
    }

    public function creditsToBuy(): int
    {
        if ($this->isCustom) {
            return max(0, (int) $this->customCredits);
        }

        foreach ($this->packages as $pkg) {
            if ($pkg['id'] === $this->selectedPackage) {
                return $pkg['credits'];
            }
        }

        return 0;
    }

    public function amountXaf(): int
    {
        return $this->creditsToBuy();
    }

    public function initiatePayment(SellerApiService $sellers): void
    {
        $this->errorMessage = null;
        $credits = $this->creditsToBuy();

        if ($credits < 100) {
            $this->errorMessage = 'Veuillez sélectionner au moins 100 coins.';

            return;
        }

        $cleanPhone = preg_replace('/\D+/', '', $this->phone) ?? '';
        if (str_starts_with($cleanPhone, '237') && strlen($cleanPhone) > 9) {
            $cleanPhone = substr($cleanPhone, 3);
        }

        if (strlen($cleanPhone) !== 9) {
            $this->errorMessage = 'Veuillez saisir un numéro Mobile Money valide à 9 chiffres.';

            return;
        }

        $response = $sellers->initCoinPayment([
            'coins' => $credits,
            'amount' => $credits,
            'phone' => $cleanPhone,
            'phone_number' => $cleanPhone,
            'operator' => $this->operator,
            'payment_method' => $this->operator === 'cm.orange' ? 'orange' : 'mtn',
        ]);

        if ($response->failed()) {
            $this->status = 'failed';
            $this->errorMessage = $response->firstError() ?? 'Impossible d\'initier le paiement. Veuillez réessayer.';

            return;
        }

        $data = is_array($response->data) ? $response->data : [];
        $ref = $data['transaction_ref'] ?? $data['reference'] ?? $data['ref'] ?? null;

        if (!is_string($ref) || $ref === '') {
            $this->status = 'failed';
            $this->errorMessage = 'Référence de transaction manquante dans la réponse du serveur.';

            return;
        }

        $this->transactionRef = $ref;
        $this->status = 'pending';
    }

    public function checkStatus(SellerApiService $sellers): void
    {
        if ($this->status !== 'pending' || !$this->transactionRef) {
            return;
        }

        $response = $sellers->verifyCoinPayinStatus($this->transactionRef);
        if ($response->failed() || !is_array($response->data)) {
            return;
        }

        $rawStatus = strtoupper((string) ($response->data['status'] ?? $response->data['state'] ?? ''));

        if (in_array($rawStatus, ['COMPLETE', 'SUCCESS', 'SUCCESSFUL', 'PAID', '1'], true)) {
            $this->status = 'success';
        } elseif (in_array($rawStatus, ['FAILED', 'CANCELLED', 'CANCELED', 'EXPIRED', 'ERROR', '-1'], true)) {
            $this->status = 'failed';
            $this->errorMessage = 'Le paiement n\'a pas abouti ou a été annulé.';
        }
    }

    public function resetFlow(): void
    {
        $this->status = 'idle';
        $this->transactionRef = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        return view('modules.seller.livewire.coin-recharge-flow', [
            'creditsToBuy' => $this->creditsToBuy(),
            'amountXaf' => $this->amountXaf(),
        ]);
    }
}
