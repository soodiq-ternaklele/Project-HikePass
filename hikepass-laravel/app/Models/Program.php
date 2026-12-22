<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Program PresidentKu (bidang program yang dikelola aplikasi).
 */
class Program extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'deskripsi',
        'image',
    ];
}
