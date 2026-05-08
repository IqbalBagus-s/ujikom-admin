<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use SoftDeletes, Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'foto',
        'is_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_aktif'   => 'boolean',
        'deleted_at' => 'datetime',
    ];
}