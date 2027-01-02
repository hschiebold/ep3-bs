<?php

namespace User\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class UserManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new UserManager(
            $sm->get('User\Table\UserTable'),
            $sm->get('User\Table\UserMetaTable'));
    }

}