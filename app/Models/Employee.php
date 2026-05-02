<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'username', 'password', 'role', 'area', 'salary', 'phone', 'join_date'];

    protected $hidden = [
        'password',
    ];
}
