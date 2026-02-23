<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // Релация: една категория съдържа много инструменти
    public function tools()
    {
        return $this->belongsToMany(Tool::class);
    }
}