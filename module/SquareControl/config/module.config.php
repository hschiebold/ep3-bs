<?php

return array(
    'service_manager' => array(
        'factories' => array(
            'SquareControl\Service\SquareControlService' => 'SquareControl\Service\SquareControlServiceFactory',
            'Laminas\Session\Config\ConfigInterface' => 'Laminas\Session\Service\SessionConfigFactory',
            'Laminas\Session\SessionManager' => 'Laminas\Session\Service\SessionManagerFactory',
        ),
    ),

    'view_manager' => array(
        'template_path_stack' => array(
            __DIR__ . '/../view',
        ),
    ),
);
