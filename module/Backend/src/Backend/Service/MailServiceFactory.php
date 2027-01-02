<?php

namespace Backend\Service;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class MailServiceFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new MailService(
            $sm->get('Base\Service\MailService'),
            $sm->get('Base\Manager\ConfigManager'),
            $sm->get('Base\Manager\OptionManager'));
    }

}