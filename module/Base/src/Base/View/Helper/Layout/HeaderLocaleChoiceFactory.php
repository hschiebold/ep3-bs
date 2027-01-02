<?php

namespace Base\View\Helper\Layout;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class HeaderLocaleChoiceFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new HeaderLocaleChoice(
            $sm->get('Base\Manager\ConfigManager'),
            $sm->get('Base\Manager\OptionManager'),
            $sm->get('Request')->getUri());
    }

}
