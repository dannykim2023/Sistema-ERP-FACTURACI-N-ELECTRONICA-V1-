<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $category = $request->get('category', '');

        $query = Product::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->paginate(15);

        return view('modulos.inventory.products.index', compact('products', 'search'));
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
            'stock' => 'nullable|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'unit_type' => 'required|string|max:20',
        ]);

        $product = Product::create($validated);

        if ($request->expectsJson()) {
            return response()->json($product);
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
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit_type' => 'required|string|max:20',
        ]);

        $product->update($validated);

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