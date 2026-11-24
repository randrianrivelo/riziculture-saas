<?php

namespace App\Enums;

enum Role: string
{
    case Administrateur = 'administrateur';
    case Responsable   = 'responsable';
    case Technicien    = 'technicien';

    public function libelle(): string
    {
        return match ($this) {
            self::Administrateur => __('messages.role.administrateur'),
            self::Responsable    => __('messages.role.responsable'),
            self::Technicien     => __('messages.role.technicien'),
        };
    }
}