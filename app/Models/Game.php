<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';
    protected $primaryKey = 'id_games';

    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];

    public function groups()
    {
        return $this->hasMany(Group::class, 'id_games', 'id_games');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'id_games', 'id_games');
    }
}
