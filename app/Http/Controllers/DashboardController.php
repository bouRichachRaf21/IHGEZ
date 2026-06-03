<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Hotel;
use App\Models\Chambre;
use App\Models\Contact;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $clientsCount = Client::count();
        $hotelsCount = Hotel::count();
        $chambresCount = Chambre::count();
        $messagesCount = Contact::count();
        return view('Admin.dashboard', compact('clientsCount', 'hotelsCount', 'chambresCount', 'messagesCount'));
    }

    public function createHotel()
    {
        return view('Admin.addHotels');
    }

    public function createRoom()
    {
        return view('Admin.AddChambre');
    }

    public function listReservations()
    {
        return view('Admin.ListReservation');
    }

    public function listMessages()
    {
        return view('Admin.Message');
    }

    public function listClients()
    {
        return view('clients');
    }
}
