<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    protected $table = 'products';
    protected $fillable = ['title', 'price', 'description', 'category', 'image'];
    
}
