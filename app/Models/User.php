<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    // Pastikan kata 'role' ada di dalam kurung siku ini:
    protected $fillable = [
        'nama_pasien', 
        'email', 
        'password', 
        'role'
    ];
}