<?php

namespace App\Services;

use Hidehalo\Nanoid\Client;

class CustomerIdGenerator
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Generate a secure, unique customer ID
     */
    public function generateCustomerId(int $length = 16): string
    {
        // generate NanoID
        return $this->client->generateId($length);
    }
}