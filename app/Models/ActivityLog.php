<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user',
        'activity',
        'related_data',
    ];

    // Jika Anda ingin menambahkan timestamp otomatis
    public $timestamps = false; // Secara default ini sudah true
}
