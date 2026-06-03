<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Hotel;
use Carbon\Carbon;

class ListReservationController extends Controller
{
    public function index(Request $request)
{
    $query = Reservation::with('chambre.hotel');

    if ($request->has('idSearche')) {
        $query->where('idReservation', $request->idSearche);
    }

    if ($request->has('Statut')) {
        if ($request->Statut != '2') {
            $query->where('Statut', $request->Statut);
        }
    }

    $reservations = $query->get();

    return view('Admin.ListReservation', compact('reservations'));
}


    public function indexPost(Request $request)
    {
        return $this->index($request);
    }

    public function attende($idReservation)
    {
        $reservation = Reservation::find($idReservation);
        if ($reservation) {
            $reservation->Statut = '2';
            $reservation->save();
        }

        return redirect()->route('reservationss');
    }

    public function accept($idReservation)
{
    $reservation = Reservation::findOrFail($idReservation);
    $reservation->Statut = '0';
    $reservation->save();

    return response()->json(['success' => true]);
}

public function refuse($id)
{
    $reservation = Reservation::findOrFail($id);
    $reservation->Statut = '1';
    $reservation->save();

    return response()->json(['success' => true]);
}


    public function encoure($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->Statut = '2';
        $reservation->save();

        return redirect()->route('reservationss');
    }

    public function reservationDetail($id)
    {
        $reservation = Reservation::with(['chambre.hotel'])->find($id);

        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservation not found');
        }

        $dateArrivee = Carbon::parse($reservation->dateDepart);
        $dateDepart = Carbon::parse($reservation->datefin);
        $totalSejour = $dateArrivee->diffInDays($dateDepart);

        $prixHT = $reservation->chambre->prixChambre * $totalSejour;
        $prixTTC = $prixHT * 1.15; // Assuming 15% tax

        return view('Admin.reservationDetail', compact('reservation', 'totalSejour', 'prixHT', 'prixTTC'));
    }

    public function getUnreadMessagesCount()
    {
        $count = Contact::where('Statut', 0)->count();
        return response()->json(['count' => $count]);
    }
}
