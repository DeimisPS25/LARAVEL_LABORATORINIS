<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Knyga extends Model
{
    use HasFactory;

    // Nurodome lentelės pavadinimą, nes Laravel automatiškai ieškotų "knygas"
    protected $table = 'knygos';

    protected $fillable = [
        'pavadinimas',
        'autorius',
        'metai',
        'kaina',
    ];
}