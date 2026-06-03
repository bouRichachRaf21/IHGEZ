<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hotel;
use App\Models\Reservation;



class Chambre extends Model
{
    use HasFactory;
    protected $table = 'chambre';
    protected $primaryKey = 'idChambre';
    public $timestamps = false;
    
    protected $fillable = [
        'idChambre',
        'idHotel',
        'typeChambre',
        'imageChambre',
        'Espace',
        'Television',
        'Terrasse',
        'Lit',
        'prixChambre'
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'idHotel'); // Assuming 'idHotel' is the foreign key
    }

    // Define the relationship with the Reservation model
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'idChambre'); // Adjust 'idChambre' to your actual foreign key
    }
}
