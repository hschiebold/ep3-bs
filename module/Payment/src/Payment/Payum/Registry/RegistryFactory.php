<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Registry;

use Payment\Payum\Action\GetHttpRequestAction;
use Payment\Payum\Options\PayumOptions;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class RegistryFactory implements FactoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        /** @var PayumOptions $options */
        $options = $serviceLocator->get('payum.options');

        $registry = new ServiceLocatorAwareRegistry(
            $options->getGateways(),
            $options->getStorages(),
            array()
        );
        
        //TODO: quick fix. we should avoid early init of services. has to be reworked to be lazy
        $registry->setServiceLocator($serviceLocator);

        $getHttpRequestAction = new GetHttpRequestAction($serviceLocator);
        foreach ($registry->getGateways() as $gateway) {
            $gateway->addAction($getHttpRequestAction);
        }

        return $registry;
    }
}
