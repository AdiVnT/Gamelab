<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostComment extends Model
{
    use HasFactory;

    protected $table = 'post_comments';
    protected $primaryKey = 'id_post_comments';

    protected $fillable = [
        'id_users',
        'id_group_posts',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function post()
    {
        return $this->belongsTo(GroupPost::class, 'id_group_posts', 'id_group_posts');
    }
}
