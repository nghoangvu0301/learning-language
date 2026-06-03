<?php

namespace App\Services\Shared;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Base class cho VocabularyService.
 * Chứa tất cả logic từ vựng dùng chung giữa English và Chinese.
 * Subclass chỉ khai báo Model và override phần tạo dữ liệu riêng.
 */
abstract class BaseVocabularyService
{
    // ─── Subclass phải khai báo ──────────────────────────────────────────────

    /** FQCN của Model Vocabulary (English hoặc Chinese) */
    protected string $model;

    /** Tên bảng DB (dùng cho destroyBulk validation) */
    protected string $table;

    // ─── Methods dùng chung ───────────────────────────────────────────────────

    public function index()
    {
        return ($this->model)::accessible()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function show($id)
    {
        return ($this->model)::accessible()->find($id);
    }

    public function getModelById($id)
    {
        return ($this->model)::find($id);
    }

    public function update(Request $request, $vocab)
    {
        $validator = Validator::make($request->all(), $this->updateRules());
        if ($validator->fails()) {
            return ['error' => $validator->errors(), 'status' => 400];
        }

        $vocab->update($request->all());
        return $vocab;
    }

    public function destroy($vocab)
    {
        return $vocab->delete();
    }

    public function getRandomQuiz()
    {
        return ($this->model)::accessible()
            ->inRandomOrder()
            ->limit(20)
            ->get();
    }

    public function destroyBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array|min:1',
            'ids.*' => "integer|exists:{$this->table},id",
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors(), 'status' => 400];
        }

        $vocabs = ($this->model)::whereIn('id', $request->input('ids'))->get();
        
        // Kiểm tra quyền thủ công hoặc gọi policy
        // Vì đây là bulk, tốt nhất filter những từ thuộc user hoặc admin
        $userId = Auth::id();
        $isAdmin = $this->isAdmin();
        
        $validIds = $vocabs->filter(function($vocab) use ($userId, $isAdmin) {
            return $isAdmin || $vocab->user_id === $userId;
        })->pluck('id');

        $deleted = ($this->model)::whereIn('id', $validIds)->delete();

        return [
            'deleted' => $deleted,
            'message' => "Đã xóa {$deleted} từ vựng thành công.",
        ];
    }

    public function getPaginated($filter = 'all', $perPage = 20, $sortBy = 'word', $sortOrder = 'asc')
    {
        $query = ($this->model)::with($this->paginationRelations());

        match ($filter) {
            'my'     => $query->where('user_id', Auth::id()),
            'public' => $query->public(),
            default  => $query->accessible(),
        };

        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';
        return $query->orderBy($sortBy, $sortOrder)->paginate($perPage);
    }

    // ─── Helpers dùng chung ───────────────────────────────────────────────────

    protected function buildBulkMessage(int $saved, int $skipped): string
    {
        return "Lưu thành công {$saved} từ" . ($skipped > 0 ? ", bỏ qua {$skipped} từ trùng." : '.');
    }

    protected function isAdmin(): bool
    {
        return Auth::user()?->hasRole('admin') ?? false;
    }

    // ─── Abstract hooks để subclass implement riêng ───────────────────────────

    /**
     * Rules validate khi store (mỗi ngôn ngữ có thêm trường riêng)
     */
    abstract protected function storeRules(): array;

    /**
     * Rules validate khi update
     */
    abstract protected function updateRules(): array;

    /**
     * Relations cần eager load trong getPaginated
     */
    abstract protected function paginationRelations(): array;

    /**
     * Thêm từ vựng mới (mỗi ngôn ngữ có logic tạo dữ liệu riêng)
     */
    abstract public function store(Request $request);

    /**
     * Thêm nhiều từ vựng cùng lúc
     */
    abstract public function storeBulk(Request $request);
}
