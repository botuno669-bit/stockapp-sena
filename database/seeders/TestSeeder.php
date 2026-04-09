<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\Proveedor;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Entrada;
use App\Models\Salida;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TestSeeder extends Seeder
{
    public function run()
    {
        // 1. Create User
        $user = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrador', 'password' => Hash::make('password123')]
        );

        // 2. Create Categories & Subcategories
        $cat = Categoria::firstOrCreate(['nombre' => 'Electrónica', 'descripcion' => 'Aparatos electrónicos y componentes']);
        $sub = Subcategoria::firstOrCreate(['nombre' => 'Laptops', 'categoria_id' => $cat->id]);
        $subO = Subcategoria::firstOrCreate(['nombre' => 'Celulares', 'categoria_id' => $cat->id]);

        // 3. Create Suppliers & Clients
        $prov = Proveedor::firstOrCreate(['nit' => '900123456-1'], ['nombre' => 'TecnoImport SAS', 'telefono' => '3101234567', 'ciudad' => 'Bogota']);
        $cli = Cliente::firstOrCreate(['documento' => '1020304050'], ['nombre' => 'Juan Perez', 'tipo_documento' => 'CC', 'telefono' => '3209876543']);

        // 4. Create Products
        $prod1 = Producto::firstOrCreate(['referencia' => 'LAP-001'], [
            'nombre' => 'Laptop Dell XPS 13',
            'subcategoria_id' => $sub->id,
            'stock_minimo' => 5,
            'stock_actual' => 0,
            'precio_compra' => 3000000,
            'precio_venta' => 4500000,
            'estado' => true
        ]);
        $prod2 = Producto::firstOrCreate(['referencia' => 'CEL-001'], [
            'nombre' => 'Samsung Galaxy S23',
            'subcategoria_id' => $subO->id,
            'stock_minimo' => 10,
            'stock_actual' => 0,
            'precio_compra' => 2000000,
            'precio_venta' => 3200000,
            'estado' => true
        ]);

        // 5. Create an "Entrada" (Purchase) logically using the controller logic or DB directly
        // We simulate the transaction logic to update stock
        if (Entrada::count() == 0) {
            DB::transaction(function () use ($prov, $user, $prod1, $prod2) {
                $entrada = Entrada::create([
                    'proveedor_id' => $prov->id,
                    'fecha' => now(),
                    'total' => (20 * 3000000) + (30 * 2000000),
                    'user_id' => $user->id,
                    'observaciones' => 'Compra inicial de inventario',
                ]);

                // Item 1
                $entrada->productos()->attach($prod1->id, ['cantidad' => 20, 'precio_unitario' => 3000000]);
                $prod1->increment('stock_actual', 20);
                \App\Models\Movimiento::create([
                    'producto_id' => $prod1->id, 'tipo' => 'entrada', 'cantidad' => 20,
                    'stock_antes' => 0, 'stock_despues' => 20, 'referencia_tipo' => 'entrada',
                    'referencia_id' => $entrada->id, 'user_id' => $user->id
                ]);

                // Item 2
                $entrada->productos()->attach($prod2->id, ['cantidad' => 30, 'precio_unitario' => 2000000]);
                $prod2->increment('stock_actual', 30);
                \App\Models\Movimiento::create([
                    'producto_id' => $prod2->id, 'tipo' => 'entrada', 'cantidad' => 30,
                    'stock_antes' => 0, 'stock_despues' => 30, 'referencia_tipo' => 'entrada',
                    'referencia_id' => $entrada->id, 'user_id' => $user->id
                ]);
            });
        }

        // 6. Create a "Salida" (Sale) & Factura
        if (Salida::count() == 0) {
            DB::transaction(function () use ($cli, $user, $prod1) {
                $salida = Salida::create([
                    'cliente_id' => $cli->id,
                    'fecha' => now(),
                    'total' => 2 * 4500000,
                    'user_id' => $user->id,
                    'observaciones' => 'Venta a cliente recurrente',
                ]);

                \App\Models\Factura::create([
                    'salida_id' => $salida->id,
                    'numero_factura' => 'FACT-000001',
                    'subtotal' => 9000000, 'iva' => 0, 'total' => 9000000, 'estado' => 'emitida'
                ]);

                $stockAntes = $prod1->stock_actual;
                $salida->productos()->attach($prod1->id, ['cantidad' => 2, 'precio_unitario' => 4500000]);
                $prod1->decrement('stock_actual', 2);
                \App\Models\Movimiento::create([
                    'producto_id' => $prod1->id, 'tipo' => 'salida', 'cantidad' => 2,
                    'stock_antes' => $stockAntes, 'stock_despues' => $stockAntes - 2,
                    'referencia_tipo' => 'salida', 'referencia_id' => $salida->id, 'user_id' => $user->id
                ]);
            });
        }
    }
}
