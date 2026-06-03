<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hotel;
use App\Models\Chambre;
use App\Models\User;




class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservation';
    protected $primaryKey = 'idReservation';
    public $timestamps = false;

    protected $fillable = [
        'idReservation','dateDepart', 'datefin', 'idChambre', 'Email', 'NomPrenom', 'CIN', 'Phone', 'Pays', 'Ville', 'Payer','Statut'
    ];


public function chambre()
    {
        return $this->belongsTo(Chambre::class, 'idChambre'); // Assuming 'idChambre' is the foreign key
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'Email', 'Email');
    }

}
