<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin'; // Nama tabel
    protected $fillable = ['nama', 'email', 'password', 'no_hp', 'alamat', 'foto'];

    protected $hidden = ['password']; // Sembunyikan password saat di-return JSON
}
