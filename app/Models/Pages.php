<?php

namespace App\Models;

use CodeIgniter\Model;

class Pages extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'pages';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'name',
        'details',
        'created_at',
        'updated_at',
    ];
}
