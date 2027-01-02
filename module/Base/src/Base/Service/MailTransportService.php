<?php

namespace Base\Service;

use Base\Manager\ConfigManager;
use RuntimeException;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Transport\NativeTransportFactory;
use Symfony\Component\Mailer\Transport\Smtp\Auth\CramMd5Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\LoginAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\PlainAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class MailTransportService extends AbstractService
{

    protected $configManager;

    protected $transport;

    public function __construct(ConfigManager $configManager)
    {
        $this->configManager = $configManager;
    }

    public function getTransport()
    {
        if (! $this->transport) {
            $mailType = $this->configManager->need('mail.type');

            switch ($mailType) {
                case 'sendmail':
                    // Uses sendmail_path from php.ini, just like PHP's mail() function
                    $this->transport = (new NativeTransportFactory())->create(new Dsn('native', 'default'));
                    break;
                case 'smtp':
                case 'smtp-tls':
                    $this->transport = $this->createSmtpTransport($mailType == 'smtp-tls');
                    break;
                case 'file':
                    $this->transport = new FileTransport(
                        $this->configManager->get('mail.file.path', getcwd() . '/data/mails'));
                    break;
                default:
                    throw new RuntimeException(sprintf($this->translate('Invalid mail type %s specified'), $mailType));
            }
        }

        return $this->transport;
    }

    protected function createSmtpTransport($requireTls)
    {
        $port = $this->configManager->get('mail.port');

        if (! is_numeric($port)) {
            $port = $requireTls ? 587 : 25;
        }

        $transport = new EsmtpTransport($this->configManager->need('mail.host'), (int) $port, false);

        // 'smtp' stays unencrypted, 'smtp-tls' insists on STARTTLS
        $transport->setAutoTls($requireTls);
        $transport->setRequireTls($requireTls);

        $authenticators = array(
            'plain' => PlainAuthenticator::class,
            'login' => LoginAuthenticator::class,
            'crammd5' => CramMd5Authenticator::class,
        );

        $auth = strtolower($this->configManager->need('mail.auth'));

        // 'smtp' as auth type means no authentication
        if (isset($authenticators[$auth])) {
            $transport->setAuthenticators(array(new $authenticators[$auth]()));
            $transport->setUsername($this->configManager->need('mail.user'));
            $transport->setPassword($this->configManager->need('mail.pw'));
        } else if ($auth != 'smtp') {
            throw new RuntimeException(sprintf('Invalid mail auth type %s specified', $auth));
        }

        return $transport;
    }

}
