<?php

namespace App\Models;

use CodeIgniter\Model;

class Sliders extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'sliders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 
        'description',
        'image',
        'created_at',
        'updated_at'
    ];
}
