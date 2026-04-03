<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');

        $query = Warehouse::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $warehouses = $query->orderBy('name')->paginate($perPage)->appends($request->query());

        $counts = [
            'total' => Warehouse::count(),
            'active' => Warehouse::where('state', 1)->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $warehouses->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => '#' . str_pad($item->id, 5, '0', STR_PAD_LEFT),
                        'name' => $item->name ?? '-',
                        'description' => $item->address ?? '-',
                        'stock' => $item->responsable ?? '-',
                        'status_badge' => ['text' => $item->state ? 'Activo' : 'Inactivo', 'color' => $item->state ? 'success' : 'danger'],
                        'edit_url' => route('inventory.warehouses.edit', $item),
                        'delete_url' => route('inventory.warehouses.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Código', 'type' => 'text', 'class' => 'font-mono text-surface-600'],
                    ['key' => 'name', 'label' => 'Nombre', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Dirección', 'type' => 'text'],
                    ['key' => 'stock', 'label' => 'Responsable', 'type' => 'text'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $warehouses->currentPage(),
                    'last_page' => $warehouses->lastPage(),
                    'per_page' => $warehouses->perPage(),
                    'total' => $warehouses->total(),
                    'from' => $warehouses->firstItem(),
                    'to' => $warehouses->lastItem(),
                ],
            ]);
        }

        return view('modulos.inventory.warehouses.index', compact('warehouses', 'counts', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'responsable' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
            'state' => 'nullable|boolean',
        ]);

        try {
            Warehouse::create([
                'name' => $validated['name'],
                'address' => $validated['address'] ?? null,
                'responsable' => $validated['responsable'] ?? null,
                'observation' => $validated['observation'] ?? null,
                'state' => $validated['state'] ?? true,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Almacén creado correctamente']);
            }

            return redirect()->route('inventory.warehouses.index')
                ->with('success', 'Almacén creado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'responsable' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
            'state' => 'nullable|boolean',
        ]);

        try {
            $warehouse->update([
                'name' => $validated['name'],
                'address' => $validated['address'] ?? null,
                'responsable' => $validated['responsable'] ?? null,
                'observation' => $validated['observation'] ?? null,
                'state' => $validated['state'] ?? true,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Almacén actualizado correctamente']);
            }

            return redirect()->route('inventory.warehouses.index')
                ->with('success', 'Almacén actualizado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(Warehouse $warehouse)
    {
        try {
            $warehouse->delete();

            return redirect()->route('inventory.warehouses.index')
                ->with('success', 'Almacén eliminado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
