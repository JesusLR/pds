<?php

return [
    'sections' => [
        'dashboard',
        'modules',
        'cases',
        'executions',
        'settings',
        'users',
        'profile',
    ],
    'roles' => [
        'admin' => [
            'label' => 'Administrador',
            'sections' => ['*'],
        ],
        'tester' => [
            'label' => 'Tester',
            'sections' => ['dashboard', 'modules', 'cases', 'executions', 'profile'],
        ],
        'viewer' => [
            'label' => 'Visualizador',
            'sections' => ['dashboard', 'executions', 'profile'],
        ],
    ],
];