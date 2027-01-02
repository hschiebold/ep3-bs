<?php

namespace Base\View\Helper;

use Laminas\I18n\View\Helper\CurrencyFormat;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class CurrencyFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $configManager = $sm->get('Base\Manager\ConfigManager');

        $locale = $configManager->need('i18n.locale');
        $currency = $configManager->need('i18n.currency');

        $currencyFormat = new CurrencyFormat();
        $currencyFormat->setCurrencyCode($currency);
        $currencyFormat->setLocale($locale);

        return $currencyFormat;
    }

}