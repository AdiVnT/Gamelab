<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostLike extends Model
{
    use HasFactory;

    protected $table = 'post_likes';
    protected $primaryKey = 'id_post_likes';

    protected $fillable = [
        'id_group_posts',
        'id_users',
    ];

    public function post()
    {
        return $this->belongsTo(GroupPost::class, 'id_group_posts', 'id_group_posts');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}
