<?php

namespace Base\Controller;

use Psr\Container\ContainerInterface;

/**
 * Replacement for the controller service locator removed in laminas-mvc 3.
 */
trait ContainerAwareTrait
{

    protected $container;

    public function setServiceLocator(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function getServiceLocator()
    {
        return $this->container;
    }

}
