<?php
// Adapted from payum/payum-module (MIT license)
namespace Payment\Payum\Security;

use Payum\Core\Security\AbstractTokenFactory;
use Laminas\Mvc\Controller\Plugin\Url;

class TokenFactory extends AbstractTokenFactory
{
    /**
     * @var Url
     */
    protected $urlPlugin;

    /**
     * @param Url $urlPlugin
     */
    public function setUrlPlugin(Url $urlPlugin)
    {
        $this->urlPlugin = $urlPlugin;
    }

    /**
     * @param string $path
     * @param array $parameters
     *
     * @return string
     */
    protected function generateUrl($path, array $parameters = array())
    {
        return $this->urlPlugin->fromRoute($path, $parameters, array('force_canonical' => true));
    }
}
