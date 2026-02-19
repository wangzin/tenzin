<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'abouts';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'contact', 
            'email',
            'facebook',
            'twitter',
            'instegram',
            'linkin',
            'youtube',
            'mission' ,
            'vission',
            'org_name',
            'logo',
            'description',
            'address',
            'location_map',
            'image',
            'slider_type',
        ];
}
