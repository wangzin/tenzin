<?php

namespace App\Models;

use CodeIgniter\Model;

class FileModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'files';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'name',
        'description',
        'path',
        'linked',
        'created_at'
    ];
}
