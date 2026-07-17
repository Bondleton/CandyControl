<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Sucursal;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telefono' => ['nullable', 'string', 'max:20'],
            'puesto' => ['nullable', 'string', 'max:100'],
        ]);

        // Crear sucursal automáticamente para el nuevo usuario
        $sucursal = Sucursal::create([
            'nombre' => 'Sucursal de ' . $request->name,
            'codigo' => 'SUC-' . strtoupper(substr(md5(uniqid()), 0, 6)),
            'email' => $request->email,
            'encargado' => $request->name,
            'es_central' => false,
            'activo' => true,
        ]);

        // Crear el usuario
        $user = User::create([
            'sucursal_id' => $sucursal->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'puesto' => $request->puesto ?? 'Dueño / Administrador',
            'activo' => true,
            'ultimo_acceso' => now(),
        ]);

        // Asignar rol de Administrador General al nuevo usuario
        $rolAdmin = Role::where('slug', 'admin_general')->first();

        if ($rolAdmin) {
            $user->roles()->attach($rolAdmin->id, [
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirigir al dashboard con mensaje de bienvenida
        return redirect()->route('dashboard')
            ->with('success', '¡Bienvenido a CandyControl, ' . $user->name . '! 🍬 Tu dulcería ha sido creada exitosamente.');
    }
}
