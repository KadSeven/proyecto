<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Factura;
use App\Models\Metodopago;

class PagoController extends Controller
{
    public function index() {
        $pagos = Pago::with(['factura', 'metodopago'])->orderByDesc('created_at')->get();
        return view('pagos.index', compact('pagos'));
    }

    public function create() {
        $facturas = Factura::where('estado', 'pendiente')->with('cliente')->get();
        $metodos  = Metodopago::where('estado', 'activo')->get();
        return view('pagos.create', compact('facturas', 'metodos'));
    }

    public function store(Request $request) {
        $request->validate([
            'factura_id'     => 'required|exists:facturas,id',
            'metodo_pago_id' => 'required|exists:metodo_pagos,id',
            'monto'          => 'required|numeric|min:0.01',
            'fecha_pago'     => 'required|date',
        ]);

        $factura = Factura::findOrFail($request->factura_id);

        // Validar que el monto no supere el saldo pendiente
        if ($request->monto > $factura->saldopendiente) {
            return back()->withErrors(['monto' => 'El monto supera el saldo pendiente ($' . $factura->saldopendiente . ')'])->withInput();
        }

        Pago::create([
            'factura_id'     => $request->factura_id,
            'metodo_pago_id' => $request->metodo_pago_id,
            'monto'          => $request->monto,
            'fecha_pago'     => $request->fecha_pago,
            'registrado_por' => auth()->user()->name,
        ]);

        // Actualizar saldo pendiente
        $factura->saldopendiente -= $request->monto;
        if ($factura->saldopendiente <= 0) {
            $factura->saldopendiente = 0;
            $factura->estado = 'pagada';
        }
        $factura->save();

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente.');
    }

    public function destroy($id)
{
    try {
        $pago = Pago::findOrFail($id);
        $pago->delete();
        return redirect()->route('pagos.index')->with('success', 'El pago fue movido a la papelera.');
    } catch (\Exception $e) {
        return redirect()->route('pagos.index')->with('error', 'No se pudo eliminar el pago.');
    }
}

    public function show($id) {
        $pago = Pago::with(['factura.cliente', 'metodopago'])->findOrFail($id);
        return view('pagos.show', compact('pago'));
    }
    public function papelera()
{
    $pagos = Pago::onlyTrashed()->with('factura.cliente')->get();
    return view('pagos.papelera', compact('pagos'));
}

public function restaurar($id)
{
    Pago::withTrashed()->findOrFail($id)->restore();
    return redirect()->route('pagos.index')->with('success', 'Pago restaurado correctamente');
}
}