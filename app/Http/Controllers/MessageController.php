<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;


class MessageController extends Controller
{
    public function index()
    {
        
        
        $messages = Contact::all();
        return view('Admin.Message', compact('messages'));
    }

    public function show($id)
    {
        $message = Contact::findOrFail($id);
        return view('Admin.infoMessage', compact('message'));
    }

    public function search(Request $request)
{
    $id = $request->input('idSearche');
    $messages = Contact::where('Statut', $id)->get();
    return view('Admin.Message', compact('messages'));
}

}
