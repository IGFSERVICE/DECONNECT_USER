<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatabaseModel extends Model
{
    protected $table = 'cbUserCession'; // Remplacez 'nom_table' par le nom de votre table

    protected $fillable = [
        'cbUserName',
        'CB_Type',
        'cbSession',
    ];
}
