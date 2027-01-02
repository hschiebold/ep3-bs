<?php

namespace Backend\Form\ConfigSquare;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EditProductFormFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EditProductForm(
            $sm->get('Base\Manager\ConfigManager'),
            $sm->get('Square\Manager\SquareManager'));
    }

}