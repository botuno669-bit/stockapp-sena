<?php
namespace App\Http\Controllers;
use App\Models\{Salida, Producto, Cliente, Movimiento, Factura};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SalidaController extends Controller {
    public function index() {
        $salidas = Salida::with(['cliente','user', 'factura'])->orderByDesc('fecha')->get();
        return view('salidas.index', compact('salidas'));
    }
    public function create() {
        $clientes = Cliente::all();
        $productos = Producto::where('estado', true)->where('stock_actual', '>', 0)->get();
        return view('salidas.create', compact('clientes', 'productos'));
    }
    public function store(Request $request) {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'observaciones' => 'nullable|max:500',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);
        DB::transaction(function () use ($request) {
            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id']);
                if ($producto->stock_actual < $item['cantidad']) {
                    throw new \Exception('Stock insuficiente para: ' . $producto->nombre);
                }
            }
            $total = collect($request->productos)->sum(fn($i) => $i['cantidad'] * $i['precio']);
            $salida = Salida::create([
                'fecha' => $request->fecha,
                'cliente_id' => $request->cliente_id,
                'observaciones' => $request->observaciones,
                'total' => $total,
                'user_id' => auth()->id() ?? 1,
            ]);
            
            // Requisito: Generar Factura consecutiva
            $consecutivo = str_pad(Factura::count() + 1, 6, '0', STR_PAD_LEFT);
            $numero_factura = 'FACT-' . $consecutivo;
            Factura::create([
                'salida_id' => $salida->id,
                'numero_factura' => $numero_factura,
                'subtotal' => $total, // basic
                'iva' => 0, // could calculate here
                'total' => $total,
                'estado' => 'emitida'
            ]);

            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id']);
                $stockAntes = $producto->stock_actual;
                $salida->productos()->attach($item['id'], [
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                ]);
                $producto->decrement('stock_actual', $item['cantidad']);
                Movimiento::create([
                    'producto_id' => $producto->id,
                    'tipo' => 'salida',
                    'cantidad' => $item['cantidad'],
                    'stock_antes' => $stockAntes,
                    'stock_despues' => $stockAntes - $item['cantidad'],
                    'referencia_tipo' => 'salida',
                    'referencia_id' => $salida->id,
                    'user_id' => auth()->id() ?? 1,
                ]);
            }
        });
        return redirect()->route('salidas.index')->with('success', 'Venta registrada.');
    }
    public function show(Salida $salida) {
        $salida->load('cliente', 'user', 'productos', 'factura');
        return view('salidas.show', compact('salida'));
    }
}