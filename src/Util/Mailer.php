<?php

declare(strict_types=1);


namespace Tsl\Util;

class Mailer
{
    const AUTO_RESET_ENABLED = true;

    const AUTO_RESET_DISABLED = false;

    /**
     * Original Mailer instance.
     */
    protected $mailer;

    /**
     * Flag if auto-reset is enabled.
     *
     * @var bool
     */
    protected $auto_reset;

    /**
     * Create a new Mailer instance.
     *
     * @param object $mailer
     * @param bool $enable_auto_reset
     */
    public function __construct($mailer = null, $enable_auto_reset = self::AUTO_RESET_ENABLED)
    {
        $this->setMailer($mailer);
        $this->setAutoReset($enable_auto_reset);
    }

    /**
     * In case we are accessing Mailer specific functions, we can pass it to parent class to take care of
     * Sending methods will be intercepted and transport will be reset if required.
     *
     * @param $method
     * @param array $args
     * @return mixed
     */
    public function __call($method, array $args)
    {
        $intercepted_methods = [
            'raw',
            'plain',
            'send',
        ];

        if ($this->autoResetEnabled() && in_array($method, $intercepted_methods)) {
            $this->resetSwiftTransport();
        }

        return call_user_func_array([$this->mailer, $method], $args);
    }

    /**
     * Sets custom mailer.
     *
     * @param object $mailer
     * @return Mailer
     */
    public function setMailer($mailer)
    {
        $this->mailer = $mailer;

        return $this;
    }

    /**
     * Enables auto reset.
     *
     * @return Mailer
     */
    public function enableAutoReset()
    {
        return $this->setAutoReset(self::AUTO_RESET_ENABLED);
    }

    /**
     * Enables auto reset.
     *
     * @return Mailer
     */
    public function disableAutoReset()
    {
        return $this->setAutoReset(self::AUTO_RESET_DISABLED);
    }

    /**
     * Enables auto reset.
     *
     * @return Mailer
     */
    public function autoResetEnabled()
    {
        return $this->auto_reset === self::AUTO_RESET_ENABLED;
    }

    /**
     * Manual reset for SMTP adapter.
     *
     * @return Mailer
     */
    public function reset()
    {
        $this->resetSwiftTransport();

        return $this;
    }

    /**
     * Sets flag for auto reset.
     *
     * @param bool $status
     * @return Mailer
     */
    protected function setAutoReset($status)
    {
        $this->auto_reset = $status;

        return $this;
    }

    /**
     * Get the Swift Mailer Transport instance.
     *
     * @return null|\Swift_Transport
     */
    protected function getSwiftMailerTransport()
    {
        if (! $mailer = $this->mailer) {
            return null;
        }

        if (! $swift_mailer = $mailer) {
            return null;
        }

        if (! is_a($swift_mailer, '\Swift_Mailer')) {
            return null;
        }

        return $swift_mailer->getTransport();
    }

    /**
     * Reset Swift Mailer SMTP transport adapter.
     */
    protected function resetSwiftTransport()
    {
        if (! $transport = $this->getSwiftMailerTransport()) {
            return;
        }

        if (! is_a($transport, '\Swift_Transport_AbstractSmtpTransport')) {
            return;
        }

        if (! $transport->isStarted()) {
            $transport->start();

            return;
        }

        try {
            // Send RESET to restart the SMTP status and check if it's ready for running
            $transport->reset();
        } catch (\Exception $e) {
            // In case of failure - let's try to stop it
            try {
                $transport->stop();
            } catch (\Exception $e) {
                // Just start it then...
            }

            $transport->start();
        }
    }
}
