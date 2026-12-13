<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';
    protected $primaryKey = 'id_news';

    protected $fillable = [
        'id_games',
        'id_author',
        'title',
        'slug',
        'thumbnail',
        'content',
        'status',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class, 'id_games', 'id_games');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'id_author', 'id_users');
    }
}
