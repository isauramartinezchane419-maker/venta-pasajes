<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de Autenticación de Usuarios (LoginController)
 * Se encarga de mostrar el formulario de inicio de sesión, validar credenciales,
 * verificar el estado activo del usuario, autenticar y cerrar sesión.
 */
class LoginController extends Controller
{
    /**
     * Muestra la vista principal del formulario de inicio de sesión (Login).
     */
    public function index()
    {
        return view("login");
    }

    /**
     * Procesa la solicitud de inicio de sesión (Login).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // 1. Validar los campos de entrada obligatorios (usuario y contraseña)
        $credentials = $request->validate([
            "user" => ["required", "string"],
            "password" => ["required", "string"],
        ]);

        // 2. Buscar al usuario en la base de datos mediante su campo "user"
        $user = User::where("user", $request->user)->first();

        // 3. Verificar si el usuario existe en la base de datos
        if (!$user) {
            return back()->withErrors([
                "user" => "El usuario ingresado no existe.",
            ])->onlyInput("user");
        }

        // 4. Verificar si la cuenta del usuario está activa (estado = 1)
        if ($user->estado != "1") {
            return back()->withErrors([
                "user" => "El usuario se encuentra inactivo.",
            ])->onlyInput("user");
        }

        // 5. Intentar autenticar las credenciales del usuario con la función Auth::attempt
        if (Auth::attempt(["user" => $request->user, "password" => $request->password], $request->remember)) {
            // Regenerar la sesión de usuario para prevenir ataques de fijación de sesión (Session Fixation)
            $request->session()->regenerate();
            
            // Redirigir al panel principal (Dashboard)
            return redirect()->intended("/home");
        }

        // 6. Retornar mensaje de error en caso de contraseña incorrecta
        return back()->withErrors([
            "password" => "La contraseña ingresada es incorrecta.",
        ])->onlyInput("user");
    }

    /**
     * Cierra la sesión activa del usuario (Logout) y limpia los datos de la sesión.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Cierra la autenticación de Laravel
        Auth::logout();

        // Invalida la sesión actual
        $request->session()->invalidate();

        // Regenera el token CSRF por seguridad
        $request->session()->regenerateToken();

        // Redirige al login de la aplicación
        return redirect("/");
    }
}
