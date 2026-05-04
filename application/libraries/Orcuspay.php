<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

class Orcuspay
{
    private \OrcusPay\OrcusPayClient $client;

    public function __construct(array $params = [])
    {
        $CI =& get_instance();
        $CI->config->load('orcuspay', true, true);
        $config = $CI->config->item('orcuspay') ?: [];

        $accessKey = $params['access_key'] ?? $config['access_key'] ?? getenv('ORCUSPAY_ACCESS_KEY') ?: '';
        $secretKey = $params['secret_key'] ?? $config['secret_key'] ?? getenv('ORCUSPAY_SECRET_KEY') ?: '';
        $apiUrl = $params['api_url'] ?? $config['api_url'] ?? getenv('ORCUSPAY_API_URL') ?: \OrcusPay\OrcusPayClient::DEFAULT_API_URL;

        $this->client = new \OrcusPay\OrcusPayClient($accessKey, $secretKey, [
            'api_url' => $apiUrl,
            'timeout' => $params['timeout'] ?? $config['timeout'] ?? 30,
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
}
