<?php

namespace Base\Service;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class MailTransportServiceFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new MailTransportService($sm->get('Base\Manager\ConfigManager'));
    }

}