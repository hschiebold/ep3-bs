<?php

namespace Calendar\Controller\Plugin;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class DetermineSquaresFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new DetermineSquares($sm->get('Square\Manager\SquareManager'));
    }

}