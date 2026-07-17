<?php
class ApiKey
{
    private $validKey = [
        '140171678063' => ['name' => 'Client App', 'access' => 'full']
    ];

    public function Validate($apiKey) {
        if (!isset($apiKey) || empty($apiKey)) {
            return ['valid' => false, 'message' => 'API key is required'];
        }

        if (!array_key_exists($apiKey, $this->validKey)) {
            return ['valid' => false, 'message' => 'Invalid API Key'];
        }

        return ['valid' => true, 'data' => $this->validKey[$apiKey]];
    }
}
