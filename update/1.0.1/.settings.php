<?php
return [
    'ui.entity-selector' => [
        'value' => [
            'entities' => [
                [
                    'entityId' => 'awzota-user',
                    'provider' => [
                        'moduleId' => 'awz.ota',
                        'className' => '\\Awz\\Ota\\Access\\EntitySelectors\\User'
                    ],
                ],
                [
                    'entityId' => 'awzota-group',
                    'provider' => [
                        'moduleId' => 'awz.ota',
                        'className' => '\\Awz\\Ota\\Access\\EntitySelectors\\Group'
                    ],
                ],
            ]
        ],
        'readonly' => true,
    ]
];