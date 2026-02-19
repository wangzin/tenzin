<?php

namespace App\Models;

use CodeIgniter\Model;

class Registration extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'registration_details';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'email',
            'phone_no',
            'name',
            'school',
            'class',
            'class',
            'comment',
            'status',
            'created_at',
            'updated_at',
        ];
}