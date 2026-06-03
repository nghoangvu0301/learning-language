<?php

namespace App\Services\English;

use App\Models\Vocabulary;
use App\Models\ExerciseSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // 👈 THÊM DÒNG NÀY

class ExercisePronunciationService
{
    // 🔥 COMMENT HOẶC XÓA GuestKeyService
    // private GuestKeyService $guestKeyService;

    // public function __construct(GuestKeyService $guestKeyService)
    // {
    //     $this->guestKeyService = $guestKeyService;
    // }

    public function __construct()
    {
        // Không còn guestKeyService
    }

    /**
     * CẬP NHẬT SNAPSHOT VÀ VOCABULARY (Từ frontend gọi)
     * 
     * @param Request $request
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePronunciation(Request $request, int $sessionId)
    {
        // 🔥 THAY guest_key BẰNG user_id
        // $guestKey = $this->guestKeyService->getGuestKey($request);
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        
        // $session = ExerciseSession::query()->where('id', $sessionId)->where('guest_key', $guestKey)->first();
        $session = ExerciseSession::query()
            ->where('id', $sessionId)
            ->where('user_id', $userId)  // 👈 SỬA
            ->first();
        
        if (!$session) {
            return response()->json(['message' => 'Không tìm thấy session'], 404);
        }
        
        $request->validate([
            'vocabulary_id' => 'required|integer',
            'pronunciation' => 'required|string'
        ]);
        
        // ✅ Cập nhật vào bảng vocabularies (nếu chưa có và là của user hiện tại)
        $vocabulary = Vocabulary::where('id', $request->vocabulary_id)
            ->where('user_id', $userId)  // 👈 THÊM: CHỈ CẬP NHẬT NẾU LÀ CỦA USER
            ->first();
            
        if ($vocabulary && empty($vocabulary->pronunciation)) {
            $vocabulary->pronunciation = $request->pronunciation;
            $vocabulary->save();
            Log::info('✅ Saved pronunciation to vocabulary', [
                'user_id' => $userId,
                'vocabulary_id' => $request->vocabulary_id,
                'pronunciation' => $request->pronunciation
            ]);
        }
        
        // ✅ Cập nhật vào snapshot
        $snapshot = $session->snapshot_questions;
        $updated = false;
        
        foreach ($snapshot as $index => $question) {
            if ($question['vocabulary_id'] == $request->vocabulary_id) {
                $snapshot[$index]['pronunciation'] = $request->pronunciation;
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            $session->snapshot_questions = $snapshot;
            $session->save();
            Log::info('✅ Updated pronunciation in snapshot', [
                'session_id' => $sessionId,
                'user_id' => $userId,
                'vocabulary_id' => $request->vocabulary_id
            ]);
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false, 'message' => 'Không tìm thấy câu hỏi trong snapshot'], 404);
    }
}
