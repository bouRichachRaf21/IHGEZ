<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Users extends Authenticatable
{
    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'iduser';
    public $timestamps = false;

    protected $fillable = [
        'Email', 'NomPrenom', 'MDPuser' 
    ];

    public function getAuthPassword()
    {
        return $this->MDPuser;
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['MDPuser'] = bcrypt($value);
    }
}
