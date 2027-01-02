<?php

namespace Backend\Form\User;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EditFormFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EditForm($sm->get('User\Manager\UserManager'),$sm->get('Base\Manager\ConfigManager'));
    }

}
