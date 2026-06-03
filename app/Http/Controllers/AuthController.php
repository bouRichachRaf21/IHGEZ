<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('Admin.AdminIHGEZ');
    }

    public function login(Request $request)
    {
        $request->validate([
            'InEmail' => 'required|email',
            'Password' => 'required',
        ]);


        
        // Adjusted the Auth::attempt method to match the column names in your model
        if (Auth::attempt(['Email' => $request->InEmail, 'password' => $request->Password])) {
            return redirect()->route('homee')->with('success', 'Logged in successfully');
        } else {
            session()->flash('LoginFailed', 'Email ou mot de passe incorrect');
            return redirect()->back();
        }
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'NomPrenom' => 'required|string|max:255',
            'UpEmail' => 'required|string|email|max:255|unique:users,Email',
            'Pass1' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'NomPrenom' => $request->NomPrenom,
            'Email' => $request->UpEmail,
            'MDPuser' => Hash::make($request->Pass1),
        ]);

        Auth::login($user);
        session()->flash('EnregistreSucces', 'Enregistré avec succès');

        return redirect()->back();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully');
    }
}
