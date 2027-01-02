<?php

namespace Payment\Payum\Controller;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PayumControllerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null)
    {
        // "PayumCapture" creates Payment\Payum\Controller\CaptureController
        $class = __NAMESPACE__ . '\\' . substr($requestedName, strlen('Payum')) . 'Controller';

        return new $class($container->get('payum'), $container->get('payum.security.http_request_verifier'));
    }

}
