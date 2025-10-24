<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuário;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session; 

class Testebyecar extends Controller
{
    public function login()
    {return view("auth.login");}

    public function registro()
    {return view("auth.registro");}

    public function registrousuario(Request $request)
   {$request->validate([
        'name' => 'required|string|',
        'email' => 'required|string|email|max:100|unique:usuários',
        'password' => 'required|string|min:8|max:15|',
    ]);

    $user = new Usuário();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $res = $user->save();
    if($res){
        return back()->with('sucesso!', 'Usuário registrado com sucesso!');
   } else {
        return back()->with('Ops!', 'Alguma coisa deu errado, tente novamente.');
   } 
}

    public function loginusuario(Request $request)
    {
     $request->validate([
          'email' => 'required|string|email|max:100',
          'password' => 'required|string|min:8|max:15',
     ]);
        $user = Usuário::where('email', '=', $request->email)->first();
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                $request->session()->put('loginid', $user->id);
                return redirect('dashboard');
            } else {
                return back()->with('falha!', ' enha incorreta!');
            }
        } else {
            return back()->with('falha!', 'Email não está registrado!');
        }
    }

    public function dashboard()
    {$data= array();
    if (Session::has('loginid')){
        $data = Usuário::where('id', '=', Session::get('loginid'))->first();
    }
    return view('auth.dashboard', compact('data'));
    }
    public function logout()
    {if (Session::has('loginid')){
        Session::pull('loginid');
        return redirect ('login');
    }


    }}