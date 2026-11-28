<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class InternalUser extends Authenticatable implements MustVerifyEmail
{
    use HasFactory;

    protected $fillable = ['username', 'name', 'email', 'password'];

    public function posts()
    {
        return $this->hasMany(Post::class, 'post');
    }
}
