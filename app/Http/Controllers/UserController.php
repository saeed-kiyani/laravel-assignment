<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request){
        $incomingFields = $request->validate([
            "name" => ["required" , "min:3" , "max:10"],
            "email" => ["required" , "email"],
            "password" => ["required" , "min:7" , "max:14"]
        ]);
        $incomingFields["password"] = bcrypt($incomingFields["password"]);
        $user = User::create($incomingFields);
        Auth::login($user);
        return redirect("/");
    }

    public function logout(){
        Auth::logout();
        return redirect("/home");
    }
    public function login(Request $request){
        $incomingFields = $request->validate([
            "loginname" => "required" ,
            "loginpassword" => "required"
        ]);
        if(Auth::attempt(["name" => $incomingFields["loginname"] , "password" => $incomingFields["loginpassword"]])){
            $request->session()->regenerate();
        }

        return redirect("/");
    }
}
