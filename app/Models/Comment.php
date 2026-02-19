<?php

namespace App\Models;

use CodeIgniter\Model;

class Comment extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'song_comment';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'email',
            'name',
            'songcategoryid',
            'songsumbitid',
            'comment',
            'created_at',
            'updated_at',
        ];
}
