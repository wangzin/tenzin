<?php

namespace App\Models;

use CodeIgniter\Model;

class MailTemplate extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_mail_template';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'type',
        'mail_template'
    ];
}
