<?php

namespace User\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class UserTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new UserTable(UserTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}