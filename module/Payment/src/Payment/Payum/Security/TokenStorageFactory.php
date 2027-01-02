<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Security;

use Payment\Payum\Options\PayumOptions;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class TokenStorageFactory implements FactoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        /** @var PayumOptions $options */
        $options = $serviceLocator->get('payum.options');

        return is_object($options->getTokenStorage()) ?
            $options->getTokenStorage() :
            $serviceLocator->get($options->getTokenStorage())
        ;
    }
}
