<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    // METODO PARA REGRESAR VISTA DEL FORMULARIO DE REGISTRO
    public function registerForm(){
        return view('auth.register');
    }

    // METODO PARA GUARDAR LA INFORMACION DE REGISTRO
    public function register(Request $request){
        // Validaciones de los campos del formulario
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        // Guardar la informacion en la base de datos 
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin')
        ]);

        // Iniciar sesion de forma automatica 
        Auth::login($user);

        return redirect()->route('registro.index');
    }

    // Metodo para regresar la vista del inicio de sesion
    public function loginForm(){
        return view('auth.login');

    }

    // Metodo para iniciar sesion
    public function login(Request $request){
        // Validar la informacion del formulario
        $data = $request-> validate([
            'email'=> 'required|email',
            'password' => 'required',

        ]);

        // Intentar el inicio de sesion 
        if(Auth::attempt($data)){
            // Iniciar sesion y redireccionar al usuario con sesion activa
            $request -> session()   -> regenerate();
            return redirect()->route('registro.index');
        } 

        return back()->withErrors([
            'email' => 'Datos incorrectos',
        ]);
    }

    public function logout(Request $request){

        // Funcion para cerrar sesion
        Auth::logout();

        // Cierre de credenciales en la sesion
        $request -> session() -> invalidate();
        $request -> session() -> regenerateToken();

        return redirect('/acceso');

    }

    // Vista del panel de administrador
    public function adminDashboard(){
        return view('admin.dashboard');

    }

}
