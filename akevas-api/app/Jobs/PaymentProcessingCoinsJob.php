<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\Payment\Coolpay\VerifyPayinService;
use App\Services\Payment\ValidatePaymentCoinService;

class PaymentProcessingCoinsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $amount;
    public $reference;
    public $userId;
    public int $attempt;

    private const MAX_ATTEMPTS = 40;

    public function __construct($amount, $userId, $reference, int $attempt = 1)
    {
        $this->amount = $amount;
        $this->reference = $reference;
        $this->userId = $userId;
        $this->attempt = $attempt;
    }

    public function handle(): void
    {
        $verification = (new VerifyPayinService())->verifyCoins($this->reference)->getData(true);
        $responseStatus = $verification['status'] ?? null;

        if ($responseStatus === 'PENDING') {
            if ($this->attempt >= self::MAX_ATTEMPTS) {
                Log::warning('PaymentProcessingCoinsJob: Max attempts reached', [
                    'reference' => $this->reference,
                    'attempts' => $this->attempt,
                ]);
                return;
            }

            self::dispatch($this->amount, $this->userId, $this->reference, $this->attempt + 1)
                ->delay(now()->addSeconds(15));
            return;
        }

        if ($responseStatus === 'FAILED' || $responseStatus === 'CANCELED') {
            return;
        }

        if ($responseStatus === 'SUCCESS') {
            $verifiedAmount = (int) ($verification['amount'] ?? $this->amount);
            (new ValidatePaymentCoinService())->handle($this->reference, $verifiedAmount, $this->userId);
        }
    }
}
