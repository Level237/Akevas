<?php

namespace App\Notifications\Customer;

use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TrendingShopNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Shop $shop,
        protected ?string $customMessage = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'expo'];
    }

    protected function resolveLogoUrl(): ?string
    {
        $profile = trim((string) ($this->shop->shop_profile ?? ''));
        if ($profile === '') {
            return null;
        }

        if (str_starts_with($profile, 'http://') || str_starts_with($profile, 'https://')) {
            return $profile;
        }

        return url('/storage/' . ltrim($profile, '/'));
    }

    protected function resolveMessage(): string
    {
        if ($this->customMessage !== null && trim($this->customMessage) !== '') {
            return trim($this->customMessage);
        }

        $shopName = $this->shop->shop_name ?: 'cette boutique';
        $townName = $this->shop->town?->town_name;
        $productsCount = (int) ($this->shop->products_count ?? $this->shop->products()->where('status', 1)->where('is_trashed', 0)->count());

        if ($productsCount > 0 && $townName) {
            return "Découvrez {$shopName} à {$townName} : {$productsCount} articles tendance vous attendent.";
        }

        if ($productsCount > 0) {
            return "Découvrez les nouveautés de {$shopName} — {$productsCount} articles disponibles dès maintenant.";
        }

        return "Découvrez l'univers de {$shopName} et ses dernières nouveautés sur Akevas.";
    }

    public function toDatabase(object $notifiable): array
    {
        $logoUrl = $this->resolveLogoUrl();
        $message = $this->resolveMessage();

        return [
            'type' => 'trending_shop',
            'shop_id' => (string) $this->shop->id,
            'shop_name' => $this->shop->shop_name,
            'shop_logo' => $logoUrl,
            'title' => $this->shop->shop_name,
            'message' => $message,
        ];
    }

    public function toExpo(object $notifiable): array
    {
        $logoUrl = $this->resolveLogoUrl();
        $message = $this->resolveMessage();

        return [
            'title' => "Tendance · {$this->shop->shop_name}",
            'body' => $message,
            'priority' => 'high',
            'data' => [
                'type' => 'trending_shop',
                'shopId' => (string) $this->shop->id,
                'shopLogo' => $logoUrl,
                'route' => '/shop/' . $this->shop->id,
            ],
        ];
    }
}
