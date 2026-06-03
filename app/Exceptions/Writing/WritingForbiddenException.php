<?php

namespace App\Exceptions\Writing;

class WritingForbiddenException extends WritingException
{
    public function __construct(string $message = 'Bạn không có quyền truy cập bài viết này', ?\Throwable $previous = null)
    {
        parent::__construct($message, 403, $previous);
    }

    public function getStatusCode(): int
    {
        return 403;
    }
}