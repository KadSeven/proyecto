<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{
    public function index() {
        $clientes = Cliente::orderBy('nombre')->get();
        return view('clientes.index', compact('clientes'));
    }
    public function create() {
        return view('clientes.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'documento' => 'required|string|unique:clientes',
            'telefono'  => 'nullable|string',
            'correo'    => 'nullable|email',
            'direccion' => 'nullable|string',
        ]);
        $data = $request->only(['nombre','documento','telefono','correo','direccion']);
        $data['estado'] = 'activo';
        $data['registrado_por'] = auth()->user()->name;
        Cliente::create($data);
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado.');
    }
    public function edit($id) {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }
    public function update(Request $request, $id) {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->only(['nombre','telefono','correo','direccion','estado']));
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado.');
    }
    public function destroy($id)
{
    try {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('clientes.index')->with('successMsg', 'El registro se eliminó exitosamente');
    } catch (QueryException $e) {
        Log::error('Error al eliminar cliente: ' . $e->getMessage());
        return redirect()->route('clientes.index')->withErrors('El registro tiene información relacionada.');
    } catch (\Exception $e) {
        Log::error('Error inesperado: ' . $e->getMessage());
        return redirect()->route('clientes.index')->withErrors('Ocurrió un error inesperado.');
    }
}
    public function papelera()
{
    $clientes = Cliente::onlyTrashed()->get();
    return view('clientes.papelera', compact('clientes'));
}

public function restaurar($id)
{
    $cliente = Cliente::withTrashed()->findOrFail($id);
    $cliente->restore();
    return redirect()->route('clientes.index')->with('success', 'Cliente restaurado correctamente.');
}

public function cambioestadocliente(Request $request)
{
    $cliente = Cliente::find($request->id);
    $cliente->estado = ($request->estado == 'true' || $request->estado == 1) ? 'activo' : 'inactivo';
    $cliente->save();
    return response()->json(['success' => 'Estado actualizado correctamente', 'nuevo_estado' => $cliente->estado]);
}
}