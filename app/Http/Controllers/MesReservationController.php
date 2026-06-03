<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use App\Models\Chambre;
use App\Models\Hotel;
use Carbon\Carbon;


use Illuminate\Http\Request;

class MesReservationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mesreservations = $user->reservations()->with(['chambre','chambre.hotel'])->get();

        return view('Client.MesReservation', compact('mesreservations'));
    }

    public function show($id)
    {
        $reservation = Reservation::with(['chambre', 'chambre.hotel'])
            ->findOrFail($id);

        return view('reservations.show', compact('reservation'));
    }


    public function reservationClDetail($id)
{
    $reservation = Reservation::with(['chambre.hotel'])->find($id);

    if (!$reservation) {
        return redirect()->back()->with('error', 'Reservation not found');
    }

    // Calculate the total stay duration
    $dateArrivee = Carbon::parse($reservation->dateDepart);
    $dateDepart = Carbon::parse($reservation->datefin);
    $totalSejour = $dateArrivee->diffInDays($dateDepart);

    // Calculate the total price
    $prixHT = $reservation->chambre->prixChambre * $totalSejour;
    $prixTTC = $prixHT * 1.15; // Assuming 15% tax

    return view('Client.reservationClDetail', compact('reservation', 'totalSejour', 'prixHT', 'prixTTC'));

}
}
