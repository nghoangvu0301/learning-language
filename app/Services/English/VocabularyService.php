<?php

namespace App\Services\English;

use App\Models\Vocabulary;
use App\Services\Shared\BaseVocabularyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VocabularyService extends BaseVocabularyService
{
    protected string $model = Vocabulary::class;
    protected string $table = 'vocabularies';

    // ─── English-specific: store ──────────────────────────────────────────────

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->storeRules());
        if ($validator->fails()) {
            return ['error' => $validator->errors(), 'status' => 400];
        }

        $exists = Vocabulary::where('user_id', Auth::id())
            ->whereRaw('LOWER(word) = ?', [strtolower($request->word)])
            ->where('type', $request->type)
            ->exists();

        if ($exists) {
            return ['error' => ['word' => ['Từ này đã tồn tại trong danh sách của bạn']], 'status' => 400];
        }

        $isPublic = $this->isAdmin() ? 1 : $request->input('is_public', 0);

        return Vocabulary::create([
            'user_id'   => Auth::id(),
            'is_public' => $isPublic,
            'word'      => $request->word,
            'type'      => $request->type,
            'meaning'   => $request->meaning,
        ]);
    }

    // ─── English-specific: storeBulk ──────────────────────────────────────────

    public function storeBulk(Request $request)
    {
        $items        = $request->input('items', []);
        $saved        = 0;
        $skipped      = 0;
        $skippedWords = [];
        $userId       = Auth::id();
        $isPublic     = $this->isAdmin() ? 1 : 0;

        foreach ($items as $item) {
            $word = trim($item['word'] ?? '');
            if (empty($word)) continue;
            $type = trim($item['type'] ?? 'noun') ?: 'noun';

            $exists = Vocabulary::where('user_id', $userId)
                ->whereRaw('LOWER(word) = ?', [strtolower($word)])
                ->where('type', $type)
                ->exists();

            if ($exists) {
                $skipped++;
                $skippedWords[] = $word;
                continue;
            }

            Vocabulary::create([
                'user_id'   => $userId,
                'is_public' => $isPublic,
                'word'      => $word,
                'type'      => $type,
                'meaning'   => trim($item['meaning'] ?? ''),
            ]);
            $saved++;
        }

        return [
            'saved'         => $saved,
            'skipped'       => $skipped,
            'skipped_words' => $skippedWords,
            'message'       => $this->buildBulkMessage($saved, $skipped),
        ];
    }

    // ─── English-specific: updatePronunciation ────────────────────────────────

    public function updatePronunciation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'            => 'required|exists:vocabularies,id',
            'pronunciation' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors(), 'status' => 400];
        }

        $vocabulary = Vocabulary::where('user_id', Auth::id())->find($request->id);
        if (!$vocabulary) {
            return ['success' => false, 'message' => 'Không tìm thấy từ vựng'];
        }

        if (empty($vocabulary->pronunciation) && !empty($request->pronunciation)) {
            $vocabulary->pronunciation = $request->pronunciation;
            $vocabulary->save();
            return ['success' => true, 'message' => 'Đã lưu phiên âm'];
        }

        return ['success' => false, 'message' => 'Đã có phiên âm hoặc dữ liệu rỗng'];
    }

    // ─── Abstract implementations ─────────────────────────────────────────────

    protected function storeRules(): array
    {
        return [
            'word'      => 'required|string|max:255',
            'type'      => 'required|string|max:50',
            'meaning'   => 'required|string',
            'is_public' => 'boolean',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'word'      => 'sometimes|string|max:255',
            'type'      => 'sometimes|string|max:50',
            'meaning'   => 'sometimes|string',
            'is_public' => 'boolean',
        ];
    }

    protected function paginationRelations(): array
    {
        return ['user:id,name'];
    }

}
