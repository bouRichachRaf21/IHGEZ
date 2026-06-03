<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Should extend 'User'
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use Notifiable, HasFactory, HasApiTokens;

    protected $table = 'admin';
    protected $primaryKey = 'Identifiant';
    public $timestamps = false;

    protected $fillable = [
        'NomPrenom', 'Email', 'Password'
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    protected $casts = [
        'Password' => 'hashed',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}
