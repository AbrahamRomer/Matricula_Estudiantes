<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLogin()
    {
        return view('login');
    }

    // Procesar login
    public function processLogin(Request $request)
    {
        // PIN fijo (puedes cambiarlo)
        $pinCorrecto = "1234";

        if ($request->pin === $pinCorrecto) {
            // Guardamos sesión
            session(['is_admin' => true]);
            return redirect()->route('estudiantes.index');
        }

        return back()->with('error', 'PIN incorrecto, intenta de nuevo');
    }
    
    public function logout(){
    
      session()->forget('is_admin');
      return redirect()->route('login.show');
    }

}
