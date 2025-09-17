<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ict extends Model
{
    use HasFactory;
    protected $table='ict';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
