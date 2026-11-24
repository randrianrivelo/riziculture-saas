<?php

namespace App\Enums;

enum TypeMouvement: string
{
    case Initial      = 'initial';
    case Entree       = 'entree';
    case Sortie       = 'sortie';
    case Consommation = 'consommation';
    case Ajustement   = 'ajustement';
}