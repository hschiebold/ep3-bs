<?php

namespace Booking\Service\Listener;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class NotificationListenerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new NotificationListener(
            $sm->get('Base\Manager\OptionManager'),
            $sm->get('Base\Manager\ConfigManager'),
            $sm->get('Booking\Manager\ReservationManager'),
            $sm->get('Booking\Manager\Booking\BillManager'),
            $sm->get('Square\Manager\SquareManager'),
            $sm->get('User\Manager\UserManager'),
            $sm->get('User\Service\MailService'),
            $sm->get('Backend\Service\MailService'),
            $sm->get('ViewHelperManager')->get('DateFormat'),
            $sm->get('ViewHelperManager')->get('DateRange'),
            $sm->get('ViewHelperManager')->get('PriceFormatPlain'),
            $sm->get('Translator'));
    }

}
