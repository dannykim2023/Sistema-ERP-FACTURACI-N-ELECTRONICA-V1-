<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $category = $request->get('category', '');
        $type = $request->get('type', '');

        $query = Product::with('category');

        if ($type && in_array($type, ['producto', 'servicio'])) {
            $query->where('type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $products->map(function ($item) {
                    $isLowStock = $item->stock !== null && $item->stock <= ($item->min_stock ?? 0);
                    $stockColor = $isLowStock ? 'danger' : ($item->stock === 0 ? 'warning' : 'success');
                    return [
                        'id' => $item->id,
                        'number' => $item->sku ?? '-',
                        'name' => $item->name,
                        'category' => $item->category?->name ?? '-',
                        'category_id' => $item->category_id,
                        'sale_price' => 'S/ ' . number_format($item->sale_price ?? 0, 2),
                        'igv' => $item->igv ?? 18.00,
                        'stock' => $item->stock ?? '-',
                        'type_badge' => ['text' => $item->type === 'servicio' ? 'Servicio' : 'Producto', 'color' => $item->type === 'servicio' ? 'info' : 'default'],
                        'stock_badge' => ['text' => $item->stock ?? '-', 'color' => $stockColor],
                        'view_url' => null,
                        'edit_url' => route('inventory.products.edit', $item),
                        'delete_url' => route('inventory.products.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'SKU', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'name', 'label' => 'Producto', 'type' => 'text'],
                    ['key' => 'sale_price', 'label' => 'Precio', 'type' => 'text', 'class' => 'text-right'],
                    ['key' => 'stock', 'label' => 'Stock', 'type' => 'badge'],
                    ['key' => 'type_badge', 'label' => 'Tipo', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem(),
                ],
            ]);
        }

        $categories = Category::where('state', 1)->orderBy('name')->get();
        $warehouses = \App\Models\Warehouse::orderBy('name')->get();
 
        $stats = [
            'todos' => Product::count(),
            'producto' => Product::where('type', 'producto')->count(),
            'servicio' => Product::where('type', 'servicio')->count(),
        ];

        return view('modulos.inventory.products.index', compact('products', 'search', 'type', 'categories', 'warehouses', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products',
            'type' => 'required|string|in:producto,servicio',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'igv' => 'nullable|numeric|min:0|max:100',
            'stock' => 'nullable|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'unit_type' => 'required|string|max:20',
            'category_id' => 'nullable|exists:categories,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
        ]);

        $product = Product::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto creado correctamente',
                'product' => $product
            ]);
        }

        return redirect()->route('inventory.products.index')->with('success', 'Producto creado correctamente');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'igv' => 'nullable|numeric|min:0|max:100',
            'stock' => 'nullable|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit_type' => 'required|string|max:20',
            'category_id' => 'nullable|exists:categories,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'type' => 'required|string|in:producto,servicio',
        ]);

        $product->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
                'product' => $product
            ]);
        }

        return redirect()->route('inventory.products.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('inventory.products.index')->with('success', 'Producto eliminado correctamente');
    }

    public function apiSearch(Request $request)
    {
        $search = $request->get('q', '');

        $products = Product::where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })
            ->where(function($q) {
                $q->where('type', 'servicio')
                  ->orWhere('stock', '>', 0);
            })
            ->limit(10)
            ->get();

        return response()->json($products);
    }
}