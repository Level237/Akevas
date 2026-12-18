<?php

namespace App\Http\Controllers\Payment\Coolpay\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class CheckPayinController extends Controller
{
    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'transaction_ref' => 'required|string|max:191',
        ]);

        $publicKey = config('services.coolpay.public_key');
        $url = "https://my-coolpay.com/api/{$publicKey}/checkStatus/{$validated['transaction_ref']}";

        $response = Http::acceptJson()->get($url);
        $responseData = json_decode($response);

        return response()->json(['status' => $responseData->transaction_status ?? 'UNKNOWN']);
    }
    
}
