<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\SalesNote;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesNoteController extends Controller
{
    public function index()
    {
        $salesNotes = SalesNote::with('contact')->orderBy('issue_date', 'desc')->paginate(10);
        return view('modulos.sales.sales-notes.index', compact('salesNotes'));
    }

    public function create()
    {
        $lastNote = SalesNote::orderBy('id', 'desc')->first();
        $nextNumber = $lastNote ? str_pad($lastNote->id + 1, 8, '0', STR_PAD_LEFT) : '00000001';

        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('modulos.sales.sales-notes.create', compact('nextNumber', 'contacts', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'date' => 'required|date',
            'number' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payments' => 'nullable|array',
            'payments.*.amount' => 'required_with:payments|numeric|min:0.01',
            'payments.*.method' => 'required_with:payments|string',
        ]);

        $fullNumber = $validated['number'];
        $parts = explode('-', $fullNumber);
        $series = $parts[0] ?? 'NV';
        $number = !empty($parts[1]) ? $parts[1] : str_pad((SalesNote::max('id') ?? 0) + 1, 8, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $salesNote = SalesNote::create([
                'contact_id' => $request->contact_id,
                'series' => $series,
                'number' => $number,
                'issue_date' => $request->date,
                'status' => 'emitida',
                'subtotal' => $request->subtotal,
                'tax_amount' => $request->total_igv ?? 0,
                'discount_amount' => 0,
                'total_amount' => $request->total_amount,
                'notes' => $request->notes,
            ]);

            if ($request->has('payments') && is_array($request->payments)) {
                foreach ($request->payments as $payment) {
                    $salesNote->payments()->create([
                        'contact_id' => $request->contact_id,
                        'amount' => $payment['amount'],
                        'payment_date' => $request->date,
                        'payment_method' => $payment['method'],
                        'reference' => $payment['reference'] ?? null,
                    ]);
                }
            }

            foreach ($request->items as $item) {
                // If the product is linked, we decrease the stock
                if (!empty($item['product_id'])) {
                    $product = Product::find($item['product_id']);
                    if ($product && $product->stock >= $item['quantity']) {
                        $product->decrement('stock', $item['quantity']);
                    } else if ($product) {
                        throw new \Exception("Stock insuficiente para el producto: " . $product->name);
                    }
                }

                $salesNote->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => 0,
                    'tax_amount' => 0,
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();
            
            if ($request->wantsJson()) {
                session()->flash('success', 'Nota de venta creada correctamente y stock rebajado.');
                return response()->json([
                    'success' => true,
                    'redirect' => route('sales.sales-notes.index')
                ]);
            }

            return redirect()->route('sales.sales-notes.index')->with('success', 'Nota de venta creada correctamente y stock rebajado');

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', 'Error al crear la nota de venta: ' . $e->getMessage());
        }
    }

    public function show(SalesNote $salesNote)
    {
        $salesNote->load(['contact', 'items', 'invoice']);
        return view('modulos.sales.sales-notes.show', compact('salesNote'));
    }

    public function destroy(SalesNote $salesNote)
    {
        try {
            DB::beginTransaction();
            // Revertir el stock
            foreach ($salesNote->items as $item) {
                if ($item->product_id) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }
            $salesNote->delete();
            DB::commit();

            return redirect()->route('sales.sales-notes.index')->with('success', 'Nota de venta eliminada y stock revertido correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar la nota de venta: ' . $e->getMessage());
        }
    }

    public function convertToInvoice(SalesNote $salesNote)
    {
        // Redirige a la creación de factura con los datos de la nota precargados
        return redirect()->route('sales.invoices.create', ['sales_note_id' => $salesNote->id]);
    }
}
