<?php

namespace App\Http\Controllers\Api\Shared;

use App\Http\Controllers\Controller;
use App\Services\Shared\BaseVocabularyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Base controller cho Vocabulary Controller.
 * Subclass chỉ cần khai báo resourceClass và injectService riêng.
 */
abstract class BaseVocabularyController extends Controller
{
    protected BaseVocabularyService $vocabularyService;

    // ─── CRUD chung ────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $result = $this->vocabularyService->getPaginated(
            $request->input('filter', 'all'),
            $request->input('per_page', 20),
            $request->input('sort_by', 'word'),
            $request->input('sort_order', 'asc')
        );

        return $this->sendResponse($result, 'Lấy danh sách từ vựng thành công.');
    }

    public function show($id)
    {
        $vocab = $this->vocabularyService->show($id);
        if (!$vocab) return $this->sendError('Không tìm thấy từ vựng.');

        return $this->sendResponse($this->toResource($vocab), 'Lấy chi tiết từ vựng thành công.');
    }

    public function destroy($id)
    {
        $vocab = $this->vocabularyService->getModelById($id);
        if (!$vocab) return $this->sendError('Không tìm thấy từ vựng để xóa.');

        $this->authorize('delete', $vocab);

        $this->vocabularyService->destroy($vocab);

        return $this->sendResponse([], 'Đã xóa từ vựng thành công.');
    }

    public function getRandomQuiz()
    {
        $questions = $this->vocabularyService->getRandomQuiz();
        return $this->sendResponse($this->toResourceCollection($questions), 'Lấy 20 từ ngẫu nhiên thành công.');
    }

    public function storeBulk(Request $request)
    {
        $result = $this->vocabularyService->storeBulk($request);
        return response()->json($result, 201);
    }

    public function destroyBulk(Request $request)
    {
        $result = $this->vocabularyService->destroyBulk($request);

        if (isset($result['error'])) {
            return response()->json([
                'message' => 'Dữ liệu không hợp lệ.',
                'errors'  => $result['error'],
            ], 400);
        }

        return response()->json($result);
    }

    // ─── AI Extraction chung ───────────────────────────────────────────────────

    public function extractVocab(Request $request)
    {
        try {
            $text = trim($request->input('text', ''));
            if (empty($text)) {
                return response()->json(['error' => 'Vui lòng nhập văn bản cần phân tích.'], 400);
            }

            $result = $this->getExtractService()->extractFromText($text);
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('extractVocab error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function extractVocabFromImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image'     => 'required|string',
            'mime_type' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Thiếu dữ liệu ảnh.', 'details' => $validator->errors()], 400);
        }

        try {
            $result = $this->getExtractService()->extractFromImage(
                $request->input('image'),
                $request->input('mime_type', 'image/jpeg'),
                $request->input('extra_instruction', '')
            );
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('extractVocabFromImage error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ─── Abstract hooks ───────────────────────────────────────────────────────

    /**
     * Wrap model trong API Resource tương ứng
     */
    abstract protected function toResource($model);

    /**
     * Wrap collection trong API Resource tương ứng
     */
    abstract protected function toResourceCollection($collection);

    /**
     * Trả về ExtractService tương ứng (English hoặc Chinese)
     */
    abstract protected function getExtractService();
}
