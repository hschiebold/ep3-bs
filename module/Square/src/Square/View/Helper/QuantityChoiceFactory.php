<?php

namespace Square\View\Helper;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class QuantityChoiceFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new QuantityChoice($sm->get('Base\Manager\OptionManager'));
    }

}