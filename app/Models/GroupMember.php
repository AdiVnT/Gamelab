<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupMember extends Model
{
    use HasFactory;

    protected $table = 'group_members';
    protected $primaryKey = 'id_group_members';

    protected $fillable = [
        'id_groups',
        'id_users',
        'role',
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
}
