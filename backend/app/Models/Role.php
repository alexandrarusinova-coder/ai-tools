<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name'];

    // Релация: една роля е подходяща за много инструменти
    public function tools()
    {
        return $this->belongsToMany(Tool::class);
    }
}