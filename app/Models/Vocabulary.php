<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    use HasFactory;

    // Tên bảng trong database
    protected $table = 'vocabularies';

    // Các cột cho phép thêm/sửa dữ liệu hàng loạt
    protected $fillable = [
        'user_id',      // Liên kết với user
        'is_public',    // 👈 THÊM: 1 = công khai, 0 = riêng tư
        'word',
        'type',
        'meaning',
        'pronunciation', // Thêm nếu có
    ];
    
    // Cast các trường
    protected $casts = [
        'is_public' => 'boolean',
    ];
    
    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // 👈 SCOPE: Lấy từ công khai
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
    
    // 👈 SCOPE: Lấy từ riêng tư của user
    public function scopePrivate($query, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return $query->where('user_id', $userId)->where('is_public', false);
    }
    
    // 👈 SCOPE: Lấy tất cả từ user được phép (riêng + công khai)
    public function scopeAccessible($query, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return $query->where(function($q) use ($userId) {
            $q->where('is_public', true)
              ->orWhere('user_id', $userId);
        });
    }
}