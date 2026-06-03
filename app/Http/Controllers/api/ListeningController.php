<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ListeningLesson;
use App\Models\ListeningWordMeaning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; 

class ListeningController extends Controller
{

    public function saveLesson(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'topic_id' => 'nullable|integer',
            'vocabularies' => 'nullable|array',
            'vocabularies.*.word' => 'required|string',
            'vocabularies.*.start_pos' => 'required|integer',
            'vocabularies.*.end_pos' => 'required|integer',
            'vocabularies.*.user_meaning' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ', 'errors' => $validator->errors()], 422);
        }


        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        // Tạo lesson
        $lesson = ListeningLesson::create([
            'user_id' => $userId,  // 👈 SỬA
            'topic_id' => $request->input('topic_id'),
            'language' => $request->input('language', 'english'),
            'title' => $request->input('title', 'Bài luyện nghe ' . date('d/m/Y H:i')),
            'content' => $request->input('content'),
        ]);

        // Tạo các từ vựng
        $vocabularies = $request->input('vocabularies', []);
        foreach ($vocabularies as $vocab) {
            ListeningWordMeaning::create([
                'lesson_id' => $lesson->id,
                'word' => $vocab['word'],
                'start_pos' => $vocab['start_pos'],
                'end_pos' => $vocab['end_pos'],
                'user_meaning' => $vocab['user_meaning'],
                'status' => 'learning',
            ]);
        }

        // Tạo nội dung HTML đã đánh dấu
        $lesson->content_html = $this->markWordsInContent($lesson->content, $lesson->wordMeanings);
        $lesson->save();

        return response()->json([
            'success' => true,
            'lesson' => $lesson->load('wordMeanings'),
        ]);
    }

    /**
     * Cập nhật bài học (PUT)
     */
    public function updateLesson(Request $request, $id)
    {

        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        
        
        $lesson = ListeningLesson::where('id', $id)
            ->where('user_id', $userId)  // 👈 SỬA
            ->first();
        
        if (!$lesson) {
            return response()->json(['message' => 'Không tìm thấy bài học'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'topic_id' => 'nullable|integer',
            'vocabularies' => 'nullable|array',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ', 'errors' => $validator->errors()], 422);
        }
        
        // Cập nhật lesson
        $lesson->title = $request->input('title', $lesson->title);
        $lesson->content = $request->input('content');
        $lesson->topic_id = $request->input('topic_id');
        $lesson->save();
        
        // Xóa các từ cũ
        $lesson->wordMeanings()->delete();
        
        // Tạo lại các từ vựng
        $vocabularies = $request->input('vocabularies', []);
        foreach ($vocabularies as $vocab) {
            ListeningWordMeaning::create([
                'lesson_id' => $lesson->id,
                'word' => $vocab['word'],
                'start_pos' => $vocab['start_pos'],
                'end_pos' => $vocab['end_pos'],
                'user_meaning' => $vocab['user_meaning'],
                'status' => 'learning',
            ]);
        }
        
        // Tạo lại nội dung HTML
        $lesson->content_html = $this->markWordsInContent($lesson->content, $lesson->wordMeanings);
        $lesson->save();
        
        return response()->json([
            'success' => true,
            'lesson' => $lesson->load('wordMeanings'),
        ]);
    }

    /**
     * Lấy danh sách bài học
     */
    public function getLessons(Request $request)
    {

        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        

        $lessons = ListeningLesson::with('topic')
            ->where('user_id', $userId)  
            ->where('language', $request->input('language', 'english'))
            ->orderByDesc('id')
            ->get()
            ->map(fn($lesson) => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'topic_id' => $lesson->topic_id,
                'topic' => $lesson->topic,
                'topic_name' => $lesson->topic?->name,
                'content_preview' => mb_substr(strip_tags($lesson->content), 0, 100) . '...',
                'word_count' => $lesson->language === 'chinese' 
                    ? mb_strlen(preg_replace('/\s+/', '', strip_tags($lesson->content))) 
                    : str_word_count(strip_tags($lesson->content)),
                'created_at' => $lesson->created_at->format('d/m/Y H:i'),
            ]);

        return response()->json(['lessons' => $lessons]);
    }

    /**
     * Lấy chi tiết bài học
     */
    public function getLesson($id, Request $request)
    {

        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        
        
        $lesson = ListeningLesson::where('id', $id)
            ->where('user_id', $userId)  // 👈 SỬA
            ->with('wordMeanings')
            ->first();

        if (!$lesson) {
            return response()->json(['message' => 'Không tìm thấy bài học'], 404);
        }

        if (!$lesson->content_html) {
            $lesson->content_html = $this->markWordsInContent($lesson->content, $lesson->wordMeanings);
            $lesson->save();
        }

        return response()->json(['lesson' => $lesson]);
    }

    /**
     * Xóa bài học
     */
    public function deleteLesson($id, Request $request)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        
        
        $lesson = ListeningLesson::where('id', $id)
            ->where('user_id', $userId)  // 👈 SỬA
            ->first();

        if (!$lesson) {
            return response()->json(['message' => 'Không tìm thấy bài học'], 404);
        }

        $lesson->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa bài học']);
    }

    /**
     * Cập nhật nghĩa của từ
     */
    public function updateMeaning(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'user_meaning' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ'], 422);
        }

        $wordMeaning = ListeningWordMeaning::find($id);
        if (!$wordMeaning) {
            return response()->json(['message' => 'Không tìm thấy từ'], 404);
        }

        // 🔥 KIỂM TRA QUYỀN SỞ HỮU (bài học phải thuộc về user)
        $lesson = $wordMeaning->lesson;
        if ($lesson->user_id !== Auth::id()) {
            return response()->json(['message' => 'Không có quyền sửa từ này'], 403);
        }

        $wordMeaning->user_meaning = $request->input('user_meaning');
        $wordMeaning->save();

        // Cập nhật lại content_html
        $lesson->content_html = $this->markWordsInContent($lesson->content, $lesson->wordMeanings);
        $lesson->save();

        return response()->json(['success' => true]);
    }

    /**
     * Xóa từ khỏi bài học
     */
    public function deleteMeaning($id)
    {
        $wordMeaning = ListeningWordMeaning::find($id);
        if (!$wordMeaning) {
            return response()->json(['message' => 'Không tìm thấy từ'], 404);
        }

        // 🔥 KIỂM TRA QUYỀN SỞ HỮU
        $lesson = $wordMeaning->lesson;
        if ($lesson->user_id !== Auth::id()) {
            return response()->json(['message' => 'Không có quyền xóa từ này'], 403);
        }

        $wordMeaning->delete();

        // Cập nhật lại content_html
        $lesson->content_html = $this->markWordsInContent($lesson->content, $lesson->wordMeanings);
        $lesson->save();

        return response()->json(['success' => true]);
    }

    /**
     * Lấy danh sách chủ đề
     */
    public function getTopics(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        $topics = \App\Models\ListeningTopic::where('user_id', $userId)
            ->where('language', $request->input('language', 'english'))
            ->orderBy('name')
            ->get();
        return response()->json(['topics' => $topics]);
    }

    /**
     * Tạo chủ đề mới
     */
    public function saveTopic(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'language' => 'nullable|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ', 'errors' => $validator->errors()], 422);
        }
        $topic = \App\Models\ListeningTopic::create([
            'user_id' => $userId,
            'name' => $request->input('name'),
            'language' => $request->input('language', 'english'),
        ]);
        return response()->json(['success' => true, 'topic' => $topic]);
    }

    /**
     * Xóa chủ đề
     */
    public function deleteTopic($id, Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }
        $topic = \App\Models\ListeningTopic::where('id', $id)
            ->where('user_id', $userId)
            ->first();
        if (!$topic) {
            return response()->json(['message' => 'Không tìm thấy chủ đề'], 404);
        }
        $topic->delete();
        return response()->json(['success' => true, 'message' => 'Đã xóa chủ đề']);
    }

    /**
     * Đánh dấu các từ trong nội dung (GIỮ NGUYÊN)
     */
    private function markWordsInContent(string $content, $wordMeanings): string
    {
        if ($wordMeanings->isEmpty()) {
            return nl2br(e($content));
        }

        // Sắp xếp theo vị trí giảm dần để tránh xung đột
        $sorted = $wordMeanings->sortByDesc('start_pos');
        
        $html = $content;
        
        foreach ($sorted as $wordMeaning) {
            $word = $wordMeaning->word;
            $start = $wordMeaning->start_pos;
            $end = $wordMeaning->end_pos;
            $meaning = e($wordMeaning->user_meaning);
            
            $marked = '<span class="listening-marked-word" data-word-id="' . $wordMeaning->id . '" 
                            data-word="' . e($word) . '" 
                            data-meaning="' . $meaning . '"
                            ondblclick="window.vocabListening?.editWordFromText(' . $wordMeaning->id . ', \'' . addslashes($word) . '\', \'' . addslashes($meaning) . '\')">
                            ' . e($word) . '
                            <sup class="meaning-tooltip" title="' . $meaning . '">📖</sup>
                        </span>';
            
            $html = substr($html, 0, $start) . $marked . substr($html, $end);
        }
        
        return nl2br(e($html));
    }
}
