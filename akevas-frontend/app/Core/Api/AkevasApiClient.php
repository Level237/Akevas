<?php

namespace App\Core\Api;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AkevasApiClient
{
    private ?Portal $portal = null;

    public function __construct(
        private readonly PortalSessionManager $sessions,
    ) {}

    /**
     * Retourne une instance scopée pour un portail donné (injecte automatiquement son Bearer token).
     */
    public function for(Portal $portal): self
    {
        $clone = clone $this;
        $clone->portal = $portal;

        return $clone;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    public function get(string $uri, array $query = []): ApiResponse
    {
        return $this->send(fn (PendingRequest $http) => $http->get($this->url($uri), $query));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function post(string $uri, array $payload = []): ApiResponse
    {
        return $this->send(fn (PendingRequest $http) => $http->post($this->url($uri), $payload));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function put(string $uri, array $payload = []): ApiResponse
    {
        return $this->send(fn (PendingRequest $http) => $http->put($this->url($uri), $payload));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function patch(string $uri, array $payload = []): ApiResponse
    {
        return $this->send(fn (PendingRequest $http) => $http->patch($this->url($uri), $payload));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function delete(string $uri, array $payload = []): ApiResponse
    {
        return $this->send(fn (PendingRequest $http) => $http->delete($this->url($uri), $payload));
    }

    private function buildRequest(): PendingRequest
    {
        $request = Http::acceptJson()
            ->withOptions(['verify' => (bool) config('akevas.api.verify_ssl', true)])
            ->timeout((int) config('akevas.api.timeout', 15))
            ->connectTimeout((int) config('akevas.api.connect_timeout', 5));

        if ($this->portal !== null) {
            $token = $this->sessions->accessToken($this->portal);
            if ($token !== null) {
                $request = $request->withToken($token);
            }
        }

        return $request;
    }

    /**
     * @param  callable(PendingRequest): Response  $callback
     */
    private function send(callable $callback): ApiResponse
    {
        try {
            $response = $callback($this->buildRequest());

            return $this->normalize($response);
        } catch (ConnectionException $e) {
            Log::error('AkevasApiClient connection failed', [
                'portal' => $this->portal?->value,
                'error' => $e->getMessage(),
            ]);

            return new ApiResponse(
                ok: false,
                status: 503,
                message: 'Le service Akevas est momentanément indisponible. Veuillez réessayer.',
            );
        }
    }

    private function normalize(Response $response): ApiResponse
    {
        $json = $response->json();
        $isArray = is_array($json);

        if ($response->status() === 401 && $this->portal !== null) {
            $this->sessions->forget($this->portal);
        }

        $errors = [];
        if ($isArray) {
            if (isset($json['errors']) && is_array($json['errors'])) {
                $errors = $json['errors'];
            } elseif (isset($json['error']) && is_array($json['error'])) {
                $errors = $json['error'];
            }
        }

        $message = $isArray
            ? ($json['message'] ?? (is_string($json['error'] ?? null) ? $json['error'] : null))
            : null;

        $payload = $response->body();
        if ($isArray) {
            // Préserver la structure complète pour les réponses paginées (data + meta/links)
            $payload = (isset($json['data']) && !isset($json['meta']) && !isset($json['links']))
                ? $json['data']
                : $json;
        }

        return new ApiResponse(
            ok: $response->successful(),
            status: $response->status(),
            data: $payload,
            message: $message,
            errors: $errors,
        );
    }

    private function url(string $uri): string
    {
        return config('akevas.api.base_url').'/'.ltrim($uri, '/');
    }
}
