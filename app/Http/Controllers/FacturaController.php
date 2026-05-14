<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Detallefactura;
use App\Models\Metodopago;
use App\Models\Pago;

class FacturaController extends Controller
{
    public function index() {
        $facturas = Factura::with('cliente')->orderByDesc('created_at')->get();
        return view('facturas.index', compact('facturas'));
    }
    public function create() {
        $clientes  = Cliente::where('estado','activo')->get();
        $productos = Producto::where('estado','activo')->get();
        $metodos   = Metodopago::where('estado','activo')->get();
        return view('facturas.create', compact('clientes','productos','metodos'));
    }
    public function store(Request $request) {
        $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'tipopago'    => 'required|in:contado,credito',
            'productos'   => 'required|array|min:1',
        ]);

        $total = 0;
        $detalles = [];
        foreach ($request->productos as $item) {
            $producto = Producto::findOrFail($item['id']);
            $subtotal = $producto->precio_venta * $item['cantidad'];
            $total += $subtotal;
            $detalles[] = ['producto_id'=>$item['id'], 'cantidad'=>$item['cantidad'], 'subtotal'=>$subtotal];
        }

        $factura = Factura::create([
            'fecha'         => now(),
            'cliente_id'    => $request->cliente_id,
            'total'         => $total,
            'tipopago'      => $request->tipopago,
            'saldopendiente'=> $request->tipopago === 'credito' ? $total : 0,
            'estado'        => $request->tipopago === 'contado' ? 'pagada' : 'pendiente',
            'registrado_por'=> auth()->user()->name,
        ]);

        foreach ($detalles as $d) {
            $d['factura_id'] = $factura->id;
            $d['registrado_por'] = auth()->user()->name;
            Detallefactura::create($d);
            // Reducir stock
            Producto::find($d['producto_id'])->decrement('stock', $d['cantidad']);
        }

        return redirect()->route('facturas.show', $factura)->with('success', 'Factura creada.');
    }
    public function show($id) {
        $factura = Factura::with(['cliente','detallefacturas.producto','pagos'])->findOrFail($id);
        return view('facturas.show', compact('factura'));
    }
    public function papelera()
{
    $facturas = Factura::onlyTrashed()->get();
    return view('facturas.papelera', compact('facturas'));
}

public function restaurar($id)
{
    Factura::withTrashed()->findOrFail($id)->restore();
    return redirect()->route('facturas.index')->with('success', 'Factura restaurada con éxito');
}

public function cambioestadofactura(Request $request)
{
    $factura = Factura::find($request->id);
    if ($factura) {
        $factura->estado = ($request->estado == 'true' || $request->estado == 1) ? 'pagada' : 'pendiente';
        $factura->save();
        return response()->json(['success' => 'Estado de factura actualizado']);
    }
    return response()->json(['error' => 'Factura no encontrada'], 404);
}
}