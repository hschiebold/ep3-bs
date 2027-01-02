<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Security;

use Payment\Payum\Options\PayumOptions;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class HttpRequestVerifierFactory implements FactoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        return new HttpRequestVerifier(
            $serviceLocator->get('payum.security.token_storage')
        );
    }
}
