<?php

namespace OrcusPay\CodeIgniter\Libraries;

use OrcusPay\OrcusPayClient;

final class Orcuspay
{
    private OrcusPayClient $client;

    public function __construct(array $params = [])
    {
        $accessKey = $params['access_key'] ?? getenv('ORCUSPAY_ACCESS_KEY') ?: '';
        $secretKey = $params['secret_key'] ?? getenv('ORCUSPAY_SECRET_KEY') ?: '';

        $this->client = new OrcusPayClient($accessKey, $secretKey, [
            'api_url' => $params['api_url'] ?? getenv('ORCUSPAY_API_URL') ?: OrcusPayClient::DEFAULT_API_URL,
            'timeout' => $params['timeout'] ?? 30,
        ]);
    }

    public function create_checkout_session(array $payload): array
    {
        return $this->client->createCheckoutSession($payload);
    }

    public function retrieve_checkout_session(string $sessionId): array
    {
        return $this->client->retrieveCheckoutSession($sessionId);
    }

    public function list_payments(array $query = []): array
    {
        return $this->client->listPayments($query);
    }

    public function create_payment_link(array $payload): array
    {
        return $this->client->createPaymentLink($payload);
    }
}
