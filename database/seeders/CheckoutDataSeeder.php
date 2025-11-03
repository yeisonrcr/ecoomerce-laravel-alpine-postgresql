<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CheckoutData;
use Illuminate\Support\Facades\DB;

class CheckoutDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $defaultLat = 9.934739;
            $defaultLong = -84.087502;

            $user1 = User::where('usuario', 'test1@test.com')->first();
            if ($user1) {
                CheckoutData::create([
                    'user_id' => $user1->id,
                    'telefono' => '88880001',
                    'ultima_ubicacion_lat' => $defaultLat,
                    'ultima_ubicacion_long' => $defaultLong,
                ]);
            }

            $user2 = User::where('usuario', 'test2@test.com')->first();
            if ($user2) {
                CheckoutData::create([
                    'user_id' => $user2->id,
                    'telefono' => '88880002',
                    'ultima_ubicacion_lat' => $defaultLat,
                    'ultima_ubicacion_long' => $defaultLong,
                ]);
            }

            $user3 = User::where('usuario', 'test3@test.com')->first();
            if ($user3) {
                CheckoutData::create([
                    'user_id' => $user3->id,
                    'telefono' => '88880003',
                    'ultima_ubicacion_lat' => $defaultLat,
                    'ultima_ubicacion_long' => $defaultLong,
                ]);
            }

            $admin = User::where('usuario', 'admin@admin.com')->first();
            if ($admin) {
                CheckoutData::create([
                    'user_id' => $admin->id,
                    'telefono' => '88880004',
                ]);
            }

            $negocio = User::where('usuario', 'negocio@test.com')->first();
            if ($negocio) {
                CheckoutData::create([
                    'user_id' => $negocio->id,
                    'telefono' => '88880005',
                ]);
            }

            $admin_tienda = User::where('usuario', 'admin_tienda@test.com')->first();
            if ($admin_tienda) {
                CheckoutData::create([
                    'user_id' => $admin_tienda->id,
                    'telefono' => '88880006',
                ]);
            }
        });
        
        $this->command->info('Tabla de CheckoutData inicializada para los usuarios de prueba.');
    }
}