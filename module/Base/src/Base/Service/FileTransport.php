<?php

namespace Base\Service;

use RuntimeException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Saves mails to files instead of sending them (mail.type 'file').
 */
class FileTransport extends AbstractTransport
{

    protected $path;

    public function __construct($path)
    {
        parent::__construct();

        $this->path = rtrim($path, '/');
    }

    protected function doSend(SentMessage $message): void
    {
        $file = sprintf('%s/mail_%s_%s.eml', $this->path, date('Ymd_His'), bin2hex(random_bytes(4)));

        if (! is_dir($this->path) || file_put_contents($file, $message->toString()) === false) {
            throw new RuntimeException(sprintf('Could not write mail to %s', $file));
        }
    }

    public function __toString(): string
    {
        return 'file://' . $this->path;
    }

}
