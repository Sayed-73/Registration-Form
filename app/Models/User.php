<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class User extends Model
{

 protected $table = 'user';
   protected $fillable = [
    'full_name', 'mobile_no', 'email', 'official_email', 
    'password', 'responsible_person', 'department', 
    'voip_user_name', 'company_name', 'extension_number'
];
}
