<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupe extends Model
{
    protected $table = 'grupes';
    protected $fillable = ['kodas', 'pavadinimas'];

    public function students()
    {
        return $this->hasMany(Student::class, 'grupe_id');
    }
}