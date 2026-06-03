<?php

namespace App\Http\Controllers\Api\Chinese;

use App\Http\Controllers\Api\Shared\BaseVocabularyController;
use App\Http\Requests\Chinese\StoreVocabularyRequest;
use App\Http\Requests\Chinese\UpdateVocabularyRequest;
use App\Http\Resources\Chinese\VocabularyChinaResource;
use App\Services\Chinese\VocabularyChinaService;
use App\Services\Chinese\VocabularyChinaExtractService;

class VocabularyChinaController extends BaseVocabularyController
{
    private VocabularyChinaExtractService $extractService;

    public function __construct(
        VocabularyChinaService $vocabularyService,
        VocabularyChinaExtractService $extractService
    ) {
        $this->vocabularyService = $vocabularyService;
        $this->extractService    = $extractService;
    }

    // ─── Chinese-specific: store & update (dùng FormRequest riêng) ────────────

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

        return $this->sendResponse(new VocabularyChinaResource($result), 'Cập nhật từ vựng thành công.');
    }

    // ─── Abstract implementations ─────────────────────────────────────────────

    protected function toResource($model)
    {
        return new VocabularyChinaResource($model);
    }

    protected function toResourceCollection($collection)
    {
        return VocabularyChinaResource::collection($collection);
    }

    protected function getExtractService()
    {
        return $this->extractService;
    }
}
