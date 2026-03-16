<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\CashBox;
use App\Models\BankAccount;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'payable_id' => 'required|integer',
            'payable_type' => 'required|string',
            'source_id' => 'required|integer',
            'source_type' => 'required|string',
        ]);

        $payment = Payment::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pago registrado correctamente',
                'payment' => $payment
            ]);
        }

        return back()->with('success', 'Pago registrado correctamente');
    }
}
