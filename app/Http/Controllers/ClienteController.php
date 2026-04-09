<?php
namespace App\Http\Controllers;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller {
    public function index() {
        $clientes = Cliente::withCount('salidas')->get();
        return view('clientes.index', compact('clientes'));
    }
    public function create() {
        return view('clientes.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|max:150',
            'documento' => 'required|max:20|unique:clientes',
        ]);
        Cliente::create($request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado.');
    }
    public function edit(Cliente $cliente) {
        return view('clientes.edit', compact('cliente'));
    }
    public function update(Request $request, Cliente $cliente) {
        $request->validate([
            'nombre' => 'required|max:150',
            'documento' => 'required|max:20|unique:clientes,documento,'.$cliente->id,
        ]);
        $cliente->update($request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado.');
    }
    public function destroy(Cliente $cliente) {
        if ($cliente->salidas()->count() > 0) {
            return redirect()->route('clientes.index')->with('error', 'No se puede eliminar porque tiene salidas.');
        }
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.');
    }
}