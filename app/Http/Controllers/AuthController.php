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

    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin')
        ]);

        Auth::login($user);

        $redirectTo = $user->is_admin 
            ? route('admin-dashboard')
            : route('tienda.index');

        return redirect($redirectTo)->with('success', 'Usuario registrado correctamente');
    }

    // Metodo para regresar la vista del inicio de sesion
    public function loginForm(){
        return view('auth.login');

    }

    public function login(Request $request){
        $data = $request->validate([
            'email'=> 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($data)){
            $request->session()->regenerate();
            
            $redirectTo = auth()->user()->is_admin 
                ? route('admin-dashboard')
                : route('tienda.index');
            
            return redirect($redirectTo);
        } 

        return back()->with('error', 'Datos incorrectos')->withInput();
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
