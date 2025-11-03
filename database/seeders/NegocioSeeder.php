<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Negocio; // Asegúrate de importar el modelo
use Illuminate\Support\Facades\DB; // Para transacciones

class NegocioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usamos una transacción para asegurar que todo se cree
        DB::transaction(function () {
            
            // Datos comunes
            $metodosPago = ['efectivo', 'sinpe', 'datafono'];
            $horarioApertura = '09:00:00';
            $horarioCierre = '21:00:00';

            // 1. Panadería
            Negocio::create([
                'nombre' => 'Panadería Deliciosa',
                'slug' => 'app1',
                'logo' => 'default.png',
                'horario_apertura' => $horarioApertura,
                'horario_cierre' => $horarioCierre,
                'metodos_pago' => json_encode($metodosPago),
                'permite_delivery' => false,
                'permite_pickup' => true,
                'permite_mesa_qr' => false,
            ]);

            // 2. Pollo Frito
            Negocio::create([
                'nombre' => 'Pollo Frito El Rápido',
                'slug' => 'app2',
                'logo' => 'default.png',
                'horario_apertura' => $horarioApertura,
                'horario_cierre' => $horarioCierre,
                'metodos_pago' => json_encode($metodosPago),
                'permite_delivery' => true,
                'permite_pickup' => false,
                'permite_mesa_qr' => true,
            ]);

            // 3. Cafetería
            Negocio::create([
                'nombre' => 'Cafetería El Grano',
                'slug' => 'app3',
                'logo' => 'default.png',
                'horario_apertura' => $horarioApertura,
                'horario_cierre' => $horarioCierre,
                'metodos_pago' => json_encode($metodosPago),
                'permite_delivery' => false,
                'permite_pickup' => true,
                'permite_mesa_qr' => true,
            ]);

            // 4. Sushi
            Negocio::create([
                'nombre' => 'Sushi Express',
                'slug' => 'app4',
                'logo' => 'default.png',
                'horario_apertura' => $horarioApertura,
                'horario_cierre' => $horarioCierre,
                'metodos_pago' => json_encode($metodosPago),
                'permite_delivery' => true,
                'permite_pickup' => false,
                'permite_mesa_qr' => false,
            ]);

            // 5. Pizzería
            Negocio::create([
                'nombre' => 'Pizzería La Clásica',
                'slug' => 'app5',
                'logo' => 'default.png',
                'horario_apertura' => $horarioApertura,
                'horario_cierre' => $horarioCierre,
                'metodos_pago' => json_encode($metodosPago),
                'permite_delivery' => true,
                'permite_pickup' => true,
                'permite_mesa_qr' => true,
            ]);
        });

        $this->command->info('Tabla de Negocios inicializada con 5 negocios.');
    }
}