<?php

/**
 * Carte Safi / zone industrielle OCP — coordonnées indicatives pour affichage S1–S4.
 * Les couleurs dynamiques viennent des MapStatus en base.
 */
return [
    'center' => [32.305, -9.235],
    /**
     * Zone industrielle OCP — au sud de l’agglomération de Safi (panache vers le nord).
     */
    'ocp_source' => [
        'lat' => 32.276,
        'lng' => -9.248,
        'label' => 'Zone industrielle OCP (sud Safi)',
    ],
    /** Référence ville / nord — cible du panache quand le vent pousse vers Safi */
    'safi_target' => [
        'lat' => 32.318,
        'lng' => -9.228,
        'label' => 'Safi (agglomération)',
    ],
    'bounds' => [
        'southWest' => [32.265, -9.32],
        'northEast' => [32.345, -9.14],
    ],
    'labels' => [
        'city' => 'Safi',
        'industrial' => 'Zone industrielle OCP',
    ],
    /*
     * Polygones [lat, lng] en ordre (fermé implicitement par Leaflet).
     * Quatre périmètres autour du site côtier (approximation cartographique).
     */
    'zones' => [
        'S1' => [
            'polygon' => [
                [32.318, -9.28],
                [32.332, -9.28],
                [32.332, -9.25],
                [32.318, -9.25],
            ],
            'heat_radius' => 900,
        ],
        'S2' => [
            'polygon' => [
                [32.302, -9.27],
                [32.318, -9.27],
                [32.318, -9.23],
                [32.302, -9.23],
            ],
            'heat_radius' => 1100,
        ],
        'S3' => [
            'polygon' => [
                [32.312, -9.24],
                [32.328, -9.24],
                [32.328, -9.20],
                [32.312, -9.20],
            ],
            'heat_radius' => 1000,
        ],
        'S4' => [
            'polygon' => [
                [32.308, -9.26],
                [32.322, -9.26],
                [32.322, -9.22],
                [32.308, -9.22],
            ],
            'heat_radius' => 800,
        ],
    ],
];
