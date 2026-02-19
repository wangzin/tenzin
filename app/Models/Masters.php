<?php

namespace App\Models;

use CodeIgniter\Model;

class Masters extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'masters';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'master_type',
        'master_name',
    ];
}
