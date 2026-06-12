<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

#[Fillable(['title', 'subtitle', 'body', 'image', 'user_id', 'category_id', 'is_accepted', 'published_at', 'slug'])]
class Article extends Model
{
    use Searchable;

    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'category' => $this->category?->name,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function readDuration()
    {
        $totalWords = str_word_count($this->body ?? '', 0, 'àèéìòùÀÈÉÌÒÙ');
        $minutesToRead = round($totalWords / 200);
        return max(1, intval($minutesToRead));
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
