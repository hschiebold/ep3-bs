<?php

namespace Base\View\Helper;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PriceFormatPlainFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new PriceFormatPlain($sm->get('Base\Manager\OptionManager'));
    }

}
