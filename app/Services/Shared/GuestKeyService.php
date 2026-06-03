<?php

namespace App\Services\Shared;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestKeyService
{
    /**
     * Lấy hoặc tạo guest key từ cookie
     * 
     * @param Request $request
     * @return string
     */
    public function getGuestKey(Request $request): string
    {
        $key = $request->cookie('exercise_guest_key');
        if ($key && is_string($key)) return $key;
        return (string) Str::uuid();
    }
}
