<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Inicia sesión con las credenciales enviadas desde el formulario.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validamos los campos obligatorios de inicio de sesión
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Intentamos autenticar al usuario en el sistema
        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.'])
                ->onlyInput('email');
        }

        // Regeneramos la sesión por seguridad y redirigimos al panel privado
        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    /**
     * Registra un nuevo cliente normal en el resort e inicia su sesión.
     */
    public function register(Request $request): RedirectResponse
    {
        // Validamos los datos del nuevo huésped (nunca aceptamos is_admin desde el formulario)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        // Creamos el usuario siempre como cliente normal (is_admin = false)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'age' => $validated['age'],
            'password' => $validated['password'],
            'is_admin' => false,
        ]);

        // Autenticamos al usuario recién registrado
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('panel');
    }

    /**
     * Cierra la sesión del usuario actual.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Cerramos la sesión e invalidamos el token CSRF actual
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
