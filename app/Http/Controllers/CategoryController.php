<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');

        $query = Category::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('name')->paginate($perPage)->appends($request->query());

        $counts = [
            'total' => Category::count(),
            'active' => Category::where('state', 1)->count(),
            'inactive' => Category::where('state', 0)->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $categories->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name ?? '-',
                        'description' => $item->description ?? '-',
                        'status_badge' => ['text' => $item->state ? 'Activo' : 'Inactivo', 'color' => $item->state ? 'success' : 'danger'],
                        'edit_url' => route('inventory.categories.edit', $item),
                        'delete_url' => route('inventory.categories.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'name', 'label' => 'Nombre', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Descripción', 'type' => 'text'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'from' => $categories->firstItem(),
                    'to' => $categories->lastItem(),
                ],
            ]);
        }

        return view('modulos.inventory.categories.index', compact('categories', 'counts', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'state' => 'nullable|boolean',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'state' => $validated['state'] ?? true,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría creada correctamente', 'category' => $category]);
        }

        return redirect()->route('inventory.categories.index')->with('success', 'Categoría creada correctamente');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'state' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'state' => $validated['state'] ?? true,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría actualizada correctamente', 'category' => $category]);
        }

        return redirect()->route('inventory.categories.index')->with('success', 'Categoría actualizada correctamente');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría eliminada correctamente']);
        }

        return redirect()->route('inventory.categories.index')->with('success', 'Categoría eliminada correctamente');
    }
}
