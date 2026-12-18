<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function sendForgotPasswordOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Si cet email existe, un code a été envoyé.', 'status' => 200]);
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($otp),
            'created_at' => now()
        ]);

        Mail::to($request->email)->send(new ForgotPasswordMail($otp));

        return response()->json(['message' => 'Si cet email existe, un code a été envoyé.', 'status' => 200]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6'
        ]);

        $resetData = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        // Vérification si le code existe, correspond au hash et n'a pas expiré (15 minutes)
        if (!$resetData || now()->subMinutes(15)->gt($resetData->created_at) || !Hash::check((string) $request->otp, $resetData->token)) {
            return response()->json(['message' => 'Code invalide ou expiré'], 422);
        }

        $tempToken = Str::random(60);

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->update([
                'token' => Hash::make($tempToken),
                'created_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'temp_token' => $tempToken,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'temp_token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $resetData = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$resetData || now()->subMinutes(15)->gt($resetData->created_at) || !Hash::check($request->temp_token, $resetData->token)) {
            return response()->json(['message' => 'Lien de réinitialisation invalide ou expiré'], 422);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'Lien de réinitialisation invalide ou expiré'], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Révoquer tous les tokens Passport actifs de l'utilisateur
        $user->tokens()->update(['revoked' => true]);

        // Supprimer le token utilisé
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Votre mot de passe a été modifié avec succès !', 'status' => 200]);
    }
}
