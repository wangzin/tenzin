<?php

namespace App\Models;

use CodeIgniter\Model;

class Menu extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'menus';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 
        'has_submenu',
        'description',
        'image',
        'created_at',
        'updated_at'
    ];
}
