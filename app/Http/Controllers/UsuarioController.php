<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/*
| Usuarios autorizados: quién puede entrar a la app, cuándo ingresó
| y cambio de contraseña sin necesidad de conocer la anterior.
*/
class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::query()
            ->withCount('iniciosSesion')
            ->with(['iniciosSesion' => fn ($q) => $q->latest('created_at')->limit(1)])
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function show(User $usuario)
    {
        $ingresos = $usuario->iniciosSesion()
            ->latest('created_at')
            ->paginate(25);

        return view('usuarios.show', compact('usuario', 'ingresos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validateWithBag('crear', [
            'name' => 'required|string|max:255',
            'username' => $this->reglasUsername(),
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], $this->mensajes());

        $datos['username'] = Str::lower($datos['username']);
        $datos['email_verified_at'] = now();

        $usuario = User::forceCreate($datos);

        Bitacora::registrar('crear', 'Usuarios', "Creó el usuario {$usuario->name} (@{$usuario->username})", $usuario);

        return back()->with('success', "Usuario {$usuario->name} creado. Ya puede iniciar sesión.");
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validateWithBag('editar' . $usuario->id, [
            'name' => 'required|string|max:255',
            'username' => $this->reglasUsername($usuario),
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
        ], $this->mensajes());

        $datos['username'] = Str::lower($datos['username']);

        $usuario->fill($datos);
        $cambios = Bitacora::cambios($usuario);
        $usuario->save();

        Bitacora::registrar('editar', 'Usuarios', "Editó los datos del usuario {$usuario->name}", $usuario, $cambios);

        return back()->with('success', "Datos de {$usuario->name} actualizados.");
    }

    /*
     * Asigna una contraseña nueva sin pedir la anterior.
     */
    public function cambiarPassword(Request $request, User $usuario)
    {
        $request->validateWithBag('password' . $usuario->id, [
            'password' => ['required', 'confirmed', Password::min(8)],
        ], $this->mensajes());

        $usuario->forceFill([
            'password' => $request->input('password'),
            'remember_token' => Str::random(60),
        ])->save();

        Bitacora::registrar(
            'seguridad',
            'Usuarios',
            $usuario->is($request->user())
                ? 'Cambió su propia contraseña'
                : "Cambió la contraseña del usuario {$usuario->name}",
            $usuario
        );

        return back()->with('success', "Contraseña de {$usuario->name} cambiada. Debe usar la nueva la próxima vez que inicie sesión.");
    }

    public function destroy(Request $request, User $usuario)
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        if (User::count() <= 1) {
            return back()->with('error', 'Debe quedar al menos un usuario autorizado.');
        }

        $nombre = $usuario->name;
        $usuario->delete();

        Bitacora::registrar('eliminar', 'Usuarios', "Eliminó el usuario {$nombre}", $usuario);

        return back()->with('success', "Usuario {$nombre} eliminado. Ya no puede iniciar sesión.");
    }

    private function reglasUsername(?User $usuario = null): array
    {
        return [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[a-zA-Z0-9._-]+$/',
            Rule::unique('users', 'username')->ignore($usuario?->id),
        ];
    }

    private function mensajes(): array
    {
        return [
            'username.regex' => 'El usuario solo puede tener letras sin tilde, números, punto, guion y guion bajo.',
            'username.unique' => 'Ese nombre de usuario ya está en uso.',
            'email.unique' => 'Ese correo ya está registrado.',
            'password.confirmed' => 'Las dos contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }
}
