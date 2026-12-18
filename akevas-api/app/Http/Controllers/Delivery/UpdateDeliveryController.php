<?php

namespace App\Http\Controllers\Delivery;

use App\Models\Vehicle;
use App\Models\FeedBack;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UpdateDeliveryController extends Controller
{
    public function updateDocuments(Request $request)
    {
        $request->validate([
            'vehicle_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_in_front' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'identity_card_with_the_person' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'drivers_license' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        try {
            $delivery = Auth::guard('api')->user();
            $vehicle = Vehicle::where('user_id', $delivery->id)->firstOrFail();
            $feedBack = FeedBack::where('user_id', $delivery->id)->firstOrFail();

            if ($request->hasFile('vehicle_image')) {
                if ($vehicle->vehicle_image) {
                    Storage::disk('public')->delete($vehicle->vehicle_image);
                }
                $vehicle->vehicle_image = $request->file('vehicle_image')->store('vehicle/image', 'public');
                $vehicle->save();
            }

            if ($request->hasFile('identity_card_in_front')) {
                if ($delivery->identity_card_in_front) {
                    Storage::disk('local')->delete($delivery->identity_card_in_front);
                    Storage::disk('public')->delete($delivery->identity_card_in_front);
                }
                $delivery->identity_card_in_front = $request->file('identity_card_in_front')->store('private/cni/front', 'local');
            }

            if ($request->hasFile('identity_card_with_the_person')) {
                if ($delivery->identity_card_with_the_person) {
                    Storage::disk('local')->delete($delivery->identity_card_with_the_person);
                    Storage::disk('public')->delete($delivery->identity_card_with_the_person);
                }
                $delivery->identity_card_with_the_person = $request->file('identity_card_with_the_person')->store('private/cni/person', 'local');
            }

            if ($request->hasFile('drivers_license')) {
                if ($delivery->drivers_license) {
                    Storage::disk('local')->delete($delivery->drivers_license);
                    Storage::disk('public')->delete($delivery->drivers_license);
                }
                $delivery->drivers_license = $request->file('drivers_license')->store('private/drivers_license', 'local');
            }

            $feedBack->status = 1;
            $feedBack->save();
            $delivery->save();

            return response()->json([
                'message' => 'Documents updated successfully',
                'success' => true
            ], 200);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('UpdateDeliveryController::updateDocuments failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour des documents.',
            ], 500);
        }
    }
}
