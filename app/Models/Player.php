<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'nama',
        'nick',
        'uid',
        'role',
        'team',
        'status_player',
        'team_aktif',
    ];
}
