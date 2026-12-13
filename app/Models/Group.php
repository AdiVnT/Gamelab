<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory;

    protected $table = 'groups';
    protected $primaryKey = 'id_groups';

    protected $fillable = [
        'id_games',
        'id_creator',
        'name',
        'description',
        'cover_images',
        'privacy',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class, 'id_games', 'id_games');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'id_creator', 'id_users');
    }

    public function members()
    {
        return $this->hasMany(GroupMember::class, 'id_groups', 'id_groups');
    }

    public function posts()
    {
        return $this->hasMany(GroupPost::class, 'id_groups', 'id_groups');
    }
}
