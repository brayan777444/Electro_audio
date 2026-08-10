<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AuthController extends Controller
{
    // --- 1. PROCESO DE LOGIN ---
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Admins y Vendedores pasan por confirmación de rol
            if (in_array($user->idRol, [1, 2])) {
                return redirect()->route('auth.confirm-role');
            }

            // Clientes entran directo a la portada inicial
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas. Inténtalo de nuevo.',
        ]);
    }

    // --- 2. PANTALLA INTERMEDIA DE VERIFICACIÓN DE ROL ---
    public function showConfirmRoleForm()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.confirm-role');
    }

    public function processConfirmRole(Request $request)
    {
        $request->validate([
            'tipo_acceso' => ['required', 'integer', 'in:1,2'],
        ]);

        $user = Auth::user();
        $rolSeleccionado = (int) $request->tipo_acceso;

        if ($user->idRol === $rolSeleccionado) {
            return redirect()->route('dashboard');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'El rol seleccionado no coincide con tu perfil asignado.'
        ]);
    }

    // --- 3. MÉTODOS DE REGISTRO ---
    public function showRegisterForm()
    {
        return view('auth.register', [
            'titulo' => 'Registro de Cliente',
            'ruta'   => route('register')
        ]);
    }

    public function register(Request $request)
    {
        return $this->guardarUsuario($request, 3);
    }

    public function showRegisterVendedorForm()
    {
        return view('auth.register', [
            'titulo' => 'Registro de Vendedor',
            'ruta'   => route('register.vendedor')
        ]);
    }

    public function registerVendedor(Request $request)
    {
        return $this->guardarUsuario($request, 2);
    }

    public function showRegisterAdminForm()
    {
        return view('auth.register', [
            'titulo' => 'Registro de Administrador',
            'ruta'   => route('register.admin')
        ]);
    }

    public function registerAdmin(Request $request)
    {
        return $this->guardarUsuario($request, 1);
    }

    private function guardarUsuario(Request $request, int $idRol)
    {
        $request->validate([
            'nombre'   => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Usuario::create([
            'nombre'   => $request->nombre,
            'email'    => $request->email,
            'idRol'    => $idRol,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', '¡Cuenta registrada correctamente!');
    }

    // --- 4. LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }
}
