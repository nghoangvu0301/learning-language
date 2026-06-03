<?php

namespace App\Services\English;

class WritingBlankService
{
    /**
     * Split content into sentence segments.
     */
    public function splitIntoSegments(string $content): array
    {
        $text = strip_tags($content);
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = trim((string) $text);

        if ($text === '') {
            return [];
        }

        $segments = preg_split('/(?<=[.!?])\s+/u', $text) ?: [];

        return array_values(array_filter($segments, fn ($segment) => trim((string) $segment) !== ''));
    }

    /**
     * Build masked segments based on marked words list.
     */
    public function buildMarkedMaskedSegments(array $segments, array $markedWords): array
    {
        $maskedSegments = [];
        $totalBlank = 0;

        foreach ($segments as $segment) {
            $currentText = $segment;
            $segmentBlanks = [];

            foreach ($markedWords as $wordData) {
                $word = trim((string) ($wordData['word'] ?? ''));
                if ($word === '') {
                    continue;
                }

                $pattern = '/\b(' . preg_quote($word, '/') . ')\b/iu';

                if (!preg_match($pattern, $currentText)) {
                    continue;
                }

                $segmentBlanks[] = [
                    'index' => $totalBlank,
                    'correct_word' => $word,
                    'meaning' => (string) ($wordData['meaning'] ?? ''),
                ];
                $totalBlank++;

                $currentText = preg_replace($pattern, '___', $currentText, 1) ?? $currentText;
            }

            $maskedSegments[] = [
                'text' => $currentText,
                'original' => $segment,
                'blanks' => $segmentBlanks,
            ];
        }

        return $maskedSegments;
    }

    /**
     * Auto-generate blanks for free writing content.
     */
    public function autoGenerateBlanks(array $segments): array
    {
        $result = [];
        $globalIndex = 0;

        foreach ($segments as $segment) {
            $words = preg_split('/\s+/u', $segment, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $words = array_values(array_filter($words, function (string $word) {
                $clean = preg_replace('/[^\p{L}\p{N}\'-]/u', '', $word);
                return mb_strlen((string) $clean) > 3;
            }));

            $selectedWords = $this->pickRandomBlankWords($words, 3);
            $blanks = [];
            $replacedText = $segment;

            foreach ($selectedWords as $word) {
                $cleanWord = preg_replace('/[^\p{L}\p{N}\'-]/u', '', $word);
                if ($cleanWord === '') {
                    continue;
                }

                $blanks[] = [
                    'index' => $globalIndex,
                    'correct_word' => $cleanWord,
                    'meaning' => '',
                ];
                $globalIndex++;

                $replacedText = preg_replace(
                    '/\b' . preg_quote($cleanWord, '/') . '\b/iu',
                    '___',
                    $replacedText,
                    1
                ) ?? $replacedText;
            }

            $result[] = [
                'text' => $replacedText,
                'original' => $segment,
                'blanks' => $blanks,
            ];
        }

        return $result;
    }

    /**
     * Pick random words to blank out.
     */
    public function pickRandomBlankWords(array $words, int $maxBlanks): array
    {
        if (count($words) === 0) {
            return [];
        }

        $count = min($maxBlanks, count($words));
        $keys = array_rand($words, $count);

        if (!is_array($keys)) {
            $keys = [$keys];
        }

        return array_values(array_intersect_key($words, array_flip($keys)));
    }

    /**
     * Count total blanks across all segments.
     */
    public function countTotalBlanks(array $maskedSegments): int
    {
        return array_sum(array_map(function (array $segment) {
            return count($segment['blanks'] ?? []);
        }, $maskedSegments));
    }

    /**
     * Normalize masked_content to array format.
     */
    public function normalizeMaskedContent(mixed $maskedContent): array
    {
        if (is_array($maskedContent)) {
            return $maskedContent;
        }

        if (is_string($maskedContent) && $maskedContent !== '') {
            $decoded = json_decode($maskedContent, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Build a lookup table for blanks by index.
     */
    public function buildBlankLookup(array $segments): array
    {
        $allBlanks = [];

        foreach ($segments as $segment) {
            foreach (($segment['blanks'] ?? []) as $blank) {
                if (!isset($blank['index'])) {
                    continue;
                }

                $allBlanks[(int) $blank['index']] = $blank;
            }
        }

        return $allBlanks;
    }
}