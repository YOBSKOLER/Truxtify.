<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;        
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function Login(){ 
        if(Auth::check()){
            return redirect("index");
        }
        else{return view("partials.popup");}
     }
     public function Register(){
        if(Auth::check()){
            return redirect("index");
        }
        else{return view('partials.popup');}
        }


        public function CheckLogin(Request$request){
            $request->validate([
                'email'=>'required|email',
                'password'=>'required',
            ]);
           if (Auth::attempt($request->only('email','password'))) {
        return redirect()->route('index');    
    }return back()->with('error', 'Email ou mot de passe incorrect');  }
    // if(Auth::user()->role == 'client'){
    //     return redirect('/index')->route('user.index', ['id' => Auth::id()]);
    // }else{

    // return redirect('/index')->route('marchand.index', ['id' => Auth::id()]);
    // }


        public function CheckRegister(Request$request){
            $request->validate([
                'name'=>'required|max:250',
                'email'=>'required|email|unique:users|regex:/@/',
                'password'=>'required|min:8|confirmed',
                'role' => 'required'

            ],['email.unique'=>'ce compte exist deja chez nous','password.confirmed'=>'les mots de passe ne correspondent pas']);   
            $user=User::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
                'role'=>$request->role
            ]);
            Auth::login($user);
            return redirect()->route('index');    
        }
        public function Logout(Request $request){
            Auth::logout();
            return redirect()->route('index'    );
        }
     }

