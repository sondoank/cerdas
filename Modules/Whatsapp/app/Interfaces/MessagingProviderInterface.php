<?php

namespace Modules\Whatsapp\Interfaces;

interface MessagingProviderInterface
{
    /**
     * Send a message through the provider.
     *
     * @param array $data
     * @return mixed
     */
    public function send(array $data);

    /**
     * Get the provider name.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Start/Initialize the device/connection.
     *
     * @param array $data
     * @return mixed
     */
    public function start(array $data);

    /**
     * Logout from the provider.
     *
     * @param array $data
     * @return mixed
     */
    public function logout(array $data);

    /**
     * Send typing/presence status.
     *
     * @param array $data
     * @return mixed
     */
    public function typing(array $data);
}
