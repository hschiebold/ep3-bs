<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Security;

use Payum\Core\Security\GenericTokenFactory;
use Laminas\Mvc\Controller\PluginManager;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class TokenFactoryFactory implements FactoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        /** @var PluginManager $plugins */
        $plugins = $serviceLocator->get('ControllerPluginManager');

        $tokenFactory = new TokenFactory(
            $serviceLocator->get('payum.security.token_storage'),
            $serviceLocator->get('payum')
        );
        $tokenFactory->setUrlPlugin($plugins->get('url'));

        return new GenericTokenFactory($tokenFactory, array(
            'capture' => 'payum_capture_do',
            'notify' => 'payum_notify_do',
            'authorize' => 'payum_authorize_do',
            'confirm' => 'payum_confirm_do',
            'refund' => 'payum_refund_do'
        ));
    }
}
