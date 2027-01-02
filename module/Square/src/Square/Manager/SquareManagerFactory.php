<?php

namespace Square\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquareManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $configManager = $sm->get('Base\Manager\ConfigManager');

        $locale = $configManager->need('i18n.locale');

        return new SquareManager(
            $sm->get('Square\Table\SquareTable'),
            $sm->get('Square\Table\SquareMetaTable'),
            $locale);
    }

}