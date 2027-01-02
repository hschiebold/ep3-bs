<?php

namespace Base\View\Helper;

use Laminas\I18n\View\Helper\NumberFormat;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class NumberFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $configManager = $sm->get('Base\Manager\ConfigManager');

        $locale = $configManager->need('i18n.locale');

        $numberFormat = new NumberFormat();
        $numberFormat->setLocale($locale);

        return $numberFormat;
    }

}