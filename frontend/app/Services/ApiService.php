<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Support\Facades\Session;

class ApiService
{
    private Client $client;
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('api.base_url'), '/');
        $this->client  = new Client([
            'base_uri' => $this->baseUrl . '/',
            'timeout'  => 30,
            'http_errors' => false,
        ]);
    }

    private function getHeaders(): array
    {
        $headers = [
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
        ];

        $token = Session::get('jwt_token');
        if ($token) {
            $headers['Authorization'] = "Bearer {$token}";
        }

        return $headers;
    }

    public function get(string $endpoint, array $params = []): array
    {
        try {
            $response = $this->client->get($endpoint, [
                'headers' => $this->getHeaders(),
                'query'   => $params,
            ]);

            return [
                'status' => $response->getStatusCode(),
                'body'   => json_decode($response->getBody()->getContents(), true),
            ];
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function post(string $endpoint, array $data = []): array
    {
        try {
            $response = $this->client->post($endpoint, [
                'headers' => $this->getHeaders(),
                'json'    => $data,
            ]);

            return [
                'status' => $response->getStatusCode(),
                'body'   => json_decode($response->getBody()->getContents(), true),
            ];
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function put(string $endpoint, array $data = []): array
    {
        try {
            $response = $this->client->put($endpoint, [
                'headers' => $this->getHeaders(),
                'json'    => $data,
            ]);

            return [
                'status' => $response->getStatusCode(),
                'body'   => json_decode($response->getBody()->getContents(), true),
            ];
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function delete(string $endpoint): array
    {
        try {
            $response = $this->client->delete($endpoint, [
                'headers' => $this->getHeaders(),
            ]);

            return [
                'status' => $response->getStatusCode(),
                'body'   => json_decode($response->getBody()->getContents(), true),
            ];
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    private function handleException(\Exception $e): array
    {
        return [
            'status' => 500,
            'body'   => [
                'status'  => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ],
        ];
    }
}
