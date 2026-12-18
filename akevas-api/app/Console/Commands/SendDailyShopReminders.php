<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Notifications\Customer\DailyShopReminderNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class SendDailyShopReminders extends Command
{
    protected $signature = 'akevas:notify-daily-shops {timeOfDay : morning, afternoon, or evening}';
    protected $description = 'Envoie une notification de rappel pour visiter les boutiques';

    public function handle()
    {
        $timeOfDay = $this->argument('timeOfDay');
        
        if (!in_array($timeOfDay, ['morning', 'afternoon', 'evening'])) {
            $this->error('Le moment de la journée doit être morning, afternoon ou evening.');
            return Command::FAILURE;
        }

        $this->info("🔍 Recherche des utilisateurs avec role_id = 3...");
        
        // On récupère les utilisateurs pour les inspecter
        $users = User::where("role_id", 3)->get();
        $this->info("Nombre d'utilisateurs trouvés : " . $users->count());

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($users as $user) {
            // VÉRIFICATION EXPLICITE DU TOKEN
            if (empty($user->expo_push_token)) {
                $this->warn("⚠️ IGNORÉ : Utilisateur ID {$user->id} ({$user->email}) n'a PAS de token Expo enregistré.");
                $skippedCount++;
            } else {
                $this->info("✅ ENVOI : Utilisateur ID {$user->id} (Token: " . substr($user->expo_push_token, 0, 25) . "...)");
                $user->notify(new DailyShopReminderNotification($timeOfDay));
                $sentCount++;
            }
        }

        $this->info("----------------------------------------");
        $this->info("📊 Résumé : {$sentCount} envoyés, {$skippedCount} ignorés (token manquant).");
        
        Log::info("Notifications daily shops : {$sentCount} envoyés, {$skippedCount} ignorés.");

        return Command::SUCCESS;
    }
}