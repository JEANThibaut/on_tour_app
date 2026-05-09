<?php

/**
 * Global Configuration Override
 *
 * You can use this file for overriding configuration values from modules, etc.
 * You would place values in here that are agnostic to the environment and not
 * sensitive to security.
 *
 * NOTE: In practice, this file will typically be INCLUDED in your source
 * control, so do not include passwords or other sensitive information in this
 * file.
 */

return [

    'session_config' => [
        'cookie_lifetime' => 60 * 60 * 24 * 30, // 30 jours
        'gc_maxlifetime'  => 60 * 60 * 24 * 30,
    ],

    'session_manager' => [],
    'session_storage' => [],
    'doctrine' => [
        'connection' => [
            'orm_default' => [
                'params' => [
                    'dbname'   => 'on_tour_app',
                    'user'     => 'root',          
                    'password' => '',            
                    'host'     => '127.0.0.1',
                    'driver'   => 'pdo_mysql',
                    'charset'  => 'utf8mb4',
                ],
            ],
        ],
        'driver' => [
            'orm_default' => [
                'class' => \Doctrine\ORM\Mapping\Driver\AttributeDriver::class,
                'paths' => [
                    __DIR__ . '/../../module/User/src/Entity',
                    __DIR__ . '/../../module/Structure/src/Entity',
                    __DIR__ . '/../../module/Tour/src/Entity',
                ],
            ],
        ],
    ],

    // Enregistrement de l'adaptateur Memory pour Laminas Cache
    'caches' => [
        'doctrinemodule.cache.array' => [
            'adapter' => 'memory',
            'options' => ['namespace' => 'DoctrineModule'],
        ],
    ],

    // Configuration du service manager pour enregistrer Memory dans le AdapterPluginManager
    'service_manager' => [
        'delegators' => [
            \Laminas\Cache\Storage\AdapterPluginManager::class => [
                \Laminas\Cache\Storage\Adapter\Memory\AdapterPluginManagerDelegatorFactory::class,
            ],
        ],
    ],

];
