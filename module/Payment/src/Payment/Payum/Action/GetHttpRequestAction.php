<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Action;

use Payum\Core\Action\ActionInterface;
use Payum\Core\Exception\RequestNotSupportedException;
use Payum\Core\Request\GetHttpRequest;
use Laminas\Http\Request;
use Psr\Container\ContainerInterface;

class GetHttpRequestAction implements ActionInterface
{
    /**
     * @var ContainerInterface
     */
    protected $serviceLocator;

    /**
     * @param ContainerInterface $serviceLocator
     */
    public function __construct(ContainerInterface $serviceLocator)
    {
        $this->serviceLocator = $serviceLocator;
    }

    /**
     * {@inheritDoc}
     */
    public function execute($request)
    {
        /** @var $request GetHttpRequest */
        if (false == $this->supports($request)) {
            throw RequestNotSupportedException::createActionNotSupported($this, $request);
        }

        /** @var Request $httpRequest */
        $httpRequest = $this->serviceLocator->get('Request');

        $request->query = $httpRequest->getQuery()->toArray();
        $request->request = $httpRequest->getPost()->toArray();
        $request->method = $httpRequest->getMethod();
        $request->uri = $httpRequest->getUriString();
        $request->clientIp = $httpRequest->getServer('REMOTE_ADDR');
        $request->userAgent = $httpRequest->getHeader('User-Agent');
    }

    /**
     * {@inheritDoc}
     */
    public function supports($request)
    {
        return $request instanceof GetHttpRequest;
    }
}
