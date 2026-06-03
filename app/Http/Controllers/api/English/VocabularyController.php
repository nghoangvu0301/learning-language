<?php

namespace App\Http\Controllers\Api\English;

use App\Http\Controllers\Api\Shared\BaseVocabularyController;
use App\Http\Requests\English\StoreVocabularyRequest;
use App\Http\Requests\English\UpdateVocabularyRequest;
use App\Http\Resources\English\VocabularyResource;
use App\Services\English\VocabularyService;
use App\Services\English\VocabularyExtractService;
use Illuminate\Http\Request;

class VocabularyController extends BaseVocabularyController
{
    private VocabularyExtractService $extractService;

    public function __construct(
        VocabularyService $vocabularyService,
        VocabularyExtractService $extractService
    ) {
        $this->vocabularyService = $vocabularyService;
        $this->extractService    = $extractService;
    }

    // ─── English-specific: store & update (dùng FormRequest riêng) ────────────

    public function store(StoreVocabularyRequest $request)
    {
        $result = $this->vocabularyService->store($request);

        if (isset($result['error'])) {
            return $this->sendError('Dữ liệu không hợp lệ.', $result['error'], 400);
        }

        return $this->sendResponse($result, 'Đã thêm từ vựng mới.', 201);
    }

    public function update(UpdateVocabularyRequest $request, $id)
    {
        $vocab = $this->vocabularyService->getModelById($id);
        if (!$vocab) {
            return $this->sendError('Không tìm thấy từ vựng để cập nhật.');
        }

        $this->authorize('update', $vocab);

        $result = $this->vocabularyService->update($request, $vocab);

        if (isset($result['error'])) {
            return $this->sendError('Cập nhật thất bại.', $result['error'], 400);
        }

        return $this->sendResponse(new VocabularyResource($result), 'Cập nhật từ vựng thành công.');
    }

    // ─── English-only: updatePronunciation ────────────────────────────────────

    public function updatePronunciation(Request $request)
    {
        $result = $this->vocabularyService->updatePronunciation($request);

        if (isset($result['error'])) {
            return response()->json($result['error'], $result['status']);
        }

        return response()->json($result);
    }

    // ─── Abstract implementations ─────────────────────────────────────────────

    protected function toResource($model)
    {
        return new VocabularyResource($model);
    }

    protected function toResourceCollection($collection)
    {
        return VocabularyResource::collection($collection);
    }

    protected function getExtractService()
    {
        return $this->extractService;
    }
}
