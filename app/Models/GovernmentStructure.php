<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernmentStructure extends Model
{
    protected $table = 'government_structures';

    protected $fillable = [
        'position',
        'name',
        'phone',
        'email',
        'order',
    ];
}
