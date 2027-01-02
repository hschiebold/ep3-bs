<?php

namespace Base\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ConfigManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $configLocaleListener = $sm->get('Base\Manager\Listener\ConfigLocaleListener');

        $configManager = new ConfigManager($sm->get('Config'));

        $eventManager = $configManager->getEventManager();
        $configLocaleListener->attach($eventManager);

        $configManager->prepare();

        return $configManager;
    }

}