<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'image',
        'status',
    ];
    public function users() {
        return $this->belongsTo(User::class);
    }
}
