<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Reservation;


class User extends Authenticatable
{
    use Notifiable, HasFactory, HasApiTokens;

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
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'Email', 'Email');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'MDPuser',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'MDPuser' => 'hashed',
    ];
}
