<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name'];

    // Релация: един таг може да бъде прикрепен към много инструменти
    public function tools()
    {
        return $this->belongsToMany(Tool::class);
    }
}