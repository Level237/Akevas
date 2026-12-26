<?php

namespace App\Console\Commands;

use App\Models\Shop;
use App\Models\User;
use App\Notifications\Customer\TrendingShopNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendTrendingShopNotifications extends Command
{
    protected $signature = 'akevas:notify-trending-shop
        {--shop_id= : UUID d\'une boutique spécifique à mettre en avant}
        {--message= : Message personnalisé à envoyer aux clients}';

    protected $description = 'Envoie une notification tendance mettant en avant une boutique avec son logo';

    public function handle(): int
    {
        $shopId = $this->option('shop_id');
        $customMessage = $this->option('message');

        $shopQuery = Shop::where('state', 1)
            ->with('town')
            ->withCount(['products' => function ($q) {
                $q->where('status', 1)->where('is_trashed', 0);
            }]);

        if ($shopId) {
            $shop = $shopQuery->where('id', $shopId)->first();
        } else {
            // Prioriser les boutiques actives qui ont un logo et au moins un produit publié
            $shop = (clone $shopQuery)
                ->whereNotNull('shop_profile')
                ->where('shop_profile', '!=', '')
                ->whereHas('products', function ($q) {
                    $q->where('status', 1)->where('is_trashed', 0);
                })
                ->inRandomOrder()
                ->first();

            if (!$shop) {
                $shop = $shopQuery->inRandomOrder()->first();
            }
        }

        if (!$shop) {
            $this->error('Aucune boutique active trouvée pour la notification tendance.');
            return Command::FAILURE;
        }

        $this->info("Boutique sélectionnée : {$shop->shop_name} ({$shop->id})");

        $sentCount = 0;

        User::where('role_id', 3)->chunkById(200, function ($users) use ($shop, $customMessage, &$sentCount) {
            foreach ($users as $user) {
                try {
                    $user->notify(new TrendingShopNotification($shop, $customMessage));
                    $sentCount++;
                } catch (\Throwable $e) {
                    Log::warning("TrendingShopNotification failed for user {$user->id}: " . $e->getMessage());
                }
            }
        });

        $this->info("Notification tendance envoyée à {$sentCount} clients.");
        Log::info("TrendingShopNotification sent", [
            'shop_id' => $shop->id,
            'shop_name' => $shop->shop_name,
            'sent_count' => $sentCount,
        ]);

        return Command::SUCCESS;
    }
}
