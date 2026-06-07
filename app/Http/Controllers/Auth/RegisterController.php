<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users'],
            'phone'       => ['required', 'string', 'max:20'],
            'institution' => ['required', 'string', 'max:255'],
            'password'    => ['required', 'min:8', 'confirmed'],
        ]);

        $role = Role::where('name', 'participant')->firstOrFail();

        $user = User::create([
            'role_id'     => $role->id,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'institution' => $request->institution,
            'password'    => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('participant.dashboard');
    }
}