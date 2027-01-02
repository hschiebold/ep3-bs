<?php

namespace User\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class UserSessionManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new UserSessionManager(
            $sm->get('Base\Manager\ConfigManager'),
            $sm->get('User\Manager\UserManager'),
            $sm->get('Laminas\Session\SessionManager'));
    }

}