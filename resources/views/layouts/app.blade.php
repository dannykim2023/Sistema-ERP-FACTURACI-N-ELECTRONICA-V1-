<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERP') — Sistema de Gestión</title>
    <meta name="description"
        content="Sistema ERP moderno para gestión empresarial. Facturación, inventario, ventas y más.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body x-cloak class="bg-surface-50 font-sans text-surface-800 antialiased" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">

        {{-- ==================== SIDEBAR ==================== --}}
        <aside class="hidden lg:flex flex-col bg-surface-900 text-white sidebar-transition fixed inset-y-0 left-0 z-30"
            :class="sidebarOpen ? 'w-64' : 'w-20'">
            {{-- Logo --}}
            <div class="flex items-center h-16 px-4 border-b border-surface-700/50">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="flex-shrink-0 w-9 h-9 bg-primary-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight whitespace-nowrap" x-show="sidebarOpen"
                        x-transition>ERP System</span>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                {{-- Inicio --}}
                <x-sidebar-item icon="home" label="Inicio" route="dashboard" />

                {{-- Sales (Ingresos) --}}
                <x-sidebar-section label="Ventas" :open="true">
                    <x-sidebar-item icon="document-duplicate" label="Cotizaciones" route="sales.quotations.index" />
                    <x-sidebar-item icon="receipt" label="Comprobantes" route="sales.invoices.index" />
                    <x-sidebar-item icon="banknotes" label="Pagos recibidos" route="sales.received-payments.index" />
                    <x-sidebar-item icon="arrow-path" label="Facturas recurrentes" route="sales.recurring.index" />
                    <x-sidebar-item icon="arrow-up-tray" label="Notas de crédito" route="sales.credit-notes.index" />
                    <x-sidebar-item icon="truck" label="Guías de remisión" route="sales.dispatch-guides.index" />
                    <x-sidebar-item icon="megaphone" label="Comunicaciones de baja" route="sales.cancellations.index" />
                    <x-sidebar-item icon="shopping-bag" label="Notas de venta" route="sales.sales-notes.index" />
                </x-sidebar-section>

                {{-- Purchases (Gastos) --}}
                <x-sidebar-section label="Compras" :open="true">
                    <x-sidebar-item icon="shopping-cart" label="Facturas de compra"
                        route="purchases.purchase-invoices.index" />
                    <x-sidebar-item icon="credit-card" label="Pagos a proveedores"
                        route="purchases.supplier-payments.index" />
                    <x-sidebar-item icon="arrow-path" label="Pagos recurrentes" route="purchases.recurring.index" />
                    <x-sidebar-item icon="arrow-up-tray" label="Notas de crédito"
                        route="purchases.credit-notes.index" />
                </x-sidebar-section>

                {{-- Contactos --}}
                <x-sidebar-item icon="users" label="Contactos" route="contacts.index" />

                {{-- Inventario --}}
                <x-sidebar-section label="Inventario" :open="true">
                    <x-sidebar-item icon="cube" label="Productos" route="inventory.products.index" />
                    <x-sidebar-item icon="tag" label="Categorías" route="inventory.categories.index" />
                    <x-sidebar-item icon="building-storefront" label="Almacenes" route="inventory.warehouses.index" />
                    <x-sidebar-item icon="arrows-right-left" label="Movimientos" route="inventory.stock.index" />
                    <x-sidebar-item icon="adjustments" label="Ajustes de inventario"
                        route="inventory.inventory-adjustments.index" />
                    <x-sidebar-item icon="currency-dollar" label="Valor de inventario"
                        route="inventory.valuation.index" />
                </x-sidebar-section>

                {{-- Bancos y Caja --}}
                <x-sidebar-section label="Bancos y Caja" :open="true">
                    <x-sidebar-item icon="building-library" label="Cuentas bancarias" route="finance.bank.index" />
                    <x-sidebar-item icon="banknotes" label="Caja" route="finance.cash-boxes.index" />
                    <x-sidebar-item icon="arrow-right-left" label="Transferencias" route="finance.transfers.index" />
                    <x-sidebar-item icon="scale" label="Conciliación bancaria"
                        route="finance.reconciliation.index" />
                </x-sidebar-section>

                {{-- Reportes --}}
                <x-sidebar-item icon="chart-bar" label="Reportes" route="reports.sales.index" />

                {{-- Configuración --}}
                <x-sidebar-item icon="cog-6-tooth" label="Configuración" route="settings.general.index" />
            </nav>

            {{-- Toggle sidebar --}}
            <button @click="sidebarOpen = !sidebarOpen"
                class="flex items-center justify-center h-12 border-t border-surface-700/50 hover:bg-surface-800 transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-surface-400 transition-transform" :class="sidebarOpen ? '' : 'rotate-180'"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
            </button>
        </aside>

        {{-- Mobile sidebar overlay --}}
        <div class="lg:hidden fixed inset-0 z-40 bg-black/50 transition-opacity" x-show="mobileSidebarOpen"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            @click="mobileSidebarOpen = false"></div>

        {{-- Mobile sidebar --}}
        <aside
            class="lg:hidden fixed inset-y-0 left-0 z-50 w-64 bg-surface-900 text-white transform transition-transform duration-300"
            :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex items-center justify-between h-16 px-4 border-b border-surface-700/50">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-primary-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">ERP System</span>
                </div>
                <button @click="mobileSidebarOpen = false" class="p-1 rounded-lg hover:bg-surface-800 cursor-pointer">
                    <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1" x-data="{ sidebarOpen: true }">
                <x-sidebar-item icon="home" label="Inicio" route="dashboard" />
                <x-sidebar-section label="Ventas" :open="true">
                    <x-sidebar-item icon="document-duplicate" label="Cotizaciones" route="sales.quotations.index" />
                    <x-sidebar-item icon="receipt" label="Comprobantes" route="sales.invoices.index" />
                    <x-sidebar-item icon="banknotes" label="Pagos recibidos" route="sales.received-payments.index" />
                    <x-sidebar-item icon="arrow-path" label="Facturas recurrentes" route="sales.recurring.index" />
                    <x-sidebar-item icon="arrow-up-tray" label="Notas de crédito" route="sales.credit-notes.index" />
                    <x-sidebar-item icon="truck" label="Guías de remisión" route="sales.dispatch-guides.index" />
                    <x-sidebar-item icon="megaphone" label="Comunicaciones de baja"
                        route="sales.cancellations.index" />
                    <x-sidebar-item icon="shopping-bag" label="Notas de venta" route="sales.sales-notes.index" />
                </x-sidebar-section>
                <x-sidebar-section label="Compras" :open="true">
                    <x-sidebar-item icon="shopping-cart" label="Facturas de compra"
                        route="purchases.purchase-invoices.index" />
                    <x-sidebar-item icon="credit-card" label="Pagos a proveedores"
                        route="purchases.supplier-payments.index" />
                    <x-sidebar-item icon="arrow-path" label="Pagos recurrentes" route="purchases.recurring.index" />
                    <x-sidebar-item icon="arrow-up-tray" label="Notas de crédito"
                        route="purchases.credit-notes.index" />
                </x-sidebar-section>
                <x-sidebar-item icon="users" label="Contactos" route="contacts.index" />
                <x-sidebar-section label="Inventario" :open="true">
                    <x-sidebar-item icon="cube" label="Productos" route="inventory.products.index" />
                    <x-sidebar-item icon="tag" label="Categorías" route="inventory.categories.index" />
                    <x-sidebar-item icon="building-storefront" label="Almacenes"
                        route="inventory.warehouses.index" />
                    <x-sidebar-item icon="arrows-right-left" label="Movimientos" route="inventory.stock.index" />
                    <x-sidebar-item icon="adjustments" label="Ajustes de inventario"
                        route="inventory.inventory-adjustments.index" />
                    <x-sidebar-item icon="currency-dollar" label="Valor de inventario"
                        route="inventory.valuation.index" />
                </x-sidebar-section>
                <x-sidebar-section label="Bancos y Caja" :open="true">
                    <x-sidebar-item icon="building-library" label="Cuentas bancarias" route="finance.bank.index" />
                    <x-sidebar-item icon="banknotes" label="Caja" route="finance.cash-boxes.index" />
                    <x-sidebar-item icon="arrow-right-left" label="Transferencias" route="finance.transfers.index" />
                    <x-sidebar-item icon="scale" label="Conciliación bancaria"
                        route="finance.reconciliation.index" />
                </x-sidebar-section>
                <x-sidebar-item icon="chart-bar" label="Reportes" route="reports.sales.index" />
                <x-sidebar-item icon="cog-6-tooth" label="Configuración" route="settings.general.index" />
            </nav>
        </aside>

        {{-- ==================== MAIN CONTENT ==================== --}}
        <div class="flex-1 flex bg-[#F4F5FB] flex-col min-h-screen" :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'">

            {{-- Topbar --}}
            <header
                class="sticky top-0 z-20 bg-white backdrop-blur-md border-b border-surface-200/60 h-16 flex items-center justify-between px-4 lg:px-6">
                <div class="flex items-center gap-4">
                    {{-- Mobile menu button --}}
                    <button @click="mobileSidebarOpen = true"
                        class="lg:hidden p-2 rounded-lg hover:bg-surface-100 transition-colors cursor-pointer">
                        <svg class="w-5 h-5 text-surface-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    {{-- Search --}}
                    <div
                        class="hidden sm:flex items-center bg-surface-100 rounded-lg px-3 py-2 w-80 focus-within:ring-2 focus-within:ring-primary-500/30 focus-within:bg-white transition-all">
                        <svg class="w-4 h-4 text-surface-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" placeholder="Buscar productos, clientes, comprobantes..."
                            class="bg-transparent text-sm text-surface-700 placeholder-surface-400 outline-none w-full"
                            id="global-search">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Quick actions --}}
                    <a href="{{ route('sales.quotations.create') }}"
                        class="hidden md:flex items-center gap-2 px-3 py-2 bg-primary-500 text-white text-sm font-medium rounded-lg hover:bg-primary-600 transition-colors cursor-pointer shadow-sm shadow-primary-500/20"
                        id="btn-nueva-venta">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Nueva Cotización
                    </a>

                    {{-- Notifications --}}
                    <button class="relative p-2 rounded-lg hover:bg-surface-100 transition-colors cursor-pointer"
                        id="btn-notificaciones">
                        <svg class="w-5 h-5 text-surface-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger-500 rounded-full"></span>
                    </button>

                    {{-- User menu --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center gap-3 p-1.5 rounded-lg hover:bg-surface-100 transition-colors cursor-pointer"
                            id="btn-user-menu">
                            <div
                                class="w-8 h-8 bg-gradient-to-br from-primary-400 to-primary-600 rounded-lg flex items-center justify-center text-white text-sm font-semibold">
                                AD
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-medium text-surface-700">Admin</p>
                                <p class="text-xs text-surface-400">Administrador</p>
                            </div>
                            <svg class="hidden md:block w-4 h-4 text-surface-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown --}}
                        <div x-show="open" @click.away="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg shadow-surface-200/50 border border-surface-200/60 py-2">
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-surface-600 hover:bg-surface-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Mi Perfil
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-surface-600 hover:bg-surface-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Configuración
                            </a>
                            <div class="border-t border-surface-100 my-1"></div>
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-danger-500 hover:bg-red-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto px-6 lg:px-[150px] py-4">
                {{-- Page Header --}}
                @hasSection('page-header')
                    <div class="mb-6">
                        @yield('page-header')
                    </div>
                @endif

                {{-- Flash Notifications via Component --}}
                @if (session('success'))
                    <div x-data x-init="$nextTick(() => { $dispatch('notify', { message: '{{ session('success') }}', type: 'success' }) })"></div>
                @endif

                @if (session('error'))
                    <div x-data x-init="$nextTick(() => { $dispatch('notify', { message: '{{ session('error') }}', type: 'error' }) })"></div>
                @endif

                {{-- Main Content --}}
                <div>
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Global Delete Modal --}}
    <x-modal id="delete-confirm" title="Confirmar Eliminación" size="sm">
        <div class="p-2 text-center">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-500 mx-auto flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-surface-800 mb-2">¿Estás seguro?</h3>
            <p class="text-sm text-surface-500">Esta acción no se puede deshacer. Los datos serán eliminados
                permanentemente.</p>
        </div>
        <x-slot:footer>
            <div class="flex items-center justify-end gap-3 w-full">
                <x-btn variant="outline" size="sm"
                    @click="$dispatch('close-modal-delete-confirm')">Cancelar</x-btn>
                <button @click="$dispatch('confirm-delete'); $dispatch('close-modal-delete-confirm')"
                    class="px-4 py-2 bg-danger-500 text-white font-medium rounded-lg hover:bg-danger-600 text-sm focus:ring-2 focus:ring-danger-500/20">Sí,
                    eliminar</button>
            </div>
        </x-slot:footer>
    </x-modal>

    <x-notification />

    @livewireScripts
    @stack('scripts')
</body>

</html>
