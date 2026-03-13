<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::prefix('sales')->name('sales.')->group(function () {
    Route::get('/invoices', function () {
            return view('modulos.sales.invoices.index');
        }
        )->name('invoices.index');

        Route::get('/invoices/create', function () {
            return view('modulos.sales.invoices.create');
        }
        )->name('invoices.create');

        Route::get('/clients', function () {
            return view('modulos.sales.customers.index');
        }
        )->name('clients.index');

        Route::get('/quotes', function () {
            return view('modulos.sales.quotes.index');
        }
        )->name('quotes.index');

        Route::get('/quotes/create', function () {
            return view('modulos.sales.quotes.create');
        }
        )->name('quotes.create');

        Route::get('/payments', function () {
            return view('modulos.sales.payments.index');
        }
        )->name('payments.index');

        Route::get('/credit-notes', function () {
            return view('modulos.sales.credit-notes.index');
        }
        )->name('credit-notes.index');

        Route::get('/credit-notes/create', function () {
            return view('modulos.sales.credit-notes.create');
        }
        )->name('credit-notes.create');

        Route::get('/credit-notes/{id}/edit', function ($id) {
            return view('modulos.sales.credit-notes.edit', ['id' => $id]);
        }
        )->name('credit-notes.edit');

        Route::get('/credit-notes/{id}', function ($id) {
            return view('modulos.sales.credit-notes.show', ['id' => $id]);
        }
        )->name('credit-notes.show');

        Route::get('/dispatch-guides', function () {
            return view('modulos.sales.dispatch-guides.index');
        }
        )->name('dispatch-guides.index');

        Route::get('/dispatch-guides/create', function () {
            return view('modulos.sales.dispatch-guides.create');
        }
        )->name('dispatch-guides.create');

        Route::get('/dispatch-guides/{id}/edit', function ($id) {
            return view('modulos.sales.dispatch-guides.edit', ['id' => $id]);
        }
        )->name('dispatch-guides.edit');

        Route::get('/dispatch-guides/{id}', function ($id) {
            return view('modulos.sales.dispatch-guides.show', ['id' => $id]);
        }
        )->name('dispatch-guides.show');

        Route::get('/cancellations', function () {
            return view('modulos.sales.cancellations.index');
        }
        )->name('cancellations.index');

        Route::get('/sales-notes', function () {
            return view('modulos.sales.sales-notes.index');
        }
        )->name('sales-notes.index');

        Route::get('/sales-notes/create', function () {
            return view('modulos.sales.sales-notes.create');
        }
        )->name('sales-notes.create');

        Route::get('/recurring', function () {
            return view('modulos.sales.recurring.index');
        }
        )->name('recurring.index');

        Route::get('/recurring/create', function () {
            return view('modulos.sales.recurring.create');
        }
        )->name('recurring.create');

        Route::get('/recurring/edit/{id}', function ($id) {
            return view('modulos.sales.recurring.edit');
        }
        )->name('recurring.edit');
    });

    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/bills', function () {
            return view('modulos.purchases.bills.index');
        }
        )->name('bills.index');

        Route::get('/bills/create', function () {
            return view('modulos.purchases.bills.create');
        }
        )->name('bills.create');

        Route::get('/orders', function () {
            return view('modulos.purchases.orders.index');
        }
        )->name('orders.index');

        Route::get('/payments', function () {
            return view('modulos.purchases.payments.index');
        }
        )->name('payments.index');

        Route::get('/register', function () {
            return view('modulos.purchases.register.index');
        }
        )->name('register.index');

        Route::get('/credit-notes', function () {
            return view('modulos.purchases.credit-notes.index');
        }
        )->name('credit-notes.index');

        Route::get('/credit-notes/create', function () {
            return view('modulos.purchases.credit-notes.create');
        }
        )->name('credit-notes.create');

        Route::get('/recurring', function () {
            return view('modulos.purchases.recurring.index');
        }
        )->name('recurring.index');
    });

Route::prefix('contacts')->name('contacts.')->group(function () {
    Route::get('/', function () {
            return view('modulos.contacts.index');
        }
        )->name('index');

        Route::get('/suppliers', function () {
            return view('modulos.contacts.suppliers.index');
        }
        )->name('suppliers.index');
    });

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/products', function () {
            return view('modulos.inventory.products.index');
        }
        )->name('products.index');

        Route::get('/categories', function () {
            return view('modulos.inventory.categories.index');
        }
        )->name('categories.index');

        Route::get('/warehouses', function () {
            return view('modulos.inventory.warehouses.index');
        }
        )->name('warehouses.index');

        Route::get('/movements', function () {
            return view('modulos.inventory.movements.index');
        }
        )->name('movements.index');

        Route::get('/adjustments', function () {
            return view('modulos.inventory.adjustments.index');
        }
        )->name('adjustments.index');

        Route::get('/valuation', function () {
            return view('modulos.inventory.valuation.index');
        }
        )->name('valuation.index');
    });

Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('/cash', function () {
            return view('modulos.finance.cash.index');
        }
        )->name('cash.index');

        Route::get('/bank', function () {
            return view('modulos.finance.bank.index');
        }
        )->name('bank.index');

        Route::get('/income', function () {
            return view('modulos.finance.income.index');
        }
        )->name('income.index');

        Route::get('/expenses', function () {
            return view('modulos.finance.expenses.index');
        }
        )->name('expenses.index');

        Route::get('/transfers', function () {
            return view('modulos.finance.transfers.index');
        }
        )->name('transfers.index');

        Route::get('/reconciliation', function () {
            return view('modulos.finance.reconciliation.index');
        }
        )->name('reconciliation.index');
    });

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/sales', function () {
            return view('modulos.reports.sales.index');
        }
        )->name('sales.index');

        Route::get('/inventory', function () {
            return view('modulos.reports.inventory.index');
        }
        )->name('inventory.index');

        Route::get('/finance', function () {
            return view('modulos.reports.finance.index');
        }
        )->name('finance.index');
    });

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/general', function () {
            return view('modulos.settings.general.index');
        }
        )->name('general.index');

        Route::get('/company', function () {
            return view('modulos.settings.company.index');
        }
        )->name('company.index');

        Route::get('/users', function () {
            return view('modulos.settings.users.index');
        }
        )->name('users.index');
    });
