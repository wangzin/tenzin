<?php

namespace App\Models;

use CodeIgniter\Model;

class Contact extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'contact';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'contact', 
            'email',
            'name',
            'subject',
            'details',
            'created_at',
            'status',
            'response',
            'updated_at',
        ];
}
