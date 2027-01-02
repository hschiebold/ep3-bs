<?php

namespace Base\Controller\Plugin;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class DateFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new DateFormat($sm->get('ViewHelperManager')->get('DateFormat'));
    }

}