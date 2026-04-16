<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Perro Golden Retriever',
                'descripcion' => 'Hermoso cachorro Golden Retriever de 3 meses. Muy sociable y leal. Perfecto para familias.',
                'precio' => 1500.00,
                'imagen' => 'golden-retriever.jpg',
                'stock' => 3,
            ],
            [
                'nombre' => 'Gato Persa',
                'descripcion' => 'Elegante gato Persa con pelaje largo y sedoso. Tranquilo y cariñoso. Ideal para casa.',
                'precio' => 800.00,
                'imagen' => 'gato-persa.jpg',
                'stock' => 5,
            ],
            [
                'nombre' => 'Conejo Angora',
                'descripcion' => 'Adorable conejo Angora con pelaje blanco y suave. Dócil y fácil de cuidar.',
                'precio' => 350.00,
                'imagen' => 'conejo-angora.jpg',
                'stock' => 8,
            ],
            [
                'nombre' => 'Pajaro Loro Amazonas',
                'descripcion' => 'Loro inteligente y colorido. Excelente para aprender a hablar. Larga vida útil.',
                'precio' => 950.00,
                'imagen' => 'loro-amazonas.jpg',
                'stock' => 2,
            ],
            [
                'nombre' => 'Hámster Sirio',
                'descripcion' => 'Pequeño y adorable hámster Sirio. Perfecto como mascota para niños. Bajo mantenimiento.',
                'precio' => 120.00,
                'imagen' => 'hamster-sirio.jpg',
                'stock' => 10,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
