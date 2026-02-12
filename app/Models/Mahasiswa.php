<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Menentukan primary key karena kita menggunakan 'nim', bukan 'id'
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    // Konfigurasi Mass Assignment [cite: 65]
    protected $fillable = ['nim', 'nama', 'kelas', 'matakuliah'];
}