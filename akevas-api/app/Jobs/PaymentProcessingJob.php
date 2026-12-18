<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Models\User;
use NotchPay\NotchPay;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\Payment\Coolpay\VerifyPayinService;
use App\Services\Payment\ValidatePaymentProductService;
use App\Services\Payment\Verify\HandleVerifyPaymentNotchpay;

class PaymentProcessingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request;
    public $userId;
    public $reference;
    public int $attempt;

    private const MAX_ATTEMPTS = 40; // ~10 minutes max (40 x 15s)

    public function __construct($request, $userId, $reference, int $attempt = 1)
    {
        $this->request = $request;
        $this->userId = $userId;
        $this->reference = $reference;
        $this->attempt = $attempt;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::find($this->userId);



        $paymentStatus = (new VerifyPayinService())->verify($this->reference);
        $responseStatus = $paymentStatus->getData(true)['status'] ?? null;
        Log::info('PaymentProcessingJob: Payment processing for job', [
            "app" => $responseStatus,
        ]);
        if (!$user) {
            Log::error('PaymentProcessingJob: User not found', [
                "user_id" => $this->userId,
                "merchant_reference" => $this->reference,
            ]);
            return;
        }

        if (isset($responseStatus) && $responseStatus === "PENDING") {
            if ($this->attempt >= self::MAX_ATTEMPTS) {
                Log::warning('PaymentProcessingJob: Max attempts reached, marking expired', [
                    'reference' => $this->reference,
                    'attempts' => $this->attempt,
                ]);
                return;
            }

            self::dispatch($this->request, $this->userId, $this->reference, $this->attempt + 1)
                ->delay(now()->addSeconds(15));
        }

        if (isset($responseStatus) && $responseStatus === "FAILED") {
            Log::error('PaymentProcessingJob: Payment failed');
            Log::info('PaymentProcessingJob: Payment processing for job', [
                "app" => $this->request,
                "reference" => $this->reference,
            ]);

            Payment::create([
                'payment_type' => 'product',
                'price' => $this->request['amount'],
                'transaction_ref' => $this->reference,
                'payment_of' => 'Paiement produit',
                'user_id' => $this->userId,
                "status" => "FAILED"
            ]);
        }

        if (isset($responseStatus) && $responseStatus === "CANCELED") {
            Log::error('PaymentProcessingJob: Payment canceled');
            Log::info('PaymentProcessingJob: Payment processing for job', [
                "app" => $this->request,
                "reference" => $this->reference,
            ]);

            Payment::create([
                'payment_type' => 'product',
                'price' => $this->request['amount'],
                'transaction_ref' => $this->reference,
                'payment_of' => 'Paiement produit',
                'user_id' => $this->userId,
                "status" => "CANCELED"
            ]);
        }

        if (isset($responseStatus) && $responseStatus == 'SUCCESS') {
            
            // On passe un objet Request reconstitué à la méthode handle
            Log::info('PaymentProcessingJob: Payment processing for job', [
                "app" => $this->request,
                "reference" => $this->reference,
            ]);
            (new ValidatePaymentProductService())->handle($this->request, $this->userId, $this->reference);
        }
    }
}
