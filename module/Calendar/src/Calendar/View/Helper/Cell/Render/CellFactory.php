<?php

namespace Calendar\View\Helper\Cell\Render;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class CellFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new Cell($sm->get('Base\Manager\OptionManager'));
    }

}
