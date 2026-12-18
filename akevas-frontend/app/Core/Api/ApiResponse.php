<?php

namespace App\Core\Api;

readonly class ApiResponse
{
    /**
     * @param  array<string, mixed>|list<mixed>|null  $data
     * @param  array<string, mixed>  $errors
     */
    public function __construct(
        public bool $ok,
        public int $status,
        public mixed $data = null,
        public ?string $message = null,
        public array $errors = [],
    ) {}

    public function failed(): bool
    {
        return !$this->ok;
    }

    public function unauthorized(): bool
    {
        return $this->status === 401;
    }

    public function forbidden(): bool
    {
        return $this->status === 403;
    }

    public function tooManyRequests(): bool
    {
        return $this->status === 429;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $fieldErrors) {
            if (is_array($fieldErrors) && isset($fieldErrors[0])) {
                return (string) $fieldErrors[0];
            }
            if (is_string($fieldErrors)) {
                return $fieldErrors;
            }
        }

        return $this->message;
    }
}
