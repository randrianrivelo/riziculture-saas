@if($meteo)
    <div class="rz-glass-card" style="display: flex; align-items: center; justify-content: space-between; padding: 24px 32px; margin-bottom: 24px; background: linear-gradient(135deg, rgba(47, 106, 73, 0.05) 0%, rgba(47, 106, 73, 0.15) 100%); border-left: 4px solid var(--rz-primary);">
        <div style="display: flex; align-items: center; gap: 24px;">
            <div style="color: {{ $color }};">
                @if($icon === 'sun') 
                    <x-lucide-sun class="w-16 h-16" />
                @elseif($icon === 'cloud-sun') 
                    <x-lucide-cloud-sun class="w-16 h-16" />
                @elseif($icon === 'cloud-fog') 
                    <x-lucide-cloud class="w-16 h-16" />
                @elseif($icon === 'cloud-rain') 
                    <x-lucide-cloud-rain class="w-16 h-16" />
                @elseif($icon === 'cloud-snow') 
                    <x-lucide-cloud-snow class="w-16 h-16" />
                @elseif($icon === 'cloud-showers-heavy') 
                    <x-lucide-cloud-rain class="w-16 h-16" /> {{-- Fallback avec cloud-rain --}}
                @elseif($icon === 'cloud-lightning') 
                    <x-lucide-cloud-lightning class="w-16 h-16" />
                @endif
            </div>
            <div>
                <div style="font-size: 14px; color: var(--rz-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                    {{ __('messages.dashboard.meteo') }} à {{ $meteo->exploitation?->localisation ?? 'Analamanga' }}
                </div>
                <div style="display: flex; align-items: baseline; gap: 16px;">
                    <div style="font-family: 'Cormorant Garamond', serif; font-size: 48px; font-weight: 700; color: var(--rz-heading); line-height: 1;">
                        {{ $meteo->temperature_moy }}°C
                    </div>
                    <div style="font-size: 16px; color: var(--rz-text);">
                        <strong>{{ $label }}</strong> — {{ $meteo->pluie_mm }} mm
                    </div>
                </div>
            </div>
        </div>
        <div style="text-align: right; font-size: 12px; color: var(--rz-muted);">
            <x-lucide-refresh-cw class="w-4 h-4" style="display:inline; margin-bottom: 2px;" />
            Mise à jour : {{ $meteo->updated_at->format('H:i') }}<br>
            @if($meteo->source->value === 'api')
                <span class="rz-badge rz-badge--success">API (Réel)</span>
            @else
                <span class="rz-badge rz-badge--warning">Secours (Simulé)</span>
            @endif
        </div>
    </div>
@endif