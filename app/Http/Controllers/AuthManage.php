<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthManage extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function logout(Request $request){
        Auth::logout();
        return view('auth.login');
    }

    public function loginPost(Request $request){
        $request->validate([
            "email" => "required",
            "password" => "required"
        ]);

        $credentials = $request->only('email','password');
        
        if(Auth::attempt($credentials)){
            return redirect()->intended(route('home'));
        }
        
        return redirect(route('login'))
        ->with('error','Invalid Email or Password!');
    }

    public function register(){
        return view('auth.register');
    }

    public function registerPost(Request $request){
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "password" => "required|min:8"
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        
        if($user->save()){
            return redirect(route('login'))
            ->with('success','Registration successfull!!');
        }
        
        return redirect(route('register'))
        ->with('error','Registration failled!');
    }
}
