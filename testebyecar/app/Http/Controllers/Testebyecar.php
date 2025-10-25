<?php

namespace App\Http\Controllers;

// Importa as classes e serviços necessários do Laravel
use Illuminate\Http\Request;
use App\Models\Usuário;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session; 

/*controlador principal para autenticação e gerenciamento de usuários. Era para ser authcontroller, mas por não entender
muito bem o laravel no início, eu coloquei esse nome e por medo de precisar fazer tudo de novo e perder tempo eu
mantive ele*/
class Testebyecar extends Controller
{// método para exibir a página de login
    public function login()
    {return view("auth.login");}
// método para exibir a página de registro
    public function registro()
    {return view("auth.registro");}
// método para registrar um novo usuário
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