<?php

namespace App\Enum;

enum StatutAvion: string
{
    case Actif = 'actif';
    case Maintenance = 'maintenance';
    case HorsService = 'hors_service';

    public function label(): string
    {
        return match ($this) {
            self::Actif => 'Actif',
            self::Maintenance => 'En maintenance',
            self::HorsService => 'Hors service',
        };
    }

    /** Couleur Bootstrap du badge : text-bg-{{ avion.statut.badge }} */
    public function badge(): string
    {
        return match ($this) {
            self::Actif => 'success',
            self::Maintenance => 'warning',
            self::HorsService => 'danger',
        };
    }
}
