<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\LocalService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'gestionar usuarios',
            'publicar servicios',
            'solicitar servicios',
            'calificar servicios',
            'ver historial',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'administrador']);
        $providerRole = Role::firstOrCreate(['name' => 'proveedor']);
        $requesterRole = Role::firstOrCreate(['name' => 'solicitante']);

        $adminRole->syncPermissions($permissions);
        $providerRole->syncPermissions(['publicar servicios', 'ver historial']);
        $requesterRole->syncPermissions(['solicitar servicios', 'calificar servicios', 'ver historial']);

        $categories = collect([
            ['name' => 'Clases particulares', 'description' => 'Apoyo academico y refuerzos por materia.'],
            ['name' => 'Reparaciones', 'description' => 'Servicios tecnicos para el hogar y equipos.'],
            ['name' => 'Asesorias', 'description' => 'Orientacion profesional o especializada.'],
            ['name' => 'Actividades cotidianas', 'description' => 'Ayuda comunitaria para tareas del dia a dia.'],
        ])->map(fn ($category) => Category::firstOrCreate(
            ['slug' => Str::slug($category['name'])],
            $category
        ));

        $admin = User::firstOrCreate(
            ['email' => 'admin@conectalocal.test'],
            ['name' => 'Administradora ConectaLocal', 'password' => Hash::make('password')]
        );
        $admin->assignRole($adminRole);
        $admin->profile()->firstOrCreate([], ['neighborhood' => 'Comunidad central']);

        $provider = User::firstOrCreate(
            ['email' => 'proveedor@conectalocal.test'],
            ['name' => 'Carlos Proveedor', 'password' => Hash::make('password')]
        );
        $provider->assignRole($providerRole);
        $provider->profile()->firstOrCreate([], [
            'phone' => '300 000 0000',
            'neighborhood' => 'Barrio La Esperanza',
            'bio' => 'Proveedor local con experiencia en servicios para la comunidad.',
            'skills' => 'Reparaciones basicas, clases y asesorias.',
        ]);

        $requester = User::firstOrCreate(
            ['email' => 'solicitante@conectalocal.test'],
            ['name' => 'Laura Solicitante', 'password' => Hash::make('password')]
        );
        $requester->assignRole($requesterRole);
        $requester->profile()->firstOrCreate([], ['neighborhood' => 'Barrio San Jose']);

        LocalService::firstOrCreate([
            'provider_id' => $provider->id,
            'title' => 'Refuerzo escolar de matematicas',
        ], [
            'category_id' => $categories->firstWhere('slug', 'clases-particulares')->id,
            'description' => 'Acompanamiento para estudiantes de primaria y bachillerato con ejercicios practicos.',
            'price_reference' => 'Desde $35.000 por hora',
            'status' => 'active',
        ]);

        LocalService::firstOrCreate([
            'provider_id' => $provider->id,
            'title' => 'Reparaciones menores para el hogar',
        ], [
            'category_id' => $categories->firstWhere('slug', 'reparaciones')->id,
            'description' => 'Revision de filtraciones, ajustes, instalaciones sencillas y mantenimiento preventivo.',
            'price_reference' => 'A convenir',
            'status' => 'active',
        ]);
    }
}
