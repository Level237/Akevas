<?php

namespace App\Http\Controllers\Seller;

use App\Models\Shop;
use App\Models\Image;
use App\Models\FeedBack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UpdateSellerController extends Controller
{
        
    public function updateDocuments(Request $request)
    {
        $request->validate([
            'shop_profile' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_in_front' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_in_back' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_with_the_person' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        try {
            $seller = Auth::guard('api')->user();
            $shop = Shop::where('user_id', $seller->id)->firstOrFail();
            $feedBack = FeedBack::where('user_id', $seller->id)->latest()->first();

            // Update shop profile (logo) if provided (public display)
            if ($request->hasFile('shop_profile')) {
                if ($shop->shop_profile) {
                    Storage::disk('public')->delete($shop->shop_profile);
                }
                $shop->shop_profile = $request->file('shop_profile')->store('shop/profile', 'public');
                $shop->save();
            }

            // Update identity documents on PRIVATE disk ('local')
            if ($request->hasFile('identity_card_in_front')) {
                if ($seller->identity_card_in_front) {
                    Storage::disk('local')->delete($seller->identity_card_in_front);
                    Storage::disk('public')->delete($seller->identity_card_in_front);
                }
                $seller->identity_card_in_front = $request->file('identity_card_in_front')->store('private/cni/front', 'local');
            }

            if ($request->hasFile('identity_card_in_back')) {
                if ($seller->identity_card_in_back) {
                    Storage::disk('local')->delete($seller->identity_card_in_back);
                    Storage::disk('public')->delete($seller->identity_card_in_back);
                }
                $seller->identity_card_in_back = $request->file('identity_card_in_back')->store('private/cni/back', 'local');
            }

            if ($request->hasFile('identity_card_with_the_person')) {
                if ($seller->identity_card_with_the_person) {
                    Storage::disk('local')->delete($seller->identity_card_with_the_person);
                    Storage::disk('public')->delete($seller->identity_card_with_the_person);
                }
                $seller->identity_card_with_the_person = $request->file('identity_card_with_the_person')->store('private/cni/person', 'local');
            }
            if ($feedBack) {
                $feedBack->status = 1;
                $feedBack->save();
            }
            $seller->save();

            return response()->json([
                'message' => 'Documents updated successfully',
                'success' => true
            ], 200);

        } catch (\Exception $e) {
            Log::error('UpdateSellerController::updateDocuments failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour des documents.',
            ], 500);
        }
    }

    public function updateCategories(Request $request)
    {
        $validated = $request->validate([
            'categories' => 'required|array|min:1',
            'categories.*' => 'integer|exists:categories,id',
        ]);

        $shop = Shop::where('user_id', Auth::guard('api')->user()->id)->firstOrFail();
        $shop->categories()->sync($validated['categories']);

        return response()->json(['message' => 'Categories updated successfully']);
    }

    public function updateGalerieImages(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $shop = Shop::where('user_id', Auth::guard('api')->user()->id)->firstOrFail();
        foreach ($request->file('images') as $image) {
            $i = new Image;
            $i->image_path = $image->store('shop/images', 'public');
            if ($i->save()) {
                $shop->images()->attach($i);
            }
        }
        return response()->json(['message' => 'Galeries update']);
    }
}
