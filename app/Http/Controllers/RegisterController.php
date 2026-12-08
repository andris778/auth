<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;         
use Illuminate\Validation\Rules\Password; 

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // 1. Veicam validāciju
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', Rule::unique('users', 'email')],
            'password'   => ['required', 'confirmed', Password::min(6)->numbers()->letters()->symbols()],
        ]);

    
        $user = User::create($validated);

        // 3. Ielogojam lietotāju sistēmā
        Auth::login($user);

        // 4. Pārsūtām uz sākumlapu
        return redirect('/');
    }
}