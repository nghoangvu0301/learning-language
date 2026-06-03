<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DictionaryController extends Controller
{
    public function lookup($word)
    {
        // Cache kết quả trong 24 giờ
        $cacheKey = "dictionary_{$word}";
        
        $result = Cache::remember($cacheKey, 86400, function () use ($word) {
            $data = [];
            
            // 1. Gọi Free Dictionary API (miễn phí, không cần key)
            try {
                $response = Http::timeout(5)->get("https://api.dictionaryapi.dev/api/v2/entries/en/{$word}");
                if ($response->successful()) {
                    $data['freeDict'] = $response->json();
                } else {
                    $data['freeDict'] = null;
                }
            } catch (\Exception $e) {
                $data['freeDict'] = null;
            }
            
            // 2. Gọi Cambridge Dictionary API (nếu có key)
            // Đăng ký miễn phí tại: https://dictionary-api.cambridge.org/
            $cambridgeKey = env('CAMBRIDGE_API_KEY');
            if ($cambridgeKey) {
                try {
                    $response = Http::timeout(5)->get("https://dictionary-api.cambridge.org/api/v1/dictionaries/learner-english/entries/{$word}", [
                        'api_key' => $cambridgeKey
                    ]);
                    if ($response->successful()) {
                        $data['cambridge'] = $response->json();
                    }
                } catch (\Exception $e) {
                    $data['cambridge'] = null;
                }
            } else {
                $data['cambridge'] = null;
            }
            
            return $data;
        });
        
        return response()->json($result);
    }
    
}
