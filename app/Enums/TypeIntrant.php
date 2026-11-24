<?php

namespace App\Enums;

enum TypeIntrant: string
{
    case Semence   = 'semence';
    case Engrais   = 'engrais';
    case Pesticide = 'pesticide';
    case Autre     = 'autre';
}