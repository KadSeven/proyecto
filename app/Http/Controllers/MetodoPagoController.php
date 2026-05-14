<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Metodopago;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class MetodoPagoController extends Controller
{
    public function index()
    {
        $metodo_pagos = Metodopago::all();
        return view('metodo_pagos.index', compact('metodo_pagos'));
    }

    public function create()
    {
        return view('metodo_pagos.create');
    }

    public function store(Request $request)
    {
        $request->validate(['tipo' => 'required|string|max:100|unique:metodo_pagos,tipo']);
        Metodopago::create([
            'tipo'           => $request->tipo,
            'estado'         => 'activo',
            'registrado_por' => auth()->user()->name,
        ]);
        return redirect()->route('metodo_pagos.index')->with('successMsg', 'Método de pago registrado.');
    }

    public function edit($id)
    {
        $metodo = Metodopago::findOrFail($id);
        return view('metodo_pagos.edit', compact('metodo'));
    }

    public function update(Request $request, $id)
    {
        $metodo = Metodopago::findOrFail($id);
        $metodo->update($request->only(['tipo', 'estado']));
        return redirect()->route('metodo_pagos.index')->with('successMsg', 'Método actualizado.');
    }

    public function destroy(Metodopago $metodopago)
    {
        try {
            $metodopago->delete();
            return redirect()->route('metodo_pagos.index')->with('successMsg', 'El registro se eliminó exitosamente');
        } catch (QueryException $e) {
            Log::error('Error al eliminar método de pago: ' . $e->getMessage());
            return redirect()->route('metodo_pagos.index')->withErrors('El registro tiene información relacionada.');
        } catch (\Exception $e) {
            return redirect()->route('metodo_pagos.index')->withErrors('Ocurrió un error inesperado.');
        }
    }

    public function papelera()
    {
        $metodo_pagos = Metodopago::onlyTrashed()->get();
        return view('metodo_pagos.papelera', compact('metodo_pagos'));
    }

    public function restaurar($id)
    {
        $metodo = Metodopago::withTrashed()->findOrFail($id);
        $metodo->restore();
        return redirect()->route('metodo_pagos.index')->with('success', 'Método de pago restaurado.');
    }

    public function cambioestadometodopago(Request $request)
    {
        $metodo = Metodopago::find($request->id);
        if ($metodo) {
            $metodo->estado = ($request->estado == 'true' || $request->estado == 1) ? 'activo' : 'inactivo';
            $metodo->save();
            return response()->json(['success' => 'Estado actualizado']);
        }
        return response()->json(['error' => 'No encontrado'], 404);
    }
}