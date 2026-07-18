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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telefono' => ['nullable', 'string', 'max:20'],
            'puesto' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        try {
            DB::beginTransaction();

            // Crear sucursal
            $sucursal = Sucursal::create([
                'nombre' => $request->puesto ?: 'Sucursal de ' . $request->name,
                'codigo' => 'SUC-' . strtoupper(substr(md5(uniqid()), 0, 6)),
                'email' => $request->email,
                'telefono' => $request->telefono,
                'encargado' => $request->name,
                'es_central' => false,
                'activo' => true,
            ]);

            // Preparar datos del usuario
            $userData = [
                'sucursal_id' => $sucursal->id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'telefono' => $request->telefono,
                'puesto' => $request->puesto ?? 'Dueño / Administrador',
                'activo' => true,
                'ultimo_acceso' => now(),
            ];

            // ⭐ GUARDAR AVATAR COMO BLOB ⭐
            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $archivo = $request->file('avatar');

                $userData['avatar'] = file_get_contents($archivo->getRealPath());
                $userData['avatar_tipo'] = $archivo->getMimeType();
                $userData['avatar_tamano'] = $archivo->getSize();
            }

            // Crear usuario
            $user = User::create($userData);

            // dd(
            //     DB::table('users')
            //         ->where('id', $user->id)
            //         ->first()
            // );

            // dd(
            //     $user->avatar !== null,
            //     strlen($user->avatar ?? ''),
            //     $user->avatar_tipo,
            //     $user->avatar_tamano
            // );

            // Asignar rol
            $rolAdmin = Role::where('slug', 'admin_general')->first();
            if ($rolAdmin) {
                $user->roles()->attach($rolAdmin->id, [
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            event(new Registered($user));
            Auth::login($user);

            return redirect()->route('dashboard')
                ->with('success', '¡Bienvenido a CandyControl, ' . $user->name . '! 🍬');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al crear la cuenta: ' . $e->getMessage()]);
        }
    }
}
