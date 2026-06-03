<?php

namespace App\Exceptions\Writing;

class WritingSubmissionException extends WritingException
{
    public function __construct(string $message = 'Không thể nộp bài viết', ?\Throwable $previous = null)
    {
        parent::__construct($message, 500, $previous);
    }

    public function getStatusCode(): int
    {
        return 500;
    }
}