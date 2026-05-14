<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Detallefactura;
use App\Models\Metodopago;
use App\Models\Pago;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $metodos   = Metodopago::factory()->count(3)->create();
        $productos = Producto::factory()->count(20)->create();
        $clientes  = Cliente::factory()->count(10)->create();

        $clientes->each(function ($cliente) use ($productos, $metodos) {

            Factura::factory()->count(rand(1, 3))->create([
                'cliente_id' => $cliente->id,
            ])->each(function ($factura) use ($productos, $metodos) {

                $totalFactura = 0;

                for ($i = 0; $i < rand(1, 5); $i++) {
                    $producto = $productos->random();
                    $cantidad = rand(1, 3);
                    $subtotal = $producto->precio_venta * $cantidad;

                    Detallefactura::create([
                        'factura_id'     => $factura->id,
                        'producto_id'    => $producto->id,
                        'cantidad'       => $cantidad,
                        'subtotal'       => $subtotal,
                        'registrado_por' => 'Admin Sistema',
                    ]);

                    $totalFactura += $subtotal;
                }

                $saldoRestante = $totalFactura;

                $factura->total          = $totalFactura;
                $factura->tipopago       = 'credito';
                $factura->estado         = 'pendiente';
                $factura->registrado_por = 'Admin Sistema';
                $factura->fecha          = now();
                $factura->saldopendiente = $totalFactura;
                $factura->save();

                $numeroDePagos = rand(1, 2);
                $saldo = $totalFactura;

                for ($j = 0; $j < $numeroDePagos; $j++) {
                    $monto = ($j == $numeroDePagos - 1)
                        ? $saldo
                        : rand(1, (int)($saldo / 2));

                    Pago::create([
                        'factura_id'     => $factura->id,
                        'metodo_pago_id' => $metodos->random()->id,
                        'monto'          => $monto,
                        'fecha_pago'     => now()->subDays(rand(0, 30)),
                        'registrado_por' => 'Admin Sistema',
                    ]);

                    $saldoRestante -= $monto;
                }

                $factura->saldopendiente = max(0, $saldoRestante);
                $factura->estado         = ($saldoRestante <= 0) ? 'pagada' : 'pendiente';
                $factura->save();
            });
        });
    }
}