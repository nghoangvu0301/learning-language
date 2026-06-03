<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Radical;
use App\Models\Stroke;
use App\Models\Tone;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Thêm thanh điệu
        $tones = [
            ['name' => 'thanh 1', 'symbol' => 'ā', 'mark' => '¯', 'description' => 'cao đều', 'example_char' => 'mā', 'example_word' => '妈妈'],
            ['name' => 'thanh 2', 'symbol' => 'á', 'mark' => '´', 'description' => 'lên cao', 'example_char' => 'má', 'example_word' => '麻'],
            ['name' => 'thanh 3', 'symbol' => 'ǎ', 'mark' => 'ˇ', 'description' => 'xuống rồi lên', 'example_char' => 'mǎ', 'example_word' => '马'],
            ['name' => 'thanh 4', 'symbol' => 'à', 'mark' => '`', 'description' => 'xuống mạnh', 'example_char' => 'mà', 'example_word' => '骂'],
            ['name' => 'thanh nhẹ', 'symbol' => 'a', 'mark' => null, 'description' => 'nhẹ, ngắn', 'example_char' => 'ma', 'example_word' => '吗'],
        ];
        
        foreach ($tones as $tone) {
            Tone::firstOrCreate(['name' => $tone['name']], $tone);
        }
        
        // 2. Thêm bộ thủ cơ bản
        $radicals = [
            ['character' => '人', 'meaning' => 'người', 'stroke_count' => 2, 'pinyin' => 'rén', 'position' => 'left', 'examples' => 'nǐ,tā,men'],
            ['character' => '口', 'meaning' => 'miệng', 'stroke_count' => 3, 'pinyin' => 'kǒu', 'position' => 'left', 'examples' => 'chī,hē,jiào'],
            ['character' => '水', 'meaning' => 'nước', 'stroke_count' => 4, 'pinyin' => 'shuǐ', 'position' => 'left', 'examples' => 'jiāng,hé,hǎi'],
            ['character' => '木', 'meaning' => 'cây', 'stroke_count' => 4, 'pinyin' => 'mù', 'position' => 'left', 'examples' => 'lín,sēn,shù'],
            ['character' => '心', 'meaning' => 'tim', 'stroke_count' => 4, 'pinyin' => 'xīn', 'position' => 'bottom', 'examples' => 'xiǎng,wàng,sī'],
        ];
        
        foreach ($radicals as $radical) {
            Radical::firstOrCreate(['character' => $radical['character']], $radical);
        }
        
        // 3. Thêm nét bút cơ bản
        $strokes = [
            ['character' => '一', 'name' => 'Nét ngang', 'stroke_order' => 1],
            ['character' => '丨', 'name' => 'Nét sổ', 'stroke_order' => 2],
            ['character' => '丿', 'name' => 'Nét phẩy', 'stroke_order' => 3],
            ['character' => '丶', 'name' => 'Nét chấm', 'stroke_order' => 4],
            ['character' => '乛', 'name' => 'Nét gập', 'stroke_order' => 5],
        ];
        
        foreach ($strokes as $stroke) {
            Stroke::firstOrCreate(['character' => $stroke['character']], $stroke);
        }
        
        $this->command->info('✅ Dữ liệu tiếng Trung cơ bản đã được tạo!');

        // 4. Gọi các seeders khác
        $this->call([
            RolePermissionSeeder::class,
            ChineseBasicDataSeeder::class,
        ]);
    }
}