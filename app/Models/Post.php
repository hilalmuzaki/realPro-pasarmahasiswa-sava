<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['internal_user_id', 'user_id', 'thumbnail', 'title', 'slug', 'price', 'description', ];

    public function internalUser()
    {
        return $this->belongsTo(internalUser::class, 'internal_user_id');
    }

    public function user()
    {
        return $this->belongsTo(internalUser::class, 'user_id');
    }
}
