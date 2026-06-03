<?php

namespace App\Exceptions\Writing;

class WritingHistoryException extends WritingException
{
    public function __construct(string $message = 'Không thể tải lịch sử bài viết', ?\Throwable $previous = null)
    {
        parent::__construct($message, 500, $previous);
    }

    public function getStatusCode(): int
    {
        return 500;
    }
}