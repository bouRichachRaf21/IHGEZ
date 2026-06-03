<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelController extends Controller
{
    public function index()
    {
        $fiveStarHotels = Hotel::where('NbrEtoile', 5)->limit(9)->get();
        $randomHotels = Hotel::inRandomOrder()->limit(9)->get();

        return view('index', compact('fiveStarHotels', 'randomHotels'));
    }

    public function reservation()
    {
        return view('reservation');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function account()
    {
        return view('account');
    }

    public function show($idHotel)
    {
        $hotel = Hotel::find($idHotel);
        return view('reservation', compact('hotel'));
    }
    public function addHotelsPage()
    {
        return view('Admin.addHotels');
    }

    public function addHotel(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'idHotel' => 'required',
            'NomHotel' => 'required',
            'NbrEtoile' => 'required',
            'PaysHotel' => 'required',
            'VilleHotel' => 'required',
            'imagehotel' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Traitement de l'upload de l'image
        $imageName = uniqid().'.'.$request->imagehotel->extension();  
        $request->imagehotel->move(public_path('images/uploads'), $imageName);

        // Insertion des données dans la base de données
        Hotel::create([
            'idHotel' => $request->idHotel,
            'NomHotel' => $request->NomHotel,
            'NbrEtoile' => $request->NbrEtoile,
            'PaysHotel' => $request->PaysHotel,
            'VilleHotel' => $request->VilleHotel,
            'ImageHotel' => $imageName,
            
]);

        session()->flash('SendSucces', 'Hotel Bien Ajouter 🫡');
        return redirect('/addHotels');
    }
}
