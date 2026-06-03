<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Chambre;


class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotel';
    protected $primaryKey = 'idHotel';
    public $timestamps = false;

    protected $fillable = [
        'idHotel',
        'NomHotel', 
        'NbrEtoile', 
        'VilleHotel', 
        'PaysHotel', 
        'ImageHotel'
    ];
    public function chambres()
    {
        return $this->hasMany(Chambre::class, 'idHotel'); // Adjust 'idHotel' to your actual foreign key
    }

}

