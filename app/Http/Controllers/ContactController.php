<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NomPrenom' => 'required',
            'Email' => 'required|email',
            'Phone' => 'required',
            'Message' => 'required',
        ]);

        Contact::create([
            'NomPrenom' => $request->NomPrenom,
            'Email' => $request->Email,
            'Phone' => $request->Phone,
            'Message' => $request->Message,
        ]);
        session()->flash('SendSucces', 'Le message a été envoyé');
            return redirect()->back();
            
    }
}

