<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibitor extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'country', 'category', 'website'];
}
