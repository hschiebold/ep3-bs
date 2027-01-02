<?php

namespace Backend\View\Helper\Square;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ProductFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new ProductFormat($sm->get('Square\Manager\SquareManager'));
    }

}