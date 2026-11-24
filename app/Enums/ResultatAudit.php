<?php

namespace App\Enums;

enum ResultatAudit: string
{
    case Succes = 'succes';
    case Refus  = 'refus';
    case Erreur = 'erreur';
}