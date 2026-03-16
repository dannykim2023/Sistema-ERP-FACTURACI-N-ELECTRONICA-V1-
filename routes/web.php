<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceivedPaymentController;
use App\Http\Controllers\CreditNoteController;
use App\Http\Controllers\RecurringInvoiceController;

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- | | Your elegant, English-based URL structure pointing to internal modules. | Each route maps to its respective controller, which should return the  | corresponding view: modulos.{module}.{subfolder}.index | */

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// Inventory Module
Route::group([], function () {
        Route::get('categories', function () {
            return view('modulos.inventory.categories.index');
        }
        )->name('inventory.categories.index');
        Route::get('warehouses', function () {
            return view('modulos.inventory.warehouses.index');
        }
        )->name('inventory.warehouses.index');
        Route::get('stock', function () {
            return view('modulos.inventory.movements.index');
        }
        )->name('inventory.stock.index');
        Route::get('inventory-adjustments', function () {
            return view('modulos.inventory.adjustments.index');
        }
        )->name('inventory.inventory-adjustments.index');
        Route::get('valuation', function () {
            return view('modulos.inventory.valuation.index');
        }
        )->name('inventory.valuation.index');
    });

// Sales Module - Quotations
Route::get('quotations', [QuotationController::class, 'index'])->name('sales.quotations.index');
Route::get('quotations/create', [QuotationController::class, 'create'])->name('sales.quotations.create');
Route::post('quotations', [QuotationController::class, 'store'])->name('sales.quotations.store');
Route::get('quotations/{quotation}/edit', [QuotationController::class, 'edit'])->name('sales.quotations.edit');
Route::get('quotations/{quotation}', [QuotationController::class, 'show'])->name('sales.quotations.show');
Route::put('quotations/{quotation}', [QuotationController::class, 'update'])->name('sales.quotations.update');
Route::delete('quotations/{quotation}', [QuotationController::class, 'destroy'])->name('sales.quotations.destroy');
Route::post('quotations/{quotation}/convert', [QuotationController::class, 'convertToInvoice'])->name('sales.quotations.convert');

// Products
Route::get('products', [ProductController::class, 'index'])->name('inventory.products.index');
Route::post('products', [ProductController::class, 'store'])->name('inventory.products.store');
Route::put('products/{product}', [ProductController::class, 'update'])->name('inventory.products.update');
Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('inventory.products.destroy');
Route::get('products/search', [ProductController::class, 'apiSearch'])->name('products.search');

// Contacts Module
Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
Route::post('contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::get('contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
Route::put('contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
Route::get('contacts/search', [ContactController::class, 'apiSearch'])->name('contacts.search');

// Sales Module - Placeholders
Route::group([], function () {
    Route::get('invoices', [InvoiceController::class, 'index'])->name('sales.invoices.index');
    Route::get('invoices/create', [InvoiceController::class, 'create'])->name('sales.invoices.create');
    Route::post('invoices', [InvoiceController::class, 'store'])->name('sales.invoices.store');
    Route::get('invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('sales.invoices.edit');
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('sales.invoices.show');
    Route::put('invoices/{invoice}', [InvoiceController::class, 'update'])->name('sales.invoices.update');
    Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('sales.invoices.destroy');

    // Pagos Recibidos
    Route::get('payments', [ReceivedPaymentController::class, 'index'])->name('sales.received-payments.index');
    Route::get('payments/create', [ReceivedPaymentController::class, 'create'])->name('sales.received-payments.create');
    Route::post('payments', [ReceivedPaymentController::class, 'store'])->name('sales.received-payments.store');
    Route::get('payments/{payment}', [ReceivedPaymentController::class, 'show'])->name('sales.received-payments.show');
    Route::get('payments/{payment}/edit', [ReceivedPaymentController::class, 'edit'])->name('sales.received-payments.edit');
    Route::put('payments/{payment}', [ReceivedPaymentController::class, 'update'])->name('sales.received-payments.update');
    Route::delete('payments/{payment}', [ReceivedPaymentController::class, 'destroy'])->name('sales.received-payments.destroy');
    Route::get('payments/pending/{contact}', [ReceivedPaymentController::class, 'getPendingInvoices'])->name('sales.received-payments.pending');

    // Notas de Crédito
    Route::get('credit-notes', [CreditNoteController::class, 'index'])->name('sales.credit-notes.index');
    Route::get('credit-notes/create', [CreditNoteController::class, 'create'])->name('sales.credit-notes.create');
    Route::post('credit-notes', [CreditNoteController::class, 'store'])->name('sales.credit-notes.store');
    Route::get('credit-notes/{creditNote}', [CreditNoteController::class, 'show'])->name('sales.credit-notes.show');
    Route::delete('credit-notes/{creditNote}', [CreditNoteController::class, 'destroy'])->name('sales.credit-notes.destroy');

    // Notas de Venta
    Route::get('sales-notes', [App\Http\Controllers\SalesNoteController::class, 'index'])->name('sales.sales-notes.index');
    Route::get('sales-notes/create', [App\Http\Controllers\SalesNoteController::class, 'create'])->name('sales.sales-notes.create');
    Route::post('sales-notes', [App\Http\Controllers\SalesNoteController::class, 'store'])->name('sales.sales-notes.store');
    Route::get('sales-notes/{salesNote}', [App\Http\Controllers\SalesNoteController::class, 'show'])->name('sales.sales-notes.show');
    Route::delete('sales-notes/{salesNote}', [App\Http\Controllers\SalesNoteController::class, 'destroy'])->name('sales.sales-notes.destroy');
    Route::post('sales-notes/{salesNote}/convert', [App\Http\Controllers\SalesNoteController::class, 'convertToInvoice'])->name('sales.sales-notes.convert');

    Route::get('dispatch-guides', [App\Http\Controllers\DispatchGuideController::class, 'index'])->name('sales.dispatch-guides.index');
    Route::get('dispatch-guides/create', [App\Http\Controllers\DispatchGuideController::class, 'create'])->name('sales.dispatch-guides.create');
    Route::post('dispatch-guides', [App\Http\Controllers\DispatchGuideController::class, 'store'])->name('sales.dispatch-guides.store');
    Route::get('dispatch-guides/{dispatchGuide}', [App\Http\Controllers\DispatchGuideController::class, 'show'])->name('sales.dispatch-guides.show');
    Route::delete('dispatch-guides/{dispatchGuide}', [App\Http\Controllers\DispatchGuideController::class, 'destroy'])->name('sales.dispatch-guides.destroy');

    Route::get('cancellations', function () {
            return view('modulos.sales.cancellations.index');
        }
        )->name('sales.cancellations.index');

    Route::get('sales-recurring', [RecurringInvoiceController::class, 'index'])->name('sales.recurring.index');
    Route::get('sales-recurring/create', [RecurringInvoiceController::class, 'create'])->name('sales.recurring.create');
    Route::post('sales-recurring', [RecurringInvoiceController::class, 'store'])->name('sales.recurring.store');
    Route::get('sales-recurring/{recurringInvoice}/edit', [RecurringInvoiceController::class, 'edit'])->name('sales.recurring.edit');
    Route::put('sales-recurring/{recurringInvoice}', [RecurringInvoiceController::class, 'update'])->name('sales.recurring.update');
    Route::delete('sales-recurring/{recurringInvoice}', [RecurringInvoiceController::class, 'destroy'])->name('sales.recurring.destroy');
    Route::post('sales-recurring/{recurringInvoice}/toggle', [RecurringInvoiceController::class, 'toggleStatus'])->name('sales.recurring.toggle');

    Route::get('clients', function () {
            return view('modulos.sales.customers.index');
        }
        )->name('sales.clients.index');
});

// Purchases Module
Route::group([], function () {
    Route::get('purchase-invoices', function () {
            return view('modulos.purchases.bills.index');
        }
        )->name('purchases.purchase-invoices.index');
        Route::get('purchase-invoices/create', function () {
            return view('modulos.purchases.bills.create');
        }
        )->name('purchases.purchase-invoices.create');

        Route::get('orders', function () {
            return view('modulos.purchases.orders.index');
        }
        )->name('purchases.orders.index');

        Route::get('supplier-payments', function () {
            return view('modulos.purchases.payments.index');
        }
        )->name('purchases.supplier-payments.index');

        Route::get('register', function () {
            return view('modulos.purchases.register.index');
        }
        )->name('purchases.register.index');

        Route::get('purchase-credit-notes', function () {
            return view('modulos.purchases.credit-notes.index');
        }
        )->name('purchases.credit-notes.index');
        Route::get('purchase-credit-notes/create', function () {
            return view('modulos.purchases.credit-notes.create');
        }
        )->name('purchases.credit-notes.create');

        Route::get('purchase-recurring', function () {
            return view('modulos.purchases.recurring.index');
        }
        )->name('purchases.recurring.index');
    });

// Contacts Module
Route::group([], function () {
    Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('suppliers', function () {
            return view('modulos.contacts.suppliers.index');
        }
        )->name('contacts.suppliers.index');
});

// Finance Module
Route::group([], function () {
    Route::get('cash-boxes', function () {
            return view('modulos.finance.cash.index');
        }
        )->name('finance.cash-boxes.index');
        Route::get('bank', function () {
            return view('modulos.finance.bank.index');
        }
        )->name('finance.bank.index');
        Route::get('income', function () {
            return view('modulos.finance.income.index');
        }
        )->name('finance.income.index');
        Route::get('expenses', function () {
            return view('modulos.finance.expenses.index');
        }
        )->name('finance.expenses.index');
        Route::get('transfers', function () {
            return view('modulos.finance.transfers.index');
        }
        )->name('finance.transfers.index');
        Route::get('reconciliation', function () {
            return view('modulos.finance.reconciliation.index');
        }
        )->name('finance.reconciliation.index');
    });

// Reports Module
Route::group([], function () {
    Route::get('reports/sales', function () {
            return view('modulos.reports.sales.index');
        }
        )->name('reports.sales.index');
        Route::get('reports/inventory', function () {
            return view('modulos.reports.inventory.index');
        }
        )->name('reports.inventory.index');
        Route::get('reports/finance', function () {
            return view('modulos.reports.finance.index');
        }
        )->name('reports.finance.index');
    });

// Settings Module
Route::group([], function () {
    Route::get('settings/general', function () {
            return view('modulos.settings.general.index');
        }
        )->name('settings.general.index');
        Route::get('settings/company', function () {
            return view('modulos.settings.company.index');
        }
        )->name('settings.company.index');
        Route::get('settings/users', function () {
            return view('modulos.settings.users.index');
        }
        )->name('settings.users.index');
    });
