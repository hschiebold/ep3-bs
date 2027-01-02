<?php

namespace Base\View\Helper;

use Laminas\ServiceManager\FactoryInterface;
use Laminas\ServiceManager\ServiceLocatorInterface;

class PriceFormatPlainFactory implements FactoryInterface
{

    public function createService(ServiceLocatorInterface $sm)
    {
        return new PriceFormatPlain($sm->getServiceLocator()->get('Base\Manager\OptionManager'));
    }

}
