<?php

namespace Base\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class OptionTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new OptionTable(OptionTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}