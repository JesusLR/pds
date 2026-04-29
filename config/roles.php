<?php

return [
    'sections' => [
        'dashboard',
        'modules',
        'cases',
        'executions',
        'ia',
        'ia.chatbot',
        'ia.prompts',
        'ia.evaluaciones',
        'ia.historial',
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