<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{

    protected $fillable = ['slug', 'content', 'title'];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
