<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Tambahkan baris ini untuk mengizinkan kolom 'key' dan 'value' diisi
    protected $fillable = ['key', 'value'];
}