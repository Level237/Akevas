<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KycDocumentController extends Controller
{
    private const ALLOWED_FIELDS = [
        'identity_card_in_front',
        'identity_card_in_back',
        'identity_card_with_the_person',
        'drivers_license',
    ];

    public function show(int $userId, string $field)
    {
        if (!in_array($field, self::ALLOWED_FIELDS, true)) {
            return response()->json(['message' => 'Document non autorisé.'], 404);
        }

        $authUser = Auth::guard('api')->user();
        if (!$authUser || ($authUser->role_id !== 1 && $authUser->id !== $userId)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        $targetUser = User::findOrFail($userId);
        $path = $targetUser->{$field};

        if (!$path) {
            return response()->json(['message' => 'Document introuvable.'], 404);
        }

        // Priorité au disque privé 'local', fallback 'public' pour anciens fichiers avant migration
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        return response()->json(['message' => 'Fichier introuvable.'], 404);
    }
}
