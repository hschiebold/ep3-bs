<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Options;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PayumOptionsFactory implements FactoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        $options = $serviceLocator->get('Config');

        return new PayumOptions($options['payum']);
    }
}
