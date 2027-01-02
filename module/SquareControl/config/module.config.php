<?php

return array(
    'router' => array(
        'routes' => array(
            'squarecontrol' => array(
                'type' => 'Literal',
                'options' => array(
                    'route' => '/squarecontrol',
                ),
                'may_terminate' => false,
            ),
        ),
    ),

    'controllers' => array(
        'invokables' => array(
            'SquareControl\Controller\SquareControl' => 'SquareControl\Controller\SquareControlController',
        ),
    ),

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
