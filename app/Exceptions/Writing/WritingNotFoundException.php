<?php

namespace App\Exceptions\Writing;

class WritingNotFoundException extends WritingException
{
    public function __construct(string $message = 'Không tìm thấy bài viết', ?\Throwable $previous = null)
    {
        parent::__construct($message, 404, $previous);
    }

    public function getStatusCode(): int
    {
        return 404;
    }
}