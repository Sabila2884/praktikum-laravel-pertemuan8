<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    // Karena di migration kita pakai nama 'pegawais', ini sudah sesuai konvensi Laravel
    protected $fillable = ['nip', 'nama_lengkap', 'jabatan', 'email'];
}