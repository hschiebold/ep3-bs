<?php

namespace User\Form;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class RegistrationFormFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new RegistrationForm(
            $sm->get('Base\Manager\OptionManager'),
            $sm->get('User\Manager\UserManager'));
    }

}