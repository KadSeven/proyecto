<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // Asegúrate de que tu modelo exista

class ProductoController extends Controller
{

    

    // Muestra el listado de productos
    public function index()
    {
        $productos = Producto::all(); // Arregla el error de variable indefinida
        return view('productos.index', compact('productos'));
    }

    // Muestra el formulario para crear un nuevo producto
    public function create()
    {
        return view('productos.create'); // Arregla el error de "Method create does not exist"
    }


    public function papelera()
{
    $productos = Producto::onlyTrashed()->get();
    return view('productos.papelera', compact('productos'));
}

public function restaurar($id)
{
    $producto = Producto::withTrashed()->findOrFail($id);
    $producto->restore();
    return redirect()->route('productos.index')->with('success', 'Producto restaurado correctamente.');
}

public function cambioestadoproducto(Request $request)
{
    $producto = Producto::find($request->id);
    $producto->estado = ($request->estado == 'true' || $request->estado == 1) ? 'activo' : 'inactivo';
    $producto->save();
    return response()->json(['success' => 'Estado cambiado correctamente']);
}
    // Guarda el producto en la base de datos
    public function store(Request $request)
{
    $request->validate([
        'nombre'       => 'required|string|max:255',
        'descripcion'  => 'nullable|string',
        'precio_venta' => 'required|numeric|min:0',
        'stock'        => 'required|integer|min:0',
        'stock_minimo' => 'required|integer|min:0',
        'estado'       => 'required|in:activo,inactivo',
    ]);

    $data = $request->only(['nombre','descripcion','precio_venta','stock','stock_minimo','estado']);
    $data['registrado_por'] = auth()->user()->name;

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    Producto::create($data);

    return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
}
    // Muestra el formulario para editar
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.edit', compact('producto'));
    }

    // Actualiza los datos
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());

        return redirect()->route('productos.index')
                         ->with('success', 'Producto actualizado.');
    }

    // Elimina el producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')
                         ->with('success', 'Producto eliminado.');
    }
}