<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'surname', 'address', 'phone', 'city_id', 'grupe_id', 'gim_data'];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function grupe()
    {
        return $this->belongsTo(Grupe::class, 'grupe_id');
    }
}