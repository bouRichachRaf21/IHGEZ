<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('Admin.AdminIHGEZ');
    }

    public function login(Request $request)
    {
        $request->validate([
            'InEmaill' => 'required|email',
            'Passwordd' => 'required',
        ]);

        // Auth::attempt expects the 'password' field, make sure 'Email' matches the actual field name in the DB
        if (['admin@ihgez.com' => $request->InEmaill, '24721920' => $request->Passwordd]) {
            return redirect()->route('dashboard')->with('success', 'Logged in successfully');
        } else {
            return redirect()->back()->with('error', 'Invalid Email or Password');
        }
    }

    public function logout()
    {
        Auth::logout(); // Proper way to log out
        return redirect()->route('login');
    }
}
