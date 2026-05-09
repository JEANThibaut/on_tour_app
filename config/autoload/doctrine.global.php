<?php

return [
    'doctrine' => [
        'connection' => [
            'orm_default' => [
                'params' => [
                    'host'     => '127.0.0.1',
                    'port'     => '3306',
                    'dbname'   => 'on_tour_app',
                    'user'     => 'root',
                    'password' => '',
                    'charset'  => 'utf8mb4',
                    'driver'   => 'pdo_mysql',
                ],
            ],
        ],
        'configuration' => [
            'orm_default' => [
                'metadata_cache'    => 'array',
                'query_cache'       => 'array',
                'result_cache'      => 'array',
                'hydration_cache'   => 'array',
                'driver'            => 'orm_default',
                'generate_proxies'  => true,
                'proxy_dir'         => 'data/cache/DoctrineORMModule/Proxy',
                'proxy_namespace'   => 'DoctrineORMModule\Proxy',
                'entity_namespaces' => [],
                'datetime_functions' => [],
                'string_functions'  => [],
                'numeric_functions' => [],
                'filters'           => [],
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
        'cache' => [
            'array' => [
                'class' => \DoctrineModule\Cache\LaminasStorageCache::class,
                'instance' => 'doctrinemodule.cache.array',
            ],
        ],
    ],
];
