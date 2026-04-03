<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryMovementController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $type = $request->get('type', '');

        $query = InventoryMovement::with(['product', 'warehouse']);

        if ($search) {
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($type) {
            $query->where('type', $type);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate($perPage);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $movements->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'date' => $item->created_at->format('d/m/Y H:i'),
                        'type_badge' => ['text' => ucfirst($item->type), 'color' => $item->type === 'ingreso' ? 'success' : 'danger'],
                        'product_name' => $item->product->name,
                        'sku' => $item->product->sku,
                        'quantity_formatted' => ($item->type === 'ingreso' ? '+' : '-') . $item->quantity,
                        'reason' => $item->reason,
                        'warehouse' => $item->warehouse->name ?? 'N/A',
                    ];
                }),
                'columns' => [
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'type_badge', 'label' => 'Tipo', 'type' => 'badge'],
                    ['key' => 'product_name', 'label' => 'Producto', 'type' => 'text'],
                    ['key' => 'quantity_formatted', 'label' => 'Cantidad', 'type' => 'text', 'class' => 'text-center font-bold'],
                    ['key' => 'reason', 'label' => 'Motivo', 'type' => 'text'],
                    ['key' => 'warehouse', 'label' => 'Almacén', 'type' => 'text'],
                ],
                'meta' => [
                    'current_page' => $movements->currentPage(),
                    'last_page' => $movements->lastPage(),
                    'per_page' => $movements->perPage(),
                    'total' => $movements->total(),
                ],
            ]);
        }

        return view('modulos.inventory.movements.index', compact('movements'));
    }

    public function createAdjustment()
    {
        $products = Product::where('type', 'producto')->orderBy('name')->get();
        $warehouses = Warehouse::all();
        $nextAdjustmentNumber = 'AJ-' . str_pad((InventoryMovement::where('reason', 'like', 'Ajuste%')->count() + 1), 5, '0', STR_PAD_LEFT);
        
        return view('modulos.inventory.adjustments.create', compact('products', 'warehouses', 'nextAdjustmentNumber'));
    }

    public function storeAdjustment(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'observation' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.type' => 'required|in:ingreso,salida',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.cost' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Actualizar stock del producto
                if ($item['type'] === 'ingreso') {
                    $product->increment('stock', $item['quantity']);
                } else {
                    $product->decrement('stock', $item['quantity']);
                }

                // Registrar movimiento
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $validated['warehouse_id'],
                    'type' => $item['type'],
                    'quantity' => $item['quantity'],
                    'reason' => 'Ajuste MASIVO: ' . ($validated['observation'] ?? 'Documento de Ajuste'),
                    'created_at' => $validated['date'],
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Ajuste masivo realizado correctamente']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function adjustmentsIndex()
    {
        $products = Product::where('type', 'producto')->orderBy('name')->get();
        $warehouses = Warehouse::all();
        $movements = InventoryMovement::where('reason', 'like', 'Ajuste%')->orderBy('created_at', 'desc')->paginate(10);
        
        return view('modulos.inventory.adjustments.index', compact('products', 'warehouses', 'movements'));
    }
}
