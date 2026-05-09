<?php

declare(strict_types=1);

namespace Tour;

use Laminas\Router\Http\Segment;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router' => [
        'routes' => [
            'tours' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/tours[/:action[/:id]]',
                    'constraints' => [
                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                        'id'     => '[0-9]+',
                    ],
                    'defaults' => [
                        'controller' => Controller\TourController::class,
                        'action'     => 'index',
                    ],
                ],
            ],
            'tour_teams' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/tours/:tourId/teams[/:action[/:id]]',
                    'constraints' => [
                        'tourId' => '[0-9]+',
                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                        'id'     => '[0-9]+',
                    ],
                    'defaults' => [
                        'controller' => Controller\TourTeamController::class,
                        'action'     => 'index',
                    ],
                ],
            ],
            'tour_members' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/tours/:tourId/members[/:action[/:id]]',
                    'constraints' => [
                        'tourId' => '[0-9]+',
                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                        'id'     => '[0-9]+',
                    ],
                    'defaults' => [
                        'controller' => Controller\TourMemberController::class,
                        'action'     => 'index',
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\TourController::class => Controller\EntityManagerFactory::class,
            Controller\TourTeamController::class => Controller\EntityManagerFactory::class,
            Controller\TourMemberController::class => Controller\EntityManagerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
    'doctrine' => [
        'driver' => [
            'tour_entities' => [
                'class' => \Doctrine\ORM\Mapping\Driver\AttributeDriver::class,
                'paths' => [__DIR__ . '/../src/Entity'],
            ],
            'orm_default' => [
                'drivers' => [
                    'Tour\Entity' => 'tour_entities',
                ],
            ],
        ],
    ],
];
