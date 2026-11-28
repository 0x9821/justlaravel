<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ForgePage extends Model
{
    protected $fillable = ['slug', 'title', 'description', 'html'];
    protected $casts = ['html' => 'encrypted'];

    protected static function booted(): void
    {
        static::saving(function (self $page) {
            $page->revision = (string) Str::uuid();
        });
    }
}
