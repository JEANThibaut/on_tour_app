<?php

declare(strict_types=1);

namespace Structure\Controller;

use Doctrine\ORM\EntityManager;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EntityManagerFactory implements FactoryInterface
{
    /**
     * @param string $requestedName
     */
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): object
    {
        $entityManager = $container->get(EntityManager::class);
        return new $requestedName($entityManager);
    }
}
