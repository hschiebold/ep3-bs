<?php

namespace Payment\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PaymentManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $configManager = $sm->get('Base\Manager\ConfigManager');
        $optionManager = $sm->get('Base\Manager\OptionManager');
        $bookingManager = $sm->get('Booking\Manager\BookingManager');
        $reservationManager = $sm->get('Booking\Manager\ReservationManager');
        $payumStorage = $sm->get('payum')->getStorage('Application\Model\PaymentDetails');
        $payumTokenStorage = $sm->get('payum.options')->getTokenStorage();
        $payumTokenFactory = $sm->get('payum.security.token_factory');

        return new PaymentManager($configManager, $optionManager, $bookingManager, $reservationManager, $payumStorage, $payumTokenStorage, $payumTokenFactory);
    }

}
