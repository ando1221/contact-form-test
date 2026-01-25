<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Contact extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'category_id',
        'last_name',
        'first_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];
    //  リレーション
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    //  ローカルスコープ（検索）

    // 名前・メール統合検索
    public function scopeKeywordSearch($query, ?string $keyword)
    {
        if (empty($keyword)) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {

            // 姓・名（部分一致）
            $q->where('last_name', 'like', "%{$keyword}%")
              ->orWhere('first_name', 'like', "%{$keyword}%")

              // フルネーム（スペースあり／なし 両対応）
              ->orWhereRaw(
                  "REPLACE(CONCAT(last_name, first_name), ' ', '') LIKE REPLACE(?, ' ', '')",
                  ["%{$keyword}%"]
              )

              // メールアドレス
              ->orWhere('email', 'like', "%{$keyword}%");
        });
    }

    // 性別検索
    public function scopeGenderSearch($query, ?string $gender)
    {
        if (empty($gender) || $gender === 'all') {
            return $query;
        }

        return $query->where('gender', $gender);
    }

    // カテゴリー検索
    public function scopeCategorySearch($query, ?string $categoryId)
    {
        if (empty($categoryId)) {
            return $query;
        }

        return $query->where('category_id', $categoryId);
    }

    // 日付検索
    public function scopeDateSearch($query, ?string $date)
    {
        if (empty($date)) {
            return $query;
        }

        return $query->whereDate('created_at', $date);
    }

    // 表示変換
    // 氏名（Confirm/Adminで共通）
    public function getFullNameAttribute()
    {
        return trim(($this->last_name ?? '') . ' ' . ($this->first_name ?? ''));
    }

    // 性別ラベル（番号除去だけ）
    public function getGenderLabelAttribute()
    {
        return preg_replace('/^\d+[:：]/u', '', $this->gender ?? '');
    }

    // カテゴリラベル（番号除去だけ）
    public function getCategoryLabelAttribute()
    {
        return preg_replace('/^\d+\.\s*/u', '', $this->category?->content ?? '');
    }
}

