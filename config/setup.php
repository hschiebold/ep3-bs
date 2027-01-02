<?php
/**
 * Setup configuration bootstrap
 *
 * Don't worry about this file. It is irrelevant for the actual system
 * and is only used for the first setup.
 */

/**
 * Development mode
 *
 * Should always be enabled during setup
 */
define('EP3_BS_DEV', true);

/**
 * Setup configuration array
 */
return array(
    'modules' => array(
        'Laminas\Router',
        'Laminas\Db',
        'Laminas\Filter',
        'Laminas\Hydrator',
        'Laminas\InputFilter',
        'Laminas\Validator',
        'Laminas\Form',
        'Laminas\I18n',
        'Laminas\Mvc\I18n',
        'Laminas\Session',
        'Laminas\Mail',
        'Laminas\Mvc\Plugin\FlashMessenger',
        'Base',
        'Setup',
        'Square',
        'User',
    ),
    'module_listener_options' => array(
        'config_glob_paths' => array(
            'config/autoload/{,*.}{global,local}.php',
        ),
        'module_paths' => array(
            'module',
            'vendor',
        ),
        'config_cache_enabled' => ! EP3_BS_DEV,
        'config_cache_key' => 'ep3-bs-setup',
        'module_map_cache_enabled' => ! EP3_BS_DEV,
        'module_map_cache_key' => 'ep3-bs-setup',
        'cache_dir' => getcwd() . '/data/cache/',
    ),
);
