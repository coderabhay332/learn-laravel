<?php

namespace App\Http\Controllers; //declares where this files lives in production structure

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Laravel\Prompts\error;

class AuthController extends Controller
{
    public function register(Request $request){
        $validated = $request->validate([
            'email'=> 'string|email',
            'password' => 'string|min:8'
        ]);

        if($validated){
            User::create([
                'email'=>$validated['email'],
                'password'=>$$validated['password']
            ]);
            User::regenerate(); //regenrate token
            User::login();
            return redirect('/dashboard');
        }
        return error("wrong field");
    }

    public function login(Request $request){
             $validated = $request->validate([
            'email'=> 'string|email',
            'password' => 'string|min:8'
        ]);

        if($validated){
            User::attempt($validated);
            User::regenreate();
            return redirect("/dashboard");
        };
    }

    public function logout(){
        Auth::deleteSession();
        //regernate token for the user 
        return redirect("/login");
    }
}

    



