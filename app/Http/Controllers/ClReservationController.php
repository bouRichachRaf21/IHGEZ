<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Hotel;
use App\Models\Chambre;

class ClReservationController extends Controller
{
    public function index()
    {
        $hotels = Hotel::all();
        $selectedHotel = $hotels->first(); // Prend le premier hôtel par défaut
        $chambres = $selectedHotel ? Chambre::where('idHotel', $selectedHotel->idHotel)->get() : collect(); // Récupère les chambres de l'hôtel sélectionné
        return view('Client.Clreservation', compact('hotels', 'selectedHotel', 'chambres'));

    }

    public function search(Request $request)
    {
        $hotelId = $request->input('Hotels');
        $selectedHotel = Hotel::find($hotelId);
        $chambres = Chambre::where('idHotel', $hotelId)->get();
        $hotels = Hotel::all();
        return view('Client.Clreservation', [
            'hotels' => $hotels,
            'selectedHotel' => $selectedHotel,
            'chambres' => $chambres,
        ]);
    }

    public function store(Request $request)
    {
        Reservation::create([
            'dateDepart' => $request->DateArrivee,
            'datefin' => $request->DateDepart,
            'idChambre' => $request->selectionChambre,
            'Email' => $request->Email,
            'NomPrenom' => $request->NomPrenom,
            'CIN' => $request->CIN,
            'Phone' => $request->Phone,
            'Pays' => $request->Pays,
            'Ville' => $request->Ville,
            'Payer'=> $request->Payer
        ]);
        $hotels = Hotel::all();
        $selectedHotel = $hotels->first();
        session()->flash('SendSucces', 'Le Reservation Bien Ajouter 😊❤');
        return view("Client.Clreservation", ['hotels' => $hotels,'selectedHotel' => $selectedHotel]);
    }

    public function showReservationForm($idHotel) {
        $hotels = Hotel::all();    
        $selectedHotel = Hotel::find($idHotel); 
        $chambres = Chambre::where('idHotel', $idHotel)->get();

        return view('Client.Clreservation', compact('hotels', 'selectedHotel', 'chambres'));
    }
    
}



