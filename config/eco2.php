<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Eco2 Configuration
    |--------------------------------------------------------------------------
    */

    // Clé API pour les capteurs IoT (Arduino)
    'iot_api_key' => env('ECO2_IOT_API_KEY', 'eco2-iot-secret-key'),

    // Configuration des alertes
    'alertes' => [
        // Durée avant qu'une alerte soit considérée comme non-répondue (heures)
        'delai_escalade' => env('ECO2_ALERTE_ESCALADE_HEURES', 2),

        // Activer les notifications SMS pour les alertes critiques
        'sms_critique_actif' => env('ECO2_SMS_CRITIQUE', true),
    ],

    // Configuration de la surveillance
    'surveillance' => [
        // Intervalle de vérification des stations déconnectées (minutes)
        'check_stations_interval' => env('ECO2_CHECK_STATIONS_MINUTES', 30),

        // Distance max avant alerte hors-zone (mètres)
        'distance_alerte_hors_zone' => env('ECO2_DISTANCE_HORS_ZONE', 5000),

        // Seuil batterie faible traceur (%)
        'seuil_batterie_traceur' => env('ECO2_SEUIL_BATTERIE_TRACEUR', 20),
    ],

    // Parcs naturels de Côte d'Ivoire
    'parcs' => [
        'tai' => [
            'nom' => 'Parc National de Taï',
            'superficie_km2' => 5360,
        ],
        'comoe' => [
            'nom' => 'Parc National de la Comoé',
            'superficie_km2' => 11500,
        ],
        'banco' => [
            'nom' => 'Parc National du Banco',
            'superficie_km2' => 30,
        ],
        'mont_sangbe' => [
            'nom' => 'Parc National du Mont Sangbé',
            'superficie_km2' => 950,
        ],
        'marahoue' => [
            'nom' => 'Parc National de la Marahoué',
            'superficie_km2' => 1010,
        ],
        'azagny' => [
            'nom' => 'Parc National d\'Azagny',
            'superficie_km2' => 190,
        ],
        'iles_ehotile' => [
            'nom' => 'Parc National des Îles Ehotilé',
            'superficie_km2' => 5.5,
        ],
        'mont_peko' => [
            'nom' => 'Parc National du Mont Péko',
            'superficie_km2' => 340,
        ],
    ],
];
