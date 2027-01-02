<?php

namespace Base\Service;

use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class MailService extends AbstractService
{

    protected $mailTransportService;
    protected $mailTransport;

    public function __construct(MailTransportService $mailTransportService)
    {
        $this->mailTransportService = $mailTransportService;
        $this->mailTransport = $mailTransportService->getTransport();
    }

    public function sendPlain($fromAddress, $fromName, $replyToAddress, $replyToName, $toAddress, $toName,
        $subject, $text, array $attachments = array())
    {
        $mail = $this->createMail($fromAddress, $fromName, $replyToAddress, $replyToName, $toAddress, $toName,
            $subject, $attachments);
        $mail->text($text, 'utf-8');

        $this->dispatch($mail);
    }

    public function sendHtml($fromAddress, $fromName, $replyToAddress, $replyToName, $toAddress, $toName,
        $subject, $html, array $attachments = array())
    {
        $mail = $this->createMail($fromAddress, $fromName, $replyToAddress, $replyToName, $toAddress, $toName,
            $subject, $attachments);
        $mail->html($html, 'utf-8');

        $this->dispatch($mail);
    }

    protected function createMail($fromAddress, $fromName, $replyToAddress, $replyToName, $toAddress, $toName,
        $subject, array $attachments)
    {
        $mail = new Email();

        if ($fromAddress) {
            $mail->from(new Address($fromAddress, (string) $fromName));
        }

        if ($replyToAddress) {
            $mail->replyTo(new Address($replyToAddress, (string) $replyToName));
        }

        if ($toAddress) {
            $mail->to(new Address($toAddress, (string) $toName));
        }

        $mail->subject((string) $subject);

        foreach ($attachments as $attachment) {
            $mail->attach($attachment['content'], $attachment['name'], $attachment['type']);
        }

        return $mail;
    }

    protected function dispatch(Email $mail)
    {
        $this->mailTransport->send($mail);

        $this->getEventManager()->trigger('send', $mail);
    }

}
