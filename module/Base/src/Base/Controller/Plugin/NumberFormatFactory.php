<?php

namespace Base\Controller\Plugin;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class NumberFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new NumberFormat($sm->get('ViewHelperManager')->get('NumberFormat'));
    }

}