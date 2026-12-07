<?php

return [
    [
        'label' => 'messages.dashboard.titre',
        'icon' => 'layout-dashboard',
        'route' => 'tableau-de-bord',
        'roles' => ['administrateur', 'responsable', 'technicien'],
        'badge' => null,
    ],
    [
        'label' => 'messages.supervision.titre',
        'icon' => 'shield-check',
        'route' => 'admin.supervision.index',
        'roles' => ['administrateur'],
    ],
    [
        'label' => 'messages.admin.exploitations',
        'icon' => 'building-2',
        'route' => 'admin.exploitations.index',
        'roles' => ['administrateur'],
    ],
    [
        'label' => 'messages.admin.utilisateurs',
        'icon' => 'users',
        'route' => 'admin.users.index',
        'roles' => ['administrateur'],
    ],
    [
        'label' => 'messages.variete.titre',
        'icon' => 'wheat',
        'route' => 'admin.varietes.index',
        'roles' => ['administrateur'],
    ],
    [
        'label' => 'messages.technicien.titre',
        'icon' => 'hard-hat',
        'route' => 'responsable.techniciens.index',
        'roles' => ['responsable'],
    ],
    [
        'label' => 'messages.parcelle.titre',
        'icon' => 'map',
        'route' => 'parcelles.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.campagne.titre',
        'icon' => 'calendar',
        'route' => 'campagnes.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.estimation.titre',
        'icon' => 'trending-up', // Icône Lucide pour l'estimation
        'route' => 'estimations.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.incident.titre',
        'icon' => 'alert-triangle',
        'route' => 'incidents.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.intrant.titre',
        'icon' => 'package',
        'route' => 'intrants.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.recolte.titre',
        'icon' => 'tractor',
        'route' => 'recoltes.index',
        'roles' => ['responsable', 'technicien'],
    ],
    [
        'label' => 'messages.finance.titre',
        'icon' => 'wallet',
        'route' => 'finances.index',
        'roles' => ['responsable'],
    ],
];