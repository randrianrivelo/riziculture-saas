<?php

namespace App\View\Components;

use App\Models\MeteoReleve;
use Illuminate\View\Component;
use Illuminate\View\View;

class WidgetMeteo extends Component
{
    public $meteo;
    public $icon;
    public $label;
    public $color;

    public function __construct(?MeteoReleve $meteo = null)
    {
        $this->meteo = $meteo;

        if (! $meteo) {
            return;
        }

        $code = $meteo->weather_code ?? 0;
        $this->icon = 'sun';
        $this->label = 'Ciel dégagé';
        $this->color = '#f59e0b';

        if ($code >= 1 && $code <= 3) {
            $this->icon = 'cloud-sun'; $this->label = 'Partiellement nuageux'; $this->color = '#60a5fa';
        } elseif ($code >= 45 && $code <= 48) {
            $this->icon = 'cloud-fog'; $this->label = 'Brouillard'; $this->color = '#9ca3af';
        } elseif ($code >= 51 && $code <= 67) {
            $this->icon = 'cloud-rain'; $this->label = 'Pluie'; $this->color = '#3b82f6';
        } elseif ($code >= 71 && $code <= 77) {
            $this->icon = 'cloud-snow'; $this->label = 'Neige'; $this->color = '#93c5fd';
        } elseif ($code >= 80 && $code <= 82) {
            $this->icon = 'cloud-showers-heavy'; $this->label = 'Averses'; $this->color = '#1d4ed8';
        } elseif ($code >= 95 && $code <= 99) {
            $this->icon = 'cloud-lightning'; $this->label = 'Orage'; $this->color = '#7c3aed';
        }
    }

    public function render(): View
    {
        return view('components.widget-meteo');
    }
}