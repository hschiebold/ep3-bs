<?php

namespace Square\View\Helper;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PricingSummaryFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new PricingSummary(
            $sm->get('Base\Manager\OptionManager'),
            $sm->get('Square\Manager\SquarePricingManager'),
            $sm->get('User\Manager\UserSessionManager'));
    }

}