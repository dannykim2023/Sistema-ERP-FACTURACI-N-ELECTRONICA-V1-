<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'todos');
        $search = $request->get('search', '');

        $query = Contact::query();

        if ($type !== 'todos') {
            $query->where('type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $contacts = $query->latest()->paginate(20);

        $stats = [
            'total' => Contact::count(),
            'clientes' => Contact::where('type', 'cliente')->count(),
            'proveedores' => Contact::where('type', 'proveedor')->count(),
            'inactivos' => Contact::where('status', false)->count(),
        ];

        return view('modulos.contacts.index', compact('contacts', 'type', 'search', 'stats'));
    }

    public function show(Contact $contact)
    {
        $contact->load(['invoices.payments', 'purchaseInvoices.payments', 'quotations']);
        
        $totalDebt = 0;
        $totalPaid = 0;
        
        // Determinar qué documentos procesar según el tipo de contacto
        $documents = $contact->type === 'cliente' ? $contact->invoices : $contact->purchaseInvoices;
        
        foreach ($documents as $doc) {
            $paidForDoc = $doc->payments->sum('amount');
            $totalPaid += $paidForDoc;
            $totalDebt += ($doc->total_amount - $paidForDoc);
        }

        $cashBoxes = \App\Models\CashBox::all();
        $bankAccounts = \App\Models\BankAccount::all();

        return view('modulos.contacts.show', compact('contact', 'totalDebt', 'totalPaid', 'cashBoxes', 'bankAccounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:cliente,proveedor',
            'document_type' => 'required|in:DNI,RUC,CE,PAS',
            'document_number' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $contact = Contact::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Contacto creado correctamente',
                'contact' => $contact
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacto creado correctamente');
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'type' => 'required|in:cliente,proveedor',
            'document_type' => 'required|in:DNI,RUC,CE,PAS',
            'document_number' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $contact->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Contacto actualizado correctamente',
                'contact' => $contact
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacto actualizado correctamente');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Contacto eliminado correctamente'
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacto eliminado correctamente');
    }

    public function apiSearch(Request $request)
    {
        $type = $request->get('type', 'cliente');
        $search = $request->get('q', '');

        $contacts = Contact::where('type', $type)
            ->where('status', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($contacts);
    }
}