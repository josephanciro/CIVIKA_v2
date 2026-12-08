<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{   
    public function index(){
        return view('users.index');
    }
    public function signIn(Request $request) {

        $validated = $request->validate([
            'email' => ['required', 'string', 'min:3', 'max:30'], 
            'password' => ['required', 'min:8', 'max:16']
        ]);
        if(auth()->attempt(['email' => $validated['email'],'password' => $validated['password'] ])){
            $request ->session() -> regenerate();
            return redirect()->route('dashboard.index');
        }
        return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
            public function signUp(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:30'],
            'email' => ['required', 'min:3', 'max:30', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'max:16'],
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = User::ROLE_USER; // never trust a role coming from the form
        $user = User::create($validated);
        auth()->login($user);
        return redirect()->route('dashboard.index');
    }
    public function logOut(Request $request){
        // 1. Logs out the user from the application guard
        auth()->logout(); 

        // 2. Destroys all data in the current session (Crucial)
        $request->session()->invalidate(); 

        // 3. Forces a new CSRF token so an old session cookie can't be reused
        $request->session()->regenerateToken(); 
        return redirect()->route('loginPage');
    }
}
