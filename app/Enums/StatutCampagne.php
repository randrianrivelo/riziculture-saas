<?php

namespace App\Enums;

enum StatutCampagne: string
{
    case Active   = 'active';
    case Terminee = 'terminee';
    case Annulee  = 'annulee';
}