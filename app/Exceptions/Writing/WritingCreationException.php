<?php

namespace App\Exceptions\Writing;

class WritingCreationException extends WritingException
{
    public function __construct(string $message = 'Không thể tạo bài viết', ?\Throwable $previous = null)
    {
        parent::__construct($message, 500, $previous);
    }

    public function getStatusCode(): int
    {
        return 500;
    }
}