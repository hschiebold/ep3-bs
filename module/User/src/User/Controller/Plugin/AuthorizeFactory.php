<?php

namespace User\Controller\Plugin;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class AuthorizeFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new Authorize($sm->get('User\Manager\UserSessionManager'));
    }

}