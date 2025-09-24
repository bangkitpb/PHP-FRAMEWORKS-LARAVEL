<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToDo extends Model
{
    use HasFactory;

    // Pastikan Laravel pakai tabel yang benar
    protected $table = 'to_dos';

    // Kolom yang boleh diisi
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'completed_at',
    ];

    // completed_at adalah kolom tanggal
    protected $dates = [
        'completed_at',
    ];
}
