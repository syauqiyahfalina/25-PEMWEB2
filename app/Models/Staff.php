<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    // Tambahkan baris ini
    protected $fillable = ['nip', 'nama', 'gender', 'alamat', 'email', 'foto'];
}