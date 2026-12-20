<?php

namespace App\Http\Controllers\Seller;

use App\Jobs\CreateSellerJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CreateSellerController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:150',
            'lastName' => 'required|string|max:150',
            'email' => 'required|email|max:190|unique:users,email',
            'phone_number' => 'required|string|max:30|unique:users,phone_number',
            'birthDate' => 'required|date',
            'nationality' => 'required|string|max:100',
            'password' => 'required|string|min:6',
            'isWholesaler' => 'nullable',
            'shop_name' => 'required|string|max:180',
            'shop_description' => 'nullable|string|max:5000',
            'town_id' => 'required|integer|exists:towns,id',
            'quarter_id' => 'required|integer|exists:quarters,id',
            'product_type' => 'required|string|max:100',
            'shop_gender' => 'required|string|max:40',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'identity_card_in_front' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_in_back' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_with_the_person' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'shop_profile' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $paths = [
            'identity_card_in_front' => null,
            'identity_card_in_back' => null,
            'identity_card_with_the_person' => null,
            'shop_profile' => null,
        ];
        $imagePaths = [];

        try {
            Log::info('CreateSellerController started', ['email' => $validated['email']]);

            // Sauvegarde temporaire sécurisée des fichiers (CNI en stockage privé 'local')
            $paths = [
                'identity_card_in_front' => $this->storeTempFile($request, 'identity_card_in_front', 'local'),
                'identity_card_in_back' => $this->storeTempFile($request, 'identity_card_in_back', 'local'),
                'identity_card_with_the_person' => $this->storeTempFile($request, 'identity_card_with_the_person', 'local'),
                'shop_profile' => $this->storeTempFile($request, 'shop_profile', 'public'),
            ];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $imagePaths[] = $this->storeTempFileDirect($img, 'shop/images');
                }
            }

            // On passe des chemins, pas des fichiers
            $payload = array_merge($request->except(['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person', 'shop_profile', 'images']), [
                'files' => $paths,
                'images' => $imagePaths,
            ]);

            // Dispatch du Job
            CreateSellerJob::dispatch($payload);

            return response()->json([
                'success' => true,
                'message' => 'Création du vendeur en cours...',
            ], 202);
        } catch (\Throwable $e) {
            $this->cleanupTempFiles($paths, $imagePaths);
            Log::error('CreateSellerController failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création du vendeur.',
            ], 500);
        }
    }

    private function storeTempFile(Request $request, string $key, string $disk = 'local'): ?string
    {
        if ($request->hasFile($key)) {
            $prefix = $disk === 'local' ? "private/temp/$key" : "temp/$key";

            return $request->file($key)->store($prefix, $disk);
        }

        return null;
    }

    private function storeTempFileDirect($file, string $path): string
    {
        return $file->store("temp/$path", 'public');
    }

    /**
     * @param  array<string, string|null>  $paths
     * @param  list<string>  $imagePaths
     */
    private function cleanupTempFiles(array $paths, array $imagePaths): void
    {
        foreach (['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person'] as $key) {
            if (!empty($paths[$key]) && Storage::disk('local')->exists($paths[$key])) {
                Storage::disk('local')->delete($paths[$key]);
            }
        }

        if (!empty($paths['shop_profile']) && Storage::disk('public')->exists($paths['shop_profile'])) {
            Storage::disk('public')->delete($paths['shop_profile']);
        }

        foreach ($imagePaths as $imgPath) {
            if ($imgPath !== '' && Storage::disk('public')->exists($imgPath)) {
                Storage::disk('public')->delete($imgPath);
            }
        }
    }
}
