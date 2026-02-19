<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class UserModel extends Model{
    protected $table = 'users';
    
    protected $allowedFields = [
        'user_name',
        'contact_number',
        'email',
        'password',
        'created_at',
        'last_updated_at',
        'status'
    ];
}