<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Registry;

use Payum\Core\Registry\SimpleRegistry;
use Psr\Container\ContainerInterface;

class ServiceLocatorAwareRegistry extends SimpleRegistry
{
    /**
     * @var ContainerInterface
     */
    protected $serviceLocator;

    public function setServiceLocator(ContainerInterface $serviceLocator)
    {
        $this->serviceLocator = $serviceLocator;
    }

    public function getServiceLocator()
    {
        return $this->serviceLocator;
    }

    /**
     * {@inheritDoc}
     */
    protected function getService($id)
    {
        return is_object($id) ? $id : $this->serviceLocator->get($id);
    }
}
