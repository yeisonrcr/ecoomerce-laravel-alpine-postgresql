<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Negocio;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $negocios = Negocio::all();
            
            // --- ¡IMAGEN POR DEFECTO CORREGIDA! ---
            // La ruta en la BD debe coincidir con la ruta dentro de 'storage/app/public/'
            $defaultImage = 'menu_images/default.png';

            foreach ($negocios as $negocio) {
                $items = $this->getItemsParaNegocio($negocio->slug, $defaultImage);
                
                foreach ($items as $item) {
                    MenuItem::create(array_merge($item, ['negocio_id' => $negocio->id]));
                }
            }
        });

        $this->command->info('Tabla de Menu Items inicializada con 50 productos (10 por negocio).');
    }

    // Función de ayuda que genera los datos
    private function getItemsParaNegocio(string $slug, string $defaultImage): array
    {
        $items = [
            'app1' => [ // Panadería
                ['nombre' => 'Baguette Clásica', 'precio' => 1200, 'categoria' => 'Panes', 'descripcion' => 'Crujiente por fuera, suave por dentro.', 'imagen' => $defaultImage],
                ['nombre' => 'Croissant de Mantequilla', 'precio' => 1500, 'categoria' => 'Repostería', 'descripcion' => 'Hojaldre fresco con mantequilla pura.', 'imagen' => $defaultImage],
                ['nombre' => 'Pastel de Chocolate', 'precio' => 2500, 'categoria' => 'Pastelería', 'descripcion' => 'Queque húmedo con fudge de chocolate.', 'imagen' => $defaultImage],
                ['nombre' => 'Pan de Masa Madre', 'precio' => 2200, 'categoria' => 'Panes', 'descripcion' => 'Fermentación lenta, gran sabor.', 'imagen' => $defaultImage],
                ['nombre' => 'Galleta con chispas', 'precio' => 800, 'categoria' => 'Repostería', 'descripcion' => 'Galleta clásica.', 'imagen' => $defaultImage],
                ['nombre' => 'Cheesecake de Fresa', 'precio' => 2800, 'categoria' => 'Pastelería', 'descripcion' => 'Cremoso cheesecake con topping de fresa.', 'imagen' => $defaultImage],
                ['nombre' => 'Sándwich de Jamón y Queso', 'precio' => 3000, 'categoria' => 'Almuerzos', 'descripcion' => 'En pan baguette fresco.', 'imagen' => $defaultImage],
                ['nombre' => 'Café Negro', 'precio' => 1000, 'categoria' => 'Bebidas', 'descripcion' => 'Café chorreado de Tarrazú.', 'imagen' => $defaultImage],
                ['nombre' => 'Jugo de Naranja Natural', 'precio' => 1800, 'categoria' => 'Bebidas', 'descripcion' => 'Recién exprimido.', 'imagen' => $defaultImage],
                ['nombre' => 'Torta Chilena', 'precio' => 2600, 'categoria' => 'Pastelería', 'descripcion' => 'Capas de dulce de leche.', 'imagen' => $defaultImage],
            ],
            'app2' => [ // Pollo
                ['nombre' => 'Combo 2 Piezas', 'precio' => 3500, 'categoria' => 'Combos', 'descripcion' => '2 piezas de pollo, papas y gaseosa.', 'imagen' => $defaultImage],
                ['nombre' => 'Alitas BBQ (6u)', 'precio' => 4000, 'categoria' => 'Bocas', 'descripcion' => 'Bañadas en salsa BBQ.', 'imagen' => $defaultImage],
                ['nombre' => 'Papas Fritas Grandes', 'precio' => 1500, 'categoria' => 'Acompañamientos', 'descripcion' => 'Porción grande de papas.', 'imagen' => $defaultImage],
                ['nombre' => 'Hamburguesa Crispy', 'precio' => 3800, 'categoria' => 'Sándwiches', 'descripcion' => 'Torta de pollo crispy, lechuga y tomate.', 'imagen' => $defaultImage],
                ['nombre' => 'Ensalada César con Pollo', 'precio' => 4200, 'categoria' => 'Ensaladas', 'descripcion' => 'Pollo a la parrilla, crutones y aderezo.', 'imagen' => $defaultImage],
                ['nombre' => 'Balde 10 Piezas', 'precio' => 12000, 'categoria' => 'Combos', 'descripcion' => '10 piezas de pollo solo.', 'imagen' => $defaultImage],
                ['nombre' => 'Sándwich de Pollo Parrilla', 'precio' => 3600, 'categoria' => 'Sándwiches', 'descripcion' => 'Pechuga a la parrilla.', 'imagen' => $defaultImage],
                ['nombre' => 'Puré de Papa', 'precio' => 1000, 'categoria' => 'Acompañamientos', 'descripcion' => 'Puré cremoso.', 'imagen' => $defaultImage],
                ['nombre' => 'Gaseosa 1.5L', 'precio' => 2000, 'categoria' => 'Bebidas', 'descripcion' => 'Coca-Cola o Pepsi.', 'imagen' => $defaultImage],
                ['nombre' => 'Flan de Caramelo', 'precio' => 1300, 'categoria' => 'Postres', 'descripcion' => 'Postre de la casa.', 'imagen' => $defaultImage],
            ],
            // Repetir para app3, app4, app5
        ];

        // Añadir datos genéricos para los slugs faltantes
        $defaultItems = $items['app1']; // Usar panadería como default
        
        return $items[$slug] ?? $defaultItems;
    }
}