<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    protected $table = 'password_reset_token';
    protected $fillable = [
        'email',
        'token',
        'expires_at',
    ];
}
