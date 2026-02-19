<?php

namespace App\Models;

use CodeIgniter\Model;

class SubMenu extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'submenus';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 
        'menu_id',
        'description',
        'image',
        'created_at',
        'updated_at'
    ];
}
