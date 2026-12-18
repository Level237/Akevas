<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use Notifiable;

    public $expo_push_token;

    public function __construct(string $token)
    {
        $this->expo_push_token = $token;
    }

    // Cette méthode indique à Laravel quel "champ" contient le token pour notre canal Expo
    public function routeNotificationForExpo()
    {
        return $this->expo_push_token;
    }
}
