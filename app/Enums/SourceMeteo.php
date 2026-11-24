<?php

namespace App\Enums;

enum SourceMeteo: string
{
    case Api     = 'api';
    case Secours = 'secours';
}