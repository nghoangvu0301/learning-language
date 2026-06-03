<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Radical;
use App\Models\VocabularyChina;
use App\Models\User;

class ChineseBasicDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo một số bộ thủ cơ bản
        $radicals = [
            ['character' => '木', 'pinyin' => 'mù', 'meaning' => 'Mộc (gỗ, cây)', 'stroke_count' => 4],
            ['character' => '水', 'pinyin' => 'shuǐ', 'meaning' => 'Thủy (nước)', 'stroke_count' => 4],
            ['character' => '火', 'pinyin' => 'huǒ', 'meaning' => 'Hỏa (lửa)', 'stroke_count' => 4],
            ['character' => '人', 'pinyin' => 'rén', 'meaning' => 'Nhân (người)', 'stroke_count' => 2],
            ['character' => '口', 'pinyin' => 'kǒu', 'meaning' => 'Khẩu (miệng)', 'stroke_count' => 3],
            ['character' => '日', 'pinyin' => 'rì', 'meaning' => 'Nhật (mặt trời, ngày)', 'stroke_count' => 4],
            ['character' => '月', 'pinyin' => 'yuè', 'meaning' => 'Nguyệt (mặt trăng, tháng)', 'stroke_count' => 4],
            ['character' => '女', 'pinyin' => 'nǚ', 'meaning' => 'Nữ (phụ nữ)', 'stroke_count' => 3],
            ['character' => '心', 'pinyin' => 'xīn', 'meaning' => 'Tâm (trái tim)', 'stroke_count' => 4],
            ['character' => '言', 'pinyin' => 'yán', 'meaning' => 'Ngôn (lời nói)', 'stroke_count' => 7],
        ];

        $radicalIds = [];
        foreach ($radicals as $r) {
            $radical = Radical::firstOrCreate(
                ['character' => $r['character']],
                $r
            );
            $radicalIds[$r['character']] = $radical->id;
        }

        // Lấy admin user (hoặc user đầu tiên)
        $user = User::first();
        $userId = $user ? $user->id : 1;

        // Tạo một số từ vựng tiếng Trung cơ bản
        $vocabularies = [
            [
                'word' => '你', 'pinyin' => 'nǐ', 'tone' => 3, 'meaning' => 'bạn, anh, chị (ngôi thứ 2)',
                'type' => 'pron', 'radical_id' => $radicalIds['人'] ?? null
            ],
            [
                'word' => '好', 'pinyin' => 'hǎo', 'tone' => 3, 'meaning' => 'tốt, khỏe, hay',
                'type' => 'adj', 'radical_id' => $radicalIds['女'] ?? null
            ],
            [
                'word' => '我', 'pinyin' => 'wǒ', 'tone' => 3, 'meaning' => 'tôi, mình (ngôi thứ 1)',
                'type' => 'pron', 'radical_id' => null
            ],
            [
                'word' => '他', 'pinyin' => 'tā', 'tone' => 1, 'meaning' => 'anh ấy, ông ấy',
                'type' => 'pron', 'radical_id' => $radicalIds['人'] ?? null
            ],
            [
                'word' => '林', 'pinyin' => 'lín', 'tone' => 2, 'meaning' => 'rừng',
                'type' => 'noun', 'radical_id' => $radicalIds['木'] ?? null
            ],
            [
                'word' => '明', 'pinyin' => 'míng', 'tone' => 2, 'meaning' => 'sáng sủa, rõ ràng',
                'type' => 'adj', 'radical_id' => $radicalIds['日'] ?? null
            ],
            [
                'word' => '喝', 'pinyin' => 'hē', 'tone' => 1, 'meaning' => 'uống',
                'type' => 'verb', 'radical_id' => $radicalIds['口'] ?? null
            ],
            [
                'word' => '吃', 'pinyin' => 'chī', 'tone' => 1, 'meaning' => 'ăn',
                'type' => 'verb', 'radical_id' => $radicalIds['口'] ?? null
            ],
            [
                'word' => '没', 'pinyin' => 'méi', 'tone' => 2, 'meaning' => 'không (có)',
                'type' => 'adv', 'radical_id' => $radicalIds['水'] ?? null
            ],
            [
                'word' => '妈', 'pinyin' => 'mā', 'tone' => 1, 'meaning' => 'mẹ',
                'type' => 'noun', 'radical_id' => $radicalIds['女'] ?? null
            ],
            [
                'word' => '想', 'pinyin' => 'xiǎng', 'tone' => 3, 'meaning' => 'nghĩ, nhớ, muốn',
                'type' => 'verb', 'radical_id' => $radicalIds['心'] ?? null
            ],
            [
                'word' => '说', 'pinyin' => 'shuō', 'tone' => 1, 'meaning' => 'nói',
                'type' => 'verb', 'radical_id' => $radicalIds['言'] ?? null
            ],
            [
                'word' => '狗', 'pinyin' => 'gǒu', 'tone' => 3, 'meaning' => 'con chó',
                'type' => 'noun', 'radical_id' => null
            ],
            [
                'word' => '猫', 'pinyin' => 'māo', 'tone' => 1, 'meaning' => 'con mèo',
                'type' => 'noun', 'radical_id' => null
            ],
            [
                'word' => '水', 'pinyin' => 'shuǐ', 'tone' => 3, 'meaning' => 'nước',
                'type' => 'noun', 'radical_id' => $radicalIds['水'] ?? null
            ],
            [
                'word' => '火', 'pinyin' => 'huǒ', 'tone' => 3, 'meaning' => 'lửa',
                'type' => 'noun', 'radical_id' => $radicalIds['火'] ?? null
            ],
            [
                'word' => '日', 'pinyin' => 'rì', 'tone' => 4, 'meaning' => 'mặt trời, ngày',
                'type' => 'noun', 'radical_id' => $radicalIds['日'] ?? null
            ],
            [
                'word' => '月', 'pinyin' => 'yuè', 'tone' => 4, 'meaning' => 'mặt trăng, tháng',
                'type' => 'noun', 'radical_id' => $radicalIds['月'] ?? null
            ],
            [
                'word' => '人', 'pinyin' => 'rén', 'tone' => 2, 'meaning' => 'người',
                'type' => 'noun', 'radical_id' => $radicalIds['人'] ?? null
            ],
            [
                'word' => '大', 'pinyin' => 'dà', 'tone' => 4, 'meaning' => 'to, lớn',
                'type' => 'adj', 'radical_id' => null
            ],
            [
                'word' => '小', 'pinyin' => 'xiǎo', 'tone' => 3, 'meaning' => 'nhỏ, bé',
                'type' => 'adj', 'radical_id' => null
            ],
            [
                'word' => '木', 'pinyin' => 'mù', 'tone' => 4, 'meaning' => 'gỗ, cây',
                'type' => 'noun', 'radical_id' => $radicalIds['木'] ?? null
            ],
        ];

        foreach ($vocabularies as $vocab) {
            $vocab['user_id'] = $userId;
            $vocab['is_public'] = true;
            
            VocabularyChina::firstOrCreate(
                ['word' => $vocab['word'], 'user_id' => $userId],
                $vocab
            );
        }
    }
}
