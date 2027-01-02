<?php

namespace Calendar\View\Helper\Cell\Render;

use Laminas\ServiceManager\FactoryInterface;
use Laminas\ServiceManager\ServiceLocatorInterface;

class CellFactory implements FactoryInterface
{

    public function createService(ServiceLocatorInterface $sm)
    {
        return new Cell($sm->getServiceLocator()->get('Base\Manager\OptionManager'));
    }

}
