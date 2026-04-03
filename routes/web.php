<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceivedPaymentController;
use App\Http\Controllers\CreditNoteController;
use App\Http\Controllers\ReconciliationController;
use App\Http\Controllers\RecurringInvoiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\CancellationController;
use App\Http\Controllers\CashBoxController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryMovementController;

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- | | Your elegant, English-based URL structure pointing to internal modules. | Each route maps to its respective controller, which should return the  | corresponding view: modulos.{module}.{subfolder}.index | */

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Inventory Module
Route::group([], function () {
    Route::get('categories', [CategoryController::class, 'index'])->name('inventory.categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('inventory.categories.store');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('inventory.categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('inventory.categories.destroy');

    Route::get('warehouses', [WarehouseController::class, 'index'])->name('inventory.warehouses.index');
    Route::post('warehouses', [WarehouseController::class, 'store'])->name('inventory.warehouses.store');
    Route::put('warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('inventory.warehouses.update');
    Route::delete('warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->name('inventory.warehouses.destroy');

    Route::get('stock', [InventoryMovementController::class, 'index'])->name('inventory.stock.index');

    Route::get('inventory-adjustments', [InventoryMovementController::class, 'adjustmentsIndex'])->name('inventory.inventory-adjustments.index');
    Route::get('inventory-adjustments/create', [InventoryMovementController::class, 'createAdjustment'])->name('inventory.inventory-adjustments.create');
    Route::post('inventory-adjustments', [InventoryMovementController::class, 'storeAdjustment'])->name('inventory.inventory-adjustments.store');

    Route::get('valuation', function () {
        return view('modulos.inventory.valuation.index');
    })->name('inventory.valuation.index');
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

    Route::get('cancellations', [CancellationController::class, 'index'])->name('sales.cancellations.index');
    Route::post('cancellations', [CancellationController::class, 'store'])->name('sales.cancellations.store');
    Route::delete('cancellations/{cancellation}', [CancellationController::class, 'destroy'])->name('sales.cancellations.destroy');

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
    Route::get('purchase-invoices', [App\Http\Controllers\PurchaseInvoiceController::class, 'index'])->name('purchases.purchase-invoices.index');
    Route::get('purchase-invoices/create', [App\Http\Controllers\PurchaseInvoiceController::class, 'create'])->name('purchases.purchase-invoices.create');
    Route::post('purchase-invoices', [App\Http\Controllers\PurchaseInvoiceController::class, 'store'])->name('purchases.purchase-invoices.store');
    Route::get('purchase-invoices/{purchaseInvoice}', [App\Http\Controllers\PurchaseInvoiceController::class, 'show'])->name('purchases.purchase-invoices.show');
    Route::get('purchase-invoices/{purchaseInvoice}/edit', [App\Http\Controllers\PurchaseInvoiceController::class, 'edit'])->name('purchases.purchase-invoices.edit');
    Route::put('purchase-invoices/{purchaseInvoice}', [App\Http\Controllers\PurchaseInvoiceController::class, 'update'])->name('purchases.purchase-invoices.update');
    Route::delete('purchase-invoices/{purchaseInvoice}', [App\Http\Controllers\PurchaseInvoiceController::class, 'destroy'])->name('purchases.purchase-invoices.destroy');
    Route::get('api/purchase-invoices/pending', [App\Http\Controllers\PurchaseInvoiceController::class, 'pending'])->name('purchases.purchase-invoices.pending');

    Route::get('orders', [App\Http\Controllers\PurchaseOrderController::class, 'index'])->name('purchases.orders.index');

    Route::get('supplier-payments', [App\Http\Controllers\SupplierPaymentController::class, 'index'])->name('purchases.supplier-payments.index');
    Route::post('supplier-payments', [App\Http\Controllers\SupplierPaymentController::class, 'store'])->name('purchases.supplier-payments.store');
    Route::get('supplier-payments/{supplierPayment}', [App\Http\Controllers\SupplierPaymentController::class, 'show'])->name('purchases.supplier-payments.show');
    Route::get('supplier-payments/{supplierPayment}/edit', [App\Http\Controllers\SupplierPaymentController::class, 'edit'])->name('purchases.supplier-payments.edit');
    Route::put('supplier-payments/{supplierPayment}', [App\Http\Controllers\SupplierPaymentController::class, 'update'])->name('purchases.supplier-payments.update');
    Route::delete('supplier-payments/{supplierPayment}', [App\Http\Controllers\SupplierPaymentController::class, 'destroy'])->name('purchases.supplier-payments.destroy');
    Route::get('api/supplier-payments/invoices', [App\Http\Controllers\SupplierPaymentController::class, 'getInvoicesByContact'])->name('purchases.supplier-payments.invoices');
    Route::get('api/supplier-payments/check-contact', [App\Http\Controllers\SupplierPaymentController::class, 'checkContactInvoices'])->name('purchases.supplier-payments.check-contact');

    Route::get('register', function () {
        return view('modulos.purchases.register.index');
    }
    )->name('purchases.register.index');

        Route::get('purchase-credit-notes', [App\Http\Controllers\PurchaseCreditNoteController::class, 'index'])->name('purchases.credit-notes.index');
        Route::get('purchase-credit-notes/create', [App\Http\Controllers\PurchaseCreditNoteController::class, 'create'])->name('purchases.credit-notes.create');
        Route::post('purchase-credit-notes', [App\Http\Controllers\PurchaseCreditNoteController::class, 'store'])->name('purchases.credit-notes.store');
        Route::get('purchase-credit-notes/{purchaseCreditNote}', [App\Http\Controllers\PurchaseCreditNoteController::class, 'show'])->name('purchases.credit-notes.show');
        Route::delete('purchase-credit-notes/{purchaseCreditNote}', [App\Http\Controllers\PurchaseCreditNoteController::class, 'destroy'])->name('purchases.credit-notes.destroy');

        Route::get('purchase-recurring', [App\Http\Controllers\RecurringPaymentController::class, 'index'])->name('purchases.recurring.index');
        Route::post('purchase-recurring', [App\Http\Controllers\RecurringPaymentController::class, 'store'])->name('purchases.recurring.store');
        Route::get('purchase-recurring/{recurringPayment}/edit', [App\Http\Controllers\RecurringPaymentController::class, 'edit'])->name('purchases.recurring.edit');
        Route::put('purchase-recurring/{recurringPayment}', [App\Http\Controllers\RecurringPaymentController::class, 'update'])->name('purchases.recurring.update');
        Route::delete('purchase-recurring/{recurringPayment}', [App\Http\Controllers\RecurringPaymentController::class, 'destroy'])->name('purchases.recurring.destroy');
        Route::post('purchase-recurring/{recurringPayment}/toggle', [App\Http\Controllers\RecurringPaymentController::class, 'toggleStatus'])->name('purchases.recurring.toggle');
        Route::post('purchase-recurring/{recurringPayment}/execute', [App\Http\Controllers\RecurringPaymentController::class, 'executeNow'])->name('purchases.recurring.execute');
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
    Route::get('cash-boxes', [CashBoxController::class, 'index'])->name('finance.cash-boxes.index');
    Route::post('cash-boxes', [CashBoxController::class, 'store'])->name('finance.cash.store');

    Route::get('bank', [BankAccountController::class, 'index'])->name('finance.bank.index');
    Route::get('bank/{bankAccount}', [BankAccountController::class, 'show'])->name('finance.bank.show');
    Route::post('bank', [BankAccountController::class, 'store'])->name('finance.bank.store');
    Route::put('bank/{bankAccount}', [BankAccountController::class, 'update'])->name('finance.bank.update');
    Route::delete('bank/{bankAccount}', [BankAccountController::class, 'destroy'])->name('finance.bank.destroy');

    Route::get('income', [IncomeController::class, 'index'])->name('finance.income.index');
    Route::post('income', [IncomeController::class, 'store'])->name('finance.income.store');

    Route::get('expenses', [ExpenseController::class, 'index'])->name('finance.expenses.index');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('finance.expenses.store');

    Route::get('transfers', [TransferController::class, 'index'])->name('finance.transfers.index');
    Route::get('transfers/{transfer}/edit', [TransferController::class, 'edit'])->name('finance.transfers.edit');
    Route::put('transfers/{transfer}', [TransferController::class, 'update'])->name('finance.transfers.update');
    Route::post('transfers', [TransferController::class, 'store'])->name('finance.transfers.store');
    Route::delete('transfers/{transfer}', [TransferController::class, 'destroy'])->name('finance.transfers.destroy');

    Route::get('/reconciliation', [ReconciliationController::class, 'index'])->name('finance.reconciliation.index');
    Route::get('/reconciliation/create', [ReconciliationController::class, 'create'])->name('finance.reconciliation.create');
    Route::post('/reconciliation/store', [ReconciliationController::class, 'store'])->name('finance.reconciliation.store');
    Route::get('/reconciliation/{reconciliation}', [ReconciliationController::class, 'show'])->name('finance.reconciliation.show');
    Route::delete('/reconciliation/{reconciliation}', [ReconciliationController::class, 'destroy'])->name('finance.reconciliation.destroy');
    Route::post('/reconciliation/store-statement', [ReconciliationController::class, 'storeStatement'])->name('finance.reconciliation.store_statement');
    Route::post('/reconciliation/search-matches', [ReconciliationController::class, 'searchMatches'])->name('finance.reconciliation.search_matches');
    Route::post('/reconciliation/reconcile', [ReconciliationController::class, 'reconcile'])->name('finance.reconciliation.reconcile');
    Route::post('/reconciliation/unreconcile', [ReconciliationController::class, 'unreconcile'])->name('finance.reconciliation.unreconcile');
});

// Reports Module
Route::group([], function () {
    Route::get('reports/sales', function (\Illuminate\Http\Request $request) {
            $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', now()->format('Y-m-d'));

            $query = \App\Models\Invoice::whereBetween('issue_date', [$startDate, $endDate])->where('status', '!=', 'anulada');
            $totalSales = $query->sum('total_amount');
            $invoicesCount = $query->count();
            
            $salesNotesQuery = \App\Models\SalesNote::whereBetween('issue_date', [$startDate, $endDate])->where('status', '!=', 'anulada');
            $totalSalesNotes = $salesNotesQuery->sum('total_amount');
            $salesNotesCount = $salesNotesQuery->count();

            $totalGeneral = $totalSales + $totalSalesNotes;
            $totalDocs = $invoicesCount + $salesNotesCount;

            $topClients = \Illuminate\Support\Facades\DB::table('invoices')
                ->join('contacts', 'invoices.contact_id', '=', 'contacts.id')
                ->whereBetween('invoices.issue_date', [$startDate, $endDate])
                ->where('invoices.status', '!=', 'anulada')
                ->select('contacts.name', \Illuminate\Support\Facades\DB::raw('SUM(invoices.total_amount) as total'))
                ->groupBy('contacts.id', 'contacts.name')
                ->orderByDesc('total')
                ->limit(3)
                ->get();

            $dailySummary = \Illuminate\Support\Facades\DB::table('invoices')
                ->whereBetween('issue_date', [$startDate, $endDate])
                ->where('status', '!=', 'anulada')
                ->select('issue_date', \Illuminate\Support\Facades\DB::raw('SUM(total_amount) as total_facturas'), \Illuminate\Support\Facades\DB::raw('COUNT(*) as count_facturas'))
                ->groupBy('issue_date')
                ->orderBy('issue_date', 'desc')
                ->get();

            return view('modulos.reports.sales.index', compact('startDate', 'endDate', 'totalGeneral', 'totalDocs', 'topClients', 'dailySummary', 'totalSales', 'totalSalesNotes'));
        })->name('reports.sales.index');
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
    Route::get('settings/general', [SettingController::class, 'index'])->name('settings.general.index');
    Route::post('settings/general', [SettingController::class, 'update'])->name('settings.general.update');
        Route::get('settings/company', function () {
            return view('modulos.settings.company.index');
        }
        )->name('settings.company.index');
        Route::get('settings/users', function () {
            return view('modulos.settings.users.index');
        }
        )->name('settings.users.index');
    });
