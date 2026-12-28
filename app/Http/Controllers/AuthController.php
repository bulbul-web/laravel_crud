<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Auth;

class AuthController extends Controller
{
    public function regi(){
        return view('regi');
    }

    public function store(Request $request){
        // return $request->all();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // return redirect()->route('regi')->with('success', 'Registration successful!');
        return redirect()->back()->with('success', 'Registration successfully!');
    }

    public function login(Request $request){
        //return $request->all();
        // return get_class_methods(Auth::getFacadeRoot());
        // return get_class_methods(Auth::guard());
        $login = Auth::attempt([
            "email"     => $request->email,
            "password" => $request->password
        ]);

        if($login){
            return redirect()->route('admin.dashboard');
        }else{
            return redirect()->back()->with('error', 'Check again!');
        }

        // dd($login);
    }

    public function user(){
        return Auth::user();
    }

    public function dashboard(){
        return view('admin.dashboard');
    }

    public function logout(){
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
