<?php

namespace App\Models;

use CodeIgniter\Model;

class Songs extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'songs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category', 
        'name', 
        'song',
        'name1', 
        'song1',
        'songpath',
        'created_at',
        'updated_at'
    ];
}
