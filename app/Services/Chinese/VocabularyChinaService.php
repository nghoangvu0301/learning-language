<?php

namespace App\Services\Chinese;

use App\Models\VocabularyChina;
use App\Services\Shared\BaseVocabularyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VocabularyChinaService extends BaseVocabularyService
{
    protected string $model = VocabularyChina::class;
    protected string $table = 'vocabulary_china';

    // ─── Chinese-specific: store ──────────────────────────────────────────────

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->storeRules());
        if ($validator->fails()) {
            return ['error' => $validator->errors(), 'status' => 400];
        }

        $exists = VocabularyChina::where('user_id', Auth::id())
            ->whereRaw('LOWER(word) = ?', [strtolower($request->word)])
            ->where('type', $request->type)
            ->exists();

        if ($exists) {
            return ['error' => ['word' => ['Từ này đã tồn tại trong danh sách của bạn']], 'status' => 400];
        }

        $isPublic = $this->isAdmin() ? 1 : $request->input('is_public', 0);

        return VocabularyChina::create([
            'user_id'    => Auth::id(),
            'is_public'  => $isPublic,
            'word'       => $request->word,
            'type'       => $request->type,
            'meaning'    => $request->meaning,
            'pinyin'     => $request->pinyin,
            'tone'       => $request->tone,
            'radical_id' => $request->radical_id,
        ]);
    }

    // ─── Chinese-specific: storeBulk (có thêm pinyin, tone, radical_id) ────────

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

            $exists = VocabularyChina::where('user_id', $userId)
                ->whereRaw('LOWER(word) = ?', [strtolower($word)])
                ->where('type', $type)
                ->exists();

            if ($exists) {
                $skipped++;
                $skippedWords[] = $word;
                continue;
            }

            VocabularyChina::create([
                'user_id'    => $userId,
                'is_public'  => $isPublic,
                'word'       => $word,
                'type'       => $type,
                'meaning'    => trim($item['meaning'] ?? ''),
                'pinyin'     => trim($item['pinyin'] ?? ''),
                'tone'       => isset($item['tone']) ? (int) $item['tone'] : null,
                'radical_id' => isset($item['radical_id']) ? (int) $item['radical_id'] : null,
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

    // ─── Abstract implementations ─────────────────────────────────────────────

    protected function storeRules(): array
    {
        return [
            'word'       => 'required|string|max:255',
            'type'       => 'required|string|max:50',
            'meaning'    => 'required|string',
            'pinyin'     => 'nullable|string|max:255',
            'tone'       => 'nullable|integer|min:0|max:4',
            'radical_id' => 'nullable|integer|exists:radicals,id',
            'is_public'  => 'boolean',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'word'       => 'sometimes|string|max:255',
            'type'       => 'sometimes|string|max:50',
            'meaning'    => 'sometimes|string',
            'pinyin'     => 'nullable|string|max:255',
            'tone'       => 'nullable|integer|min:0|max:4',
            'radical_id' => 'nullable|integer|exists:radicals,id',
            'is_public'  => 'boolean',
        ];
    }

    protected function paginationRelations(): array
    {
        return ['user:id,name', 'radical:id,character,meaning'];
    }

}
