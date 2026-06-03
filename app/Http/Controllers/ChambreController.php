<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chambre;
use App\Models\Hotel;


class ChambreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chambres = Chambre::all();
        return view('chambres', compact('chambres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hotels = Hotel::all();
        return view('Admin.addChambre', compact('hotels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function showAddChambreForm()
    {
        $hotels = Hotel::all();
        return view('Admin.addChambre', compact('hotels'));
    }
    public function addChambre(Request $request)
{
    $request->validate([
        'idChambre' => 'required',
        'PrixChambre' => 'required',
        'TypeChambre' => 'required',
        'Hotel' => 'required',
        'Television' => 'required',
        'Terrasse' => 'required',
        'Espace' => 'required',
        'Lit' => 'required',
        'imagechambre' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $imagePath = uniqid().'.'.$request->imagechambre->extension();  
    $request->imagechambre->move(public_path('images/uploads'), $imagePath);

    Chambre::create([
        'idChambre' => $request->idChambre,
        'typeChambre' => $request->TypeChambre,
        'prixChambre' => $request->PrixChambre,
        'idHotel' => $request->Hotel,
        'imageChambre' => $imagePath,
        'Espace' => $request->Espace,
        'Television' => $request->Television,
        'Terrasse' => $request->Terrasse,
        'Lit' => $request->Lit,
    ]);
    session()->flash('SendSucces', 'Chambre Bien Ajouter 🫡');

    return redirect('/addChambre');
}

}

