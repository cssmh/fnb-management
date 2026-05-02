<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'cat', 'unit', 'price', 'cost', 'emoji'];
}
