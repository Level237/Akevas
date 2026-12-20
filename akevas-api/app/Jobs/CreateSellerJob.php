<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Models\User;
use App\Models\Image;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CreateSellerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var array<string, mixed>
     */
    protected array $data;

    /**
     * Create a new job instance.
     *
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('CreateSellerJob started', ['email' => $this->data['email'] ?? null]);

            $files = $this->data['files'] ?? [];

            $frontPath = $this->moveTempFile($files['identity_card_in_front'] ?? null, 'private/cni/front', 'local');
            $backPath = $this->moveTempFile($files['identity_card_in_back'] ?? null, 'private/cni/back', 'local');
            $personPath = $this->moveTempFile($files['identity_card_with_the_person'] ?? null, 'private/cni/person', 'local');
            $profilePath = $this->moveTempFile($files['shop_profile'] ?? null, 'shop/profile', 'public');

            $movedImages = [];
            if (!empty($this->data['images']) && is_array($this->data['images'])) {
                foreach ($this->data['images'] as $imgPath) {
                    $newPath = $this->moveTempFile($imgPath, 'shop/images', 'public');
                    if ($newPath !== null) {
                        $movedImages[] = $newPath;
                    }
                }
            }

            $shop = DB::transaction(function () use ($frontPath, $backPath, $personPath, $profilePath, $movedImages): Shop {
                // Création du vendeur
                $seller = new User();
                $seller->firstName = $this->data['firstName'];
                $seller->lastName = $this->data['lastName'];
                $seller->email = $this->data['email'];
                $seller->phone_number = $this->data['phone_number'];
                $seller->birthDate = $this->data['birthDate'];
                $seller->nationality = $this->data['nationality'];
                $seller->role_id = 2;
                $seller->isWholesaler = (string) ($this->data['isWholesaler'] ?? '0');
                $seller->password = Hash::make($this->data['password']);
                $seller->identity_card_in_front = $frontPath;
                $seller->identity_card_in_back = $backPath;
                $seller->identity_card_with_the_person = $personPath;
                $seller->save();

                // Création de la boutique avec shop_key unique immédiat
                $shop = new Shop();
                $shop->shop_name = $this->data['shop_name'];
                $shop->shop_key = $this->generateUniqueShopKey((string) $this->data['shop_name']);
                $shop->shop_description = (string) ($this->data['shop_description'] ?? '');
                $shop->user_id = $seller->id;
                $shop->town_id = (int) $this->data['town_id'];
                $shop->quarter_id = (int) $this->data['quarter_id'];
                $shop->product_type = (string) $this->data['product_type'];
                $shop->shop_gender = (string) $this->data['shop_gender'];
                $shop->shop_profile = $profilePath ?? '';
                $shop->save();

                // Catégories
                if (!empty($this->data['categories']) && is_array($this->data['categories'])) {
                    $shop->categories()->attach($this->data['categories']);
                }

                // Images
                foreach ($movedImages as $newPath) {
                    $img = Image::create(['image_path' => $newPath]);
                    $shop->images()->attach($img);
                }

                return $shop;
            });

            Log::info('CreateSellerJob finished successfully', ['shop_id' => $shop->id]);
        } catch (\Throwable $e) {
            Log::error('CreateSellerJob failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    private function generateUniqueShopKey(string $shopName): string
    {
        $clean = preg_replace('/[^a-z0-9]/', '', strtolower($shopName)) ?? '';
        $prefix = substr($clean !== '' ? $clean : 'shop', 0, 4).'-';
        $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';

        do {
            $randomString = substr(str_shuffle($characters), 0, 5);
            $shopKey = $prefix.$randomString;
        } while (Shop::where('shop_key', $shopKey)->exists());

        return $shopKey;
    }

    private function moveTempFile(?string $tempPath, string $finalDir, string $disk = 'public'): ?string
    {
        if (!$tempPath) {
            return null;
        }

        if (Storage::disk($disk)->exists($tempPath)) {
            $filename = basename($tempPath);
            $newPath = "$finalDir/$filename";
            Storage::disk($disk)->move($tempPath, $newPath);

            return $newPath;
        }

        if ($disk !== 'public' && Storage::disk('public')->exists($tempPath)) {
            $filename = basename($tempPath);
            $newPath = "$finalDir/$filename";
            Storage::disk('public')->move($tempPath, $newPath);

            return $newPath;
        }

        return null;
    }
}
