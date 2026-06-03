<?php

namespace App\Exceptions\Writing;

use Exception;

abstract class WritingException extends Exception
{
    protected ?array $context = null;

    public function __construct(string $message = '', int $code = 500, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function setContext(?array $context): static
    {
        $this->context = $context;
        return $this;
    }

    public function getContext(): ?array
    {
        return $this->context;
    }

    abstract public function getStatusCode(): int;
}