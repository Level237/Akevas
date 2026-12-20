<?php

namespace App\Core\Api;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AkevasApiClient
{
    private ?Portal $portal = null;

    private ?int $timeoutOverride = null;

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

    public function withTimeout(int $seconds): self
    {
        $clone = clone $this;
        $clone->timeoutOverride = max(1, $seconds);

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

    /**
     * Envoie une requête POST multipart/form-data (texte + fichiers uploadés).
     *
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function postMultipart(string $uri, array $fields = [], array $files = []): ApiResponse
    {
        return $this->send(function (PendingRequest $http) use ($uri, $fields, $files): Response {
            $http = $http->asMultipart();

            foreach ($this->flattenMultipartFields($fields) as $name => $value) {
                $http = $http->attach($name, (string) $value);
            }

            foreach ($files as $name => $file) {
                $this->attachMultipartFile($http, (string) $name, $file);
            }

            return $http->post($this->url($uri));
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<array{0: string, 1: string}>|array<string, string>
     */
    private function flattenMultipartFields(array $data, string $prefix = ''): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if ($value === null) {
                continue;
            }

            $fieldName = $prefix === '' ? (string) $key : "{$prefix}[{$key}]";

            if (is_array($value)) {
                foreach ($this->flattenMultipartFields($value, $fieldName) as $nestedKey => $nestedValue) {
                    $result[$nestedKey] = $nestedValue;
                }
            } elseif (is_bool($value)) {
                $result[$fieldName] = $value ? '1' : '0';
            } else {
                $result[$fieldName] = (string) $value;
            }
        }

        return $result;
    }

    /**
     * @param  UploadedFile|array<int|string, UploadedFile|array<int|string, mixed>|null>|null  $file
     */
    private function attachMultipartFile(PendingRequest &$http, string $name, mixed $file): void
    {
        if ($file instanceof UploadedFile) {
            if (!$file->isValid()) {
                return;
            }

            $stream = fopen($file->getRealPath(), 'r');
            if ($stream === false) {
                return;
            }

            $http = $http->attach(
                $name,
                $stream,
                $file->getClientOriginalName(),
                ['Content-Type' => $file->getMimeType() ?: 'application/octet-stream'],
            );

            return;
        }

        if (is_array($file)) {
            foreach ($file as $index => $nested) {
                $this->attachMultipartFile($http, "{$name}[{$index}]", $nested);
            }
        }
    }

    private function buildRequest(): PendingRequest
    {
        $request = Http::acceptJson()
            ->withOptions(['verify' => (bool) config('akevas.api.verify_ssl', true)])
            ->timeout($this->timeoutOverride ?? (int) config('akevas.api.timeout', 15))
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
