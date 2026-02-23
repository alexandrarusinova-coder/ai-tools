<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    // Полетата, които разрешаваме да се попълват
    protected $fillable = [
        'name',
        'link',
        'image',
        'status',
        'documentation_link',
        'description',
        'how_to_use',
        'real_examples',
        'role',
    ];

    // Релация: един инструмент има много категории
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    // Релация: един инструмент е подходящ за много роли
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
    
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /** Само одобрени инструменти за показване на началната страница */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    protected $appends = ['image_url', 'average_rating', 'is_top_rated'];

    public function getAverageRatingAttribute(): float
    {
        if (array_key_exists('comments_avg_rating', $this->attributes)) {
            return round((float) $this->attributes['comments_avg_rating'], 1);
        }
        return round((float) $this->comments()->avg('rating'), 1);
    }

    /** Top Rated: средният рейтинг е 4.5 или по-висок (и има поне един коментар с рейтинг). */
    public function getIsTopRatedAttribute(): bool
    {
        $avg = array_key_exists('comments_avg_rating', $this->attributes)
            ? (float) $this->attributes['comments_avg_rating']
            : (float) $this->comments()->avg('rating');

        return $avg >= 4.5 && $avg > 0;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }
}