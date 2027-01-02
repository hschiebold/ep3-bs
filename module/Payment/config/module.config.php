<?php

return array(
    'router' => array(
        'routes' => array(
            'payum_capture_do' => array(
                'type' => 'Segment',
                'options' => array(
                    'route' => '/payment/capture[/:payum_token]',
                    'constraints' => array(
                        'payum_token' => '[a-zA-Z0-9_-]+'
                    ),
                    'defaults' => array(
                        'controller' => 'PayumCapture',
                        'action' => 'do'
                    ),
                ),
            ),
            'payum_notify_do' => array(
                'type' => 'Segment',
                'options' => array(
                    'route' => '/payment/notify[/:payum_token]',
                    'constraints' => array(
                        'payum_token' => '[a-zA-Z0-9_-]+'
                    ),
                    'defaults' => array(
                        'controller' => 'PayumNotify',
                        'action' => 'do'
                    ),
                ),
            ),
            'payum_authorize_do' => array(
                'type' => 'Segment',
                'options' => array(
                    'route' => '/payment/authorize[/:payum_token]',
                    'constraints' => array(
                        'payum_token' => '[a-zA-Z0-9_-]+'
                    ),
                    'defaults' => array(
                        'controller' => 'PayumAuthorize',
                        'action' => 'do'
                    ),
                ),
            ),
            'payum_confirm_do' => array(
                'type' => 'Segment',
                'options' => array(
                    'route' => '/payment/confirm[/:payum_token]',
                    'constraints' => array(
                        'payum_token' => '[a-zA-Z0-9_-]+'
                    ),
                    'defaults' => array(
                        'controller' => 'PayumConfirm',
                        'action' => 'do'
                    ),
                ),
            ),
            'payum_refund_do' => array(
                'type' => 'Segment',
                'options' => array(
                    'route' => '/payment/refund[/:payum_token]',
                    'constraints' => array(
                        'payum_token' => '[a-zA-Z0-9_-]+'
                    ),
                    'defaults' => array(
                        'controller' => 'PayumRefund',
                        'action' => 'do'
                    ),
                ),
            ),
            'payment' => array(
                'type' => 'Literal',
                'options' => array(
                    'route' => '/payment',
                    'defaults' => array(
                        'controller' => 'Payment\Controller\Payment',
                    ),
                ),
                'may_terminate' => false,
                'child_routes'  => array(
                    'booking' => array(
                        'type' => 'Literal',
                        'options' => array(
                            'route' => '/booking',
                        ),
                        'may_terminate' => false,
                        'child_routes'  => array(
                            'done' => array(
                                'type' => 'segment',
                                'options' => array(
                                    'route'    => '/done[/:payum_token]',
                                    'defaults' => array(
                                        'action' => 'done',
                                    ),
                                ),
                            ),
                            'confirm' => array(
                                'type' => 'segment',
                                'options' => array(
                                    'route'    => '/confirm[/:payum_token]',
                                    'defaults' => array(
                                        'action' => 'confirm',
                                    ),
                                ),
                            ),
                            'webhook' => array(
                                'type' => 'Literal',
                                'options' => array(
                                    'route'    => '/webhook',
                                    'defaults' => array(
                                        'action' => 'webhook',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        ),
    ),

    'controllers' => array(
        'invokables' => array(
            'Payment\Controller\Payment' => 'Payment\Controller\PaymentController',
        ),
        'factories' => array(
            'PayumCapture' => 'Payment\Payum\Controller\PayumControllerFactory',
            'PayumNotify' => 'Payment\Payum\Controller\PayumControllerFactory',
            'PayumAuthorize' => 'Payment\Payum\Controller\PayumControllerFactory',
            'PayumConfirm' => 'Payment\Payum\Controller\PayumControllerFactory',
            'PayumRefund' => 'Payment\Payum\Controller\PayumControllerFactory',
        ),
    ),

    'service_manager' => array(
        'factories' => array(
            'Payment\Manager\PaymentManager' => 'Payment\Manager\PaymentManagerFactory',

            'payum' => 'Payment\Payum\Registry\RegistryFactory',
            'payum.options' => 'Payment\Payum\Options\PayumOptionsFactory',
            'payum.security.token_storage' => 'Payment\Payum\Security\TokenStorageFactory',
            'payum.security.token_factory' => 'Payment\Payum\Security\TokenFactoryFactory',
            'payum.security.http_request_verifier' => 'Payment\Payum\Security\HttpRequestVerifierFactory',
        ),
    ),

    'payum' => array(
        'token_storage' => null,
        'gateways'      => array(),
        'storages'      => array(),
    ),

    'view_manager' => array(
        'template_path_stack' => array(
            __DIR__ . '/../view',
        ),
    ),
);
