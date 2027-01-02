<?php

namespace Base\View\Helper;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class MessagesFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $serviceManager = $sm;

        if ($serviceManager->has('User\Manager\UserSessionManager')) {
            $userSessionManager = $serviceManager->get('User\Manager\UserSessionManager');

            $user = $userSessionManager->getSessionUser();
        } else {
            $user = null;
        }

        $messages = new Messages();

        if ($user) {
            $flashMessenger = $serviceManager
                ->get('ControllerPluginManager')
                ->get('FlashMessenger');

            $messages->setFlashMessenger($flashMessenger);
        }

        return $messages;
    }

}