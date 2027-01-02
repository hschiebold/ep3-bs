<?php

namespace Base\Service;

use RuntimeException;
use Laminas\EventManager\EventManager;
use Laminas\EventManager\EventManagerAwareInterface;
use Laminas\EventManager\EventManagerInterface;
use Laminas\EventManager\SharedEventManager;
use Laminas\I18n\Translator\TranslatorInterface;

abstract class AbstractService implements EventManagerAwareInterface
{

    protected $events;
    protected $translator;

    /**
     * Provides the service's event manager.
     *
     * @param EventManagerInterface $events
     * @return EventManagerInterface
     */
    public function setEventManager(EventManagerInterface $events)
    {
        $events->setIdentifiers(array(get_class($this)));

        return $this->events = $events;
    }

    /**
     * Gets the service's event manager.
     *
     * @return EventManagerInterface
     */
    public function getEventManager()
    {
        if ($this->events == null) {
            // With a shared manager set, the service manager initializer keeps this instance and its listeners
            $this->setEventManager(new EventManager(new SharedEventManager()));
        }

        return $this->events;
    }

    /**
     * Provides the translator for this service.
     *
     * @param TranslatorInterface $translator
     */
    public function setTranslator(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    /**
     * Gets the translator for this service.
     *
     * @return TranslatorInterface
     * @throws RuntimeException
     */
    public function getTranslator()
    {
        if (! $this->translator) {
            throw new RuntimeException('Translator has not yet been injected');
        }

        return $this->translator;
    }

    /**
     * Translates messages with the service's translator.
     *
     * @param string $message
     * @return string
     */
    protected function translate($message)
    {
        return $this->getTranslator()->translate($message);
    }

    /**
     * Convenience method to translate messages with the service's translator.
     *
     * @param string $message
     * @return string
     */
    protected function t($message)
    {
        return $this->translate($message);
    }

}