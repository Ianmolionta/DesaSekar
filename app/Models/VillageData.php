<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageData extends Model
{
    protected $table = 'village_data';

    protected $fillable = [
        'village_name',
        'district',
        'regency',
        'province',
        'postal_code',
        'population',
        'number_of_households',
        'number_of_hamlets',
        'number_of_umkm',
        'head_village_name',
        'established_year',
        'description',
    ];
}
