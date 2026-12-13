<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupPost extends Model
{
    use HasFactory;

    protected $table = 'group_posts';
    protected $primaryKey = 'id_group_posts';

    protected $fillable = [
        'id_groups',
        'id_users',
        'content',
        'image',
        'status',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class, 'id_groups', 'id_groups');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class, 'id_group_posts', 'id_group_posts');
    }

    public function likes()
    {
        return $this->hasMany(PostLike::class, 'id_group_posts', 'id_group_posts');
    }
}
