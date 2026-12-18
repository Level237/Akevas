<?php

namespace App\Core\Auth;

enum Portal: string
{
    case Client = 'client';
    case Admin = 'admin';
    case Seller = 'seller';
    case Delivery = 'delivery';

    public function roleId(): int
    {
        return match ($this) {
            self::Admin => 1,
            self::Seller => 2,
            self::Client => 3,
            self::Delivery => 4,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Client => 'Akevas Marketplace',
            self::Admin => 'Akevas Administration',
            self::Seller => 'Akevas Espace Vendeur',
            self::Delivery => 'Akevas Espace Livreur',
        };
    }

    public function domain(): string
    {
        return (string) config("akevas.domains.{$this->value}");
    }

    public function loginRoute(): string
    {
        return "{$this->value}.login";
    }

    public function homeRoute(): string
    {
        return match ($this) {
            self::Client => 'client.home',
            self::Admin => 'admin.dashboard',
            self::Seller => 'seller.dashboard',
            self::Delivery => 'delivery.dashboard',
        };
    }

    public static function fromHost(string $host): self
    {
        $normalized = strtolower(preg_replace('/:\d+$/', '', $host));

        foreach (self::cases() as $portal) {
            if (strtolower($portal->domain()) === $normalized) {
                return $portal;
            }
        }

        return self::Client;
    }
}
