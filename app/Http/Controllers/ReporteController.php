<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function inventario()
    {
        $productos = Producto::with('subcategoria.categoria')->get();
        // Calculate totals dynamically
        $totalCapitalCompra = $productos->sum(function($p) { return $p->stock_actual * $p->precio_compra; });
        $totalCapitalVenta = $productos->sum(function($p) { return $p->stock_actual * $p->precio_venta; });
        $potencialGanancia = $totalCapitalVenta - $totalCapitalCompra;

        return view('reportes.inventario', compact('productos', 'totalCapitalCompra', 'totalCapitalVenta', 'potencialGanancia'));
    }
}
