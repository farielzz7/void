<!DOCTYPE html>
<html lang="es" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07060c">
    <title>VOID POS — Sistema de Punto de Venta Empresarial</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts with Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#07060c] text-gray-100 min-h-screen flex flex-col selection:bg-purple-500 selection:text-white">

    <!-- Floating Confetti Canvas Layer -->
    <canvas id="confetti-canvas"></canvas>

    <!-- Toast Notification Container -->
    <div id="toast-container"
        class="fixed top-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none"></div>

    <!-- Top Navigation & Status Bar -->
    <header class="sticky top-0 z-40 glass-panel-elevated border-b border-purple-500/20 px-4 lg:px-6 py-2.5">
        <div class="max-w-[1700px] mx-auto flex items-center justify-between gap-4">

            <!-- Brand & Mascot Logo -->
            <div class="flex items-center gap-3.5">
                <div id="mascot-avatar-container"
                    class="relative w-10 h-10 flex-shrink-0 cursor-pointer transition-transform duration-200">
                    <img src="/images/mascot.svg" alt="VOID Mascot"
                        class="w-full h-full object-contain filter drop-shadow-[0_0_8px_rgba(168,85,247,0.7)]" />
                    <!-- Status dot -->
                    <span
                        class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#07060c] shadow-[0_0_8px_#34d399]"></span>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span
                            class="font-extrabold text-lg tracking-tight bg-gradient-to-r from-white via-purple-100 to-purple-400 bg-clip-text text-transparent">VOID
                            POS</span>
                        <span
                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-950/80 text-purple-300 border border-purple-500/40">Enterprise
                            v2.4</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <span class="text-purple-300 font-medium">Sucursal Polanco</span>
                        <span>&bull;</span>
                        <span>Caja 01 (Carlos V.)</span>
                    </div>
                </div>
            </div>

            <!-- View Navigation Pills -->
            <nav class="hidden xl:flex items-center gap-1.5 p-1 rounded-2xl glass-panel border border-purple-500/20">
                <button data-view-btn="pos"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all bg-purple-600/30 text-purple-300 border border-purple-500/50">
                    <span>🛒</span> <span>Terminal POS</span>
                </button>
                <button data-view-btn="tables"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all text-gray-400 hover:text-white border border-transparent">
                    <span>🍽️</span> <span>Mesas & Salón</span>
                </button>
                <button data-view-btn="history"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all text-gray-400 hover:text-white border border-transparent">
                    <span>📋</span> <span>Historial Ventas</span>
                </button>
                <button data-view-btn="inventory"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all text-gray-400 hover:text-white border border-transparent">
                    <span>📦</span> <span>Inventario</span>
                </button>
                <button data-view-btn="customers"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all text-gray-400 hover:text-white border border-transparent">
                    <span>👥</span> <span>Clientes & Crédito</span>
                </button>
                <button data-view-btn="shift"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all text-gray-400 hover:text-white border border-transparent">
                    <span>💰</span> <span>Corte de Turno</span>
                </button>
            </nav>

            <!-- Mascot Interactive Companion Speech & Actions -->
            <div class="flex items-center gap-3">
                <!-- Companion AI Bubble -->
                <div
                    class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl glass-panel border border-purple-500/20 text-xs">
                    <span class="text-sm">✨</span>
                    <span id="mascot-speech-text"
                        class="text-purple-200 font-medium transition-opacity duration-300 max-w-[220px] truncate">
                        ¡Caja 01 lista para vender!
                    </span>
                </div>

                <!-- Barcode Quick Simulator -->
                <button onclick="voidPos.simulateBarcodeScan()" title="Simular escáner láser de código de barras"
                    class="px-3 py-1.5 rounded-xl glass-panel hover:border-purple-400 text-purple-300 text-xs font-medium flex items-center gap-1.5 transition-all shadow-sm">
                    <span>⚡</span>
                    <span class="hidden sm:inline">Escanear Barcode</span>
                </button>

                <!-- Sound FX Toggle -->
                <button id="toggle-sound-btn" title="Activar / Desactivar sonidos del POS"
                    class="w-9 h-9 rounded-xl glass-panel hover:border-purple-400 flex items-center justify-center text-sm transition-all">
                    🔊
                </button>

                <!-- Offline Sync Status Badge -->
                <div
                    class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-emerald-950/60 border border-emerald-500/30 text-emerald-300 text-[11px] font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="hidden sm:inline">Online Sync</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile View Bar (shown on smaller screens) -->
    <div class="xl:hidden glass-panel border-b border-purple-500/15 p-2 overflow-x-auto flex gap-1.5">
        <button data-view-btn="pos"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap bg-purple-600/30 text-purple-300 border border-purple-500/50">🛒
            POS</button>
        <button data-view-btn="tables"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap text-gray-400 border border-transparent">🍽️
            Mesas</button>
        <button data-view-btn="history"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap text-gray-400 border border-transparent">📋
            Tickets</button>
        <button data-view-btn="inventory"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap text-gray-400 border border-transparent">📦
            Stock</button>
        <button data-view-btn="customers"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap text-gray-400 border border-transparent">👥
            Clientes</button>
        <button data-view-btn="shift"
            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap text-gray-400 border border-transparent">💰
            Turno</button>
    </div>

    <!-- MAIN CONTENT VIEW CONTAINER -->
    <main class="flex-grow max-w-[1700px] w-full mx-auto p-3 sm:p-4 lg:p-6">

        <!-- ================================================================= -->
        <!-- VIEW 1: TERMINAL DE PUNTO DE VENTA (POS PRINCIPAL) -->
        <!-- ================================================================= -->
        <section id="view-pos" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- Left & Center: Search, Categories & Product Grid (7 Cols on desktop) -->
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-4">

                <!-- Search Omnibox & Filter Bar -->
                <div class="glass-panel rounded-2xl p-3.5 border border-purple-500/20 flex items-center gap-3">
                    <div class="relative flex-grow">
                        <div
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-purple-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" id="pos-search-input"
                            placeholder="Buscar producto por nombre o SKU... (F2 o Ctrl+K)"
                            class="w-full pl-10 pr-20 py-2.5 rounded-xl glass-input text-sm font-medium focus:ring-2 focus:ring-purple-500" />
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <kbd
                                class="px-2 py-0.5 text-[10px] font-mono text-purple-300 bg-purple-950/80 rounded border border-purple-500/40">Ctrl+K</kbd>
                        </div>
                    </div>
                </div>

                <!-- Category Tabs Scroll -->
                <div id="category-tabs-container" class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <!-- Populated via JS -->
                </div>

                <!-- Product Grid -->
                <div id="product-grid-container" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5">
                    <!-- Populated dynamically by app.js -->
                </div>

                <!-- Empty State -->
                <div id="product-empty-state"
                    class="hidden py-16 text-center glass-panel rounded-2xl border border-purple-500/20">
                    <span class="text-4xl block mb-2">🔍</span>
                    <h3 class="text-base font-bold text-white">No se encontraron productos</h3>
                    <p class="text-xs text-gray-400 mt-1">Intenta con otro término de búsqueda o selecciona otra
                        categoría.</p>
                </div>
            </div>

            <!-- Right Column: Smart Cart & Order Breakdown (5 Cols on desktop) -->
            <div class="lg:col-span-5 xl:col-span-4 flex flex-col gap-4">

                <div
                    class="glass-panel-elevated rounded-3xl p-4 sm:p-5 border border-purple-500/30 flex flex-col shadow-2xl">

                    <!-- Order Header & Metadata -->
                    <div class="flex items-center justify-between pb-3.5 border-b border-purple-900/30">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🛒</span>
                            <h2 class="text-base font-bold text-white tracking-tight">Comanda Actual</h2>
                            <span id="cart-count-badge"
                                class="px-2 py-0.5 rounded-full text-xs font-mono font-bold bg-purple-600 text-white shadow-sm">0</span>
                        </div>
                        <button onclick="voidPos.clearCart()" title="Limpiar carrito"
                            class="text-xs text-gray-400 hover:text-rose-400 transition-colors flex items-center gap-1">
                            <span>🗑️</span>
                            <span>Vaciar</span>
                        </button>
                    </div>

                    <!-- Client & Order Type Selectors -->
                    <div class="grid grid-cols-2 gap-2 my-3">
                        <!-- Customer selector -->
                        <div class="glass-panel rounded-xl p-2 border border-purple-500/15">
                            <span class="text-[10px] text-gray-400 block mb-0.5">Cliente</span>
                            <button onclick="voidPos.switchView('customers')"
                                class="text-xs font-semibold text-purple-300 truncate w-full text-left flex items-center justify-between">
                                <span id="selected-customer-name" class="truncate">Consumidor Final</span>
                                <span class="text-gray-400 text-[10px]">▼</span>
                            </button>
                        </div>

                        <!-- Order Type -->
                        <div class="glass-panel rounded-xl p-2 border border-purple-500/15">
                            <span class="text-[10px] text-gray-400 block mb-0.5">Tipo de Pedido</span>
                            <select
                                onchange="voidPos.orderType = this.value; voidPos.showToast('Tipo de pedido: ' + this.value, 'info')"
                                class="bg-transparent text-xs font-semibold text-white w-full focus:outline-none cursor-pointer">
                                <option value="Comer Aquí" class="bg-[#120f1e]">🍽️ Comer Aquí</option>
                                <option value="Para Llevar" class="bg-[#120f1e]">🛍️ Para Llevar</option>
                                <option value="Delivery" class="bg-[#120f1e]">🛵 Delivery Express</option>
                            </select>
                        </div>
                    </div>

                    <!-- Cart Items Scroll Area -->
                    <div class="my-2 min-h-[220px] max-h-[340px] overflow-y-auto pr-1">
                        <div id="cart-items-container">
                            <!-- Populated dynamically by app.js -->
                        </div>

                        <div id="cart-empty-state" class="py-12 text-center text-gray-400">
                            <div class="w-16 h-16 mx-auto mb-3 opacity-40">
                                <img src="/images/mascot.svg" alt="Void Mascot"
                                    class="w-full h-full object-contain filter grayscale" />
                            </div>
                            <p class="text-sm font-medium text-gray-300">El carrito está vacío</p>
                            <p class="text-xs text-gray-500 mt-0.5">Haz clic en cualquier producto o escanea un código
                                para comenzar.</p>
                        </div>
                    </div>

                    <!-- Suggested Tips Selector -->
                    <div class="pt-3 border-t border-purple-900/30">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-400">Propina Sugerida</span>
                            <div class="flex gap-1">
                                <button data-tip-val="0"
                                    class="px-2 py-0.5 rounded-lg text-xs font-mono bg-[#1a142e] text-gray-300 hover:text-white transition-all">0%</button>
                                <button data-tip-val="10"
                                    class="px-2 py-0.5 rounded-lg text-xs font-mono bg-purple-600 text-white shadow-lg transition-all">10%</button>
                                <button data-tip-val="15"
                                    class="px-2 py-0.5 rounded-lg text-xs font-mono bg-[#1a142e] text-gray-300 hover:text-white transition-all">15%</button>
                                <button data-tip-val="20"
                                    class="px-2 py-0.5 rounded-lg text-xs font-mono bg-[#1a142e] text-gray-300 hover:text-white transition-all">20%</button>
                            </div>
                        </div>

                        <!-- Calculation Breakdown Table -->
                        <div class="space-y-1.5 font-mono text-xs text-gray-300 pt-1">
                            <div class="flex justify-between">
                                <span class="text-gray-400 font-sans">Subtotal</span>
                                <span id="cart-subtotal" class="font-semibold text-white">$0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400 font-sans">IVA (16%)</span>
                                <span id="cart-tax" class="font-semibold text-gray-300">$0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400 font-sans">Propina</span>
                                <span id="cart-tip" class="font-semibold text-purple-300">$0.00</span>
                            </div>
                            <div
                                class="flex justify-between text-lg font-bold pt-2 border-t border-purple-900/40 text-white">
                                <span class="font-sans">Total a Pagar</span>
                                <span id="cart-total" class="text-2xl font-mono font-black text-white">$0.00</span>
                            </div>
                        </div>

                        <!-- Action Checkout Button -->
                        <div class="mt-4">
                            <button id="btn-open-checkout" onclick="voidPos.openCheckoutModal()"
                                class="w-full py-3.5 px-4 rounded-2xl neon-glow-btn text-white font-bold text-base flex items-center justify-between shadow-xl">
                                <span class="flex items-center gap-2">
                                    <span>⚡</span>
                                    <span id="checkout-btn-text">COBRAR $0.00</span>
                                </span>
                                <kbd
                                    class="px-2 py-0.5 text-[10px] font-mono bg-black/30 rounded border border-white/20">F4</kbd>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIEW 2: MESAS Y SALÓN (TABLE MANAGEMENT) -->
        <!-- ================================================================= -->
        <section id="view-tables" class="hidden">
            <div class="glass-panel rounded-3xl p-6 border border-purple-500/20">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-purple-900/30">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>🍽️</span> <span>Mapa de Mesas & Áreas de Salón</span>
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Control visual del estado de las mesas en tiempo real con
                            temporizador de estancia.</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1.5"><span
                                class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span> Libre</span>
                        <span class="flex items-center gap-1.5"><span
                                class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Ocupada</span>
                        <span class="flex items-center gap-1.5"><span
                                class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Pidiendo Cuenta</span>
                    </div>
                </div>

                <div id="tables-grid-container"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Populated dynamically by app.js -->
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIEW 3: HISTORIAL DE VENTAS (TICKETS) -->
        <!-- ================================================================= -->
        <section id="view-history" class="hidden">
            <div class="glass-panel rounded-3xl p-6 border border-purple-500/20">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-purple-900/30">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>📋</span> <span>Registro de Ventas & Tickets Emitidos</span>
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Histórico de transacciones del día con opciones de
                            reimpresión de comprobante.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-purple-900/30 text-xs font-semibold text-purple-300 uppercase tracking-wider">
                                <th class="py-3 px-4">Folio</th>
                                <th class="py-3 px-4">Fecha & Hora</th>
                                <th class="py-3 px-4">Cliente</th>
                                <th class="py-3 px-4">Artículos</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-4">Método</th>
                                <th class="py-3 px-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <!-- Populated dynamically by app.js -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIEW 4: INVENTARIO RÁPIDO -->
        <!-- ================================================================= -->
        <section id="view-inventory" class="hidden">
            <div class="glass-panel rounded-3xl p-6 border border-purple-500/20">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-purple-900/30">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>📦</span> <span>Control Rápido de Stock & Catálogo</span>
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Ajuste instantáneo de existencias por sucursal con alertas
                            de bajo stock.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-purple-900/30 text-xs font-semibold text-purple-300 uppercase tracking-wider">
                                <th class="py-3 px-4">SKU</th>
                                <th class="py-3 px-4">Producto</th>
                                <th class="py-3 px-4">Categoría</th>
                                <th class="py-3 px-4">Precio</th>
                                <th class="py-3 px-4">Stock Disponible</th>
                                <th class="py-3 px-4 text-right">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table-body">
                            <!-- Populated dynamically by app.js -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIEW 5: CLIENTES & CRÉDITO -->
        <!-- ================================================================= -->
        <section id="view-customers" class="hidden">
            <div class="glass-panel rounded-3xl p-6 border border-purple-500/20">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-purple-900/30">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>👥</span> <span>Directorio de Clientes & Cuentas por Cobrar</span>
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Administración de créditos comerciales, puntos de lealtad
                            y abonos de clientes.</p>
                    </div>
                </div>

                <div id="customers-grid-container"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Populated dynamically by app.js -->
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- VIEW 6: CORTE DE CAJA / TURNO -->
        <!-- ================================================================= -->
        <section id="view-shift" class="hidden">
            <div class="glass-panel rounded-3xl p-6 border border-purple-500/20 max-w-4xl mx-auto">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-purple-900/30">
                    <div>
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>💰</span> <span>Arqueo & Corte de Caja (Turno #104)</span>
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Resumen financiero y conciliación de valores del turno
                            operativo actual.</p>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950 border border-emerald-500/40 text-emerald-300">
                        Turno Activo
                    </span>
                </div>

                <!-- Shift Financial Breakdown Stats Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
                    <div class="glass-panel rounded-2xl p-4 border border-purple-500/15">
                        <span class="text-xs text-gray-400 block mb-1">Fondo Inicial de Caja</span>
                        <span id="shift-initial-cash" class="text-lg font-bold text-white font-mono">$0.00</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-purple-500/15">
                        <span class="text-xs text-gray-400 block mb-1">Ventas en Efectivo</span>
                        <span id="shift-cash-sales" class="text-lg font-bold text-emerald-400 font-mono">$0.00</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-purple-500/15">
                        <span class="text-xs text-gray-400 block mb-1">Ventas con Tarjeta</span>
                        <span id="shift-card-sales" class="text-lg font-bold text-purple-300 font-mono">$0.00</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-purple-500/15">
                        <span class="text-xs text-gray-400 block mb-1">Transferencias SPEI / QR</span>
                        <span id="shift-transfer-sales" class="text-lg font-bold text-cyan-300 font-mono">$0.00</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-purple-500/15">
                        <span class="text-xs text-gray-400 block mb-1">Total Facturado</span>
                        <span id="shift-total-sales" class="text-lg font-bold text-white font-mono">$0.00</span>
                    </div>
                    <div class="glass-panel-elevated rounded-2xl p-4 border border-purple-500/40">
                        <span class="text-xs text-purple-300 font-medium block mb-1">Efectivo Esperado en Cajón</span>
                        <span id="shift-expected-cash" class="text-xl font-black text-white font-mono">$0.00</span>
                    </div>
                </div>

                <!-- Shift Actions -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-purple-900/30">
                    <button onclick="voidPos.printReceipt()"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl glass-panel hover:border-purple-400 text-sm font-semibold text-gray-200 transition-all">
                        🖨️ Imprimir Pre-Corte (Corte X)
                    </button>
                    <button onclick="voidPos.closeShiftCut()"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-xl neon-glow-btn text-sm font-bold text-white shadow-lg">
                        🔒 Cerrar Turno (Corte Z Definitivo)
                    </button>
                </div>
            </div>
        </section>

    </main>

    <!-- ================================================================= -->
    <!-- MODAL 1: MODIFICADORES & VARIANTES DE PRODUCTO -->
    <!-- ================================================================= -->
    <div id="modifiers-modal"
        class="pos-modal fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop hidden">
        <div
            class="glass-panel-elevated rounded-3xl max-w-lg w-full p-6 border border-purple-500/40 shadow-2xl animate-receipt">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-purple-900/30">
                <div>
                    <h3 id="modifiers-product-title" class="text-lg font-bold text-white">Configurar Producto</h3>
                    <span id="modifiers-base-price" class="text-xs font-mono font-bold text-purple-300">$0.00</span>
                </div>
                <button onclick="voidPos.closeModals()" class="text-gray-400 hover:text-white text-lg">✕</button>
            </div>

            <!-- Modifiers dynamic container -->
            <div id="modifiers-groups-container" class="max-h-[360px] overflow-y-auto pr-1"></div>

            <!-- Modal Action Buttons -->
            <div class="mt-5 pt-3 border-t border-purple-900/30 flex gap-3">
                <button onclick="voidPos.closeModals()"
                    class="flex-1 py-2.5 rounded-xl glass-panel text-sm font-medium text-gray-300 hover:text-white">
                    Cancelar
                </button>
                <button id="modifiers-modal-total-btn" onclick="voidPos.confirmModifiersModal()"
                    class="flex-1 py-2.5 rounded-xl neon-glow-btn text-sm font-bold text-white shadow-lg">
                    Agregar al Carrito
                </button>
            </div>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- MODAL 2: COBRO Y PAGOS MULTI-MÉTODO -->
    <!-- ================================================================= -->
    <div id="checkout-modal"
        class="pos-modal fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop hidden">
        <div
            class="glass-panel-elevated rounded-3xl max-w-xl w-full p-6 sm:p-7 border border-purple-500/40 shadow-2xl animate-receipt">

            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-purple-900/30">
                <div>
                    <span class="text-xs font-mono text-purple-400 uppercase tracking-wider">Terminal de Pago</span>
                    <h3 class="text-xl font-extrabold text-white">Cobrar Orden</h3>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-gray-400 block">Total a Liquidar</span>
                    <span id="checkout-total-display" class="text-2xl font-mono font-black text-white">$0.00</span>
                </div>
            </div>

            <!-- Payment Method Tabs -->
            <div class="grid grid-cols-4 gap-2 mb-5">
                <button data-pay-tab="efectivo" onclick="voidPos.selectPaymentTab('efectivo')"
                    class="p-2.5 rounded-xl text-xs font-bold flex flex-col items-center gap-1 transition-all bg-purple-600 text-white shadow-lg">
                    <span class="text-lg">💵</span> <span>Efectivo</span>
                </button>
                <button data-pay-tab="tarjeta" onclick="voidPos.selectPaymentTab('tarjeta')"
                    class="p-2.5 rounded-xl text-xs font-bold flex flex-col items-center gap-1 transition-all glass-panel text-gray-400 hover:text-white">
                    <span class="text-lg">💳</span> <span>Tarjeta</span>
                </button>
                <button data-pay-tab="spei" onclick="voidPos.selectPaymentTab('spei')"
                    class="p-2.5 rounded-xl text-xs font-bold flex flex-col items-center gap-1 transition-all glass-panel text-gray-400 hover:text-white">
                    <span class="text-lg">📱</span> <span>QR / SPEI</span>
                </button>
                <button data-pay-tab="credito" onclick="voidPos.selectPaymentTab('credito')"
                    class="p-2.5 rounded-xl text-xs font-bold flex flex-col items-center gap-1 transition-all glass-panel text-gray-400 hover:text-white">
                    <span class="text-lg">👤</span> <span>Crédito</span>
                </button>
            </div>

            <!-- PANEL 1: EFECTIVO -->
            <div id="pay-panel-efectivo" class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-gray-300 block mb-1.5">Monto Recibido</label>
                    <div class="relative">
                        <span
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-mono text-gray-400 text-lg">$</span>
                        <input type="number" id="cash-given-input" oninput="voidPos.calculateChange()"
                            class="w-full pl-8 pr-4 py-3 rounded-xl glass-input text-xl font-mono font-bold text-white" />
                    </div>
                </div>

                <!-- Quick Cash Preset Denominations -->
                <div>
                    <span class="text-[11px] text-gray-400 block mb-1.5">Billetes Rápidos</span>
                    <div class="grid grid-cols-4 gap-2">
                        <button onclick="voidPos.setQuickCash(100)"
                            class="py-2 rounded-xl glass-panel text-xs font-mono font-bold text-purple-200 hover:border-purple-400 transition-all">$100</button>
                        <button onclick="voidPos.setQuickCash(200)"
                            class="py-2 rounded-xl glass-panel text-xs font-mono font-bold text-purple-200 hover:border-purple-400 transition-all">$200</button>
                        <button onclick="voidPos.setQuickCash(500)"
                            class="py-2 rounded-xl glass-panel text-xs font-mono font-bold text-purple-200 hover:border-purple-400 transition-all">$500</button>
                        <button onclick="voidPos.setQuickCash(1000)"
                            class="py-2 rounded-xl glass-panel text-xs font-mono font-bold text-purple-200 hover:border-purple-400 transition-all">$1,000</button>
                    </div>
                </div>

                <!-- Change Calculation Result Box -->
                <div
                    class="p-3.5 rounded-2xl glass-panel border border-purple-500/20 flex items-center justify-between">
                    <div>
                        <span id="cash-change-status" class="text-xs text-gray-400 block">Cambio para el cliente</span>
                        <span class="text-[10px] text-purple-300">Cálculo automático</span>
                    </div>
                    <span id="cash-change-display" class="text-2xl font-mono font-bold text-emerald-400">$0.00</span>
                </div>
            </div>

            <!-- PANEL 2: TARJETA -->
            <div id="pay-panel-tarjeta" class="hidden py-4 text-center space-y-3">
                <div
                    class="w-16 h-16 rounded-2xl bg-purple-950/60 border border-purple-500/40 flex items-center justify-center text-3xl mx-auto shadow-lg animate-pulse">
                    💳
                </div>
                <h4 class="text-base font-bold text-white">Inserta, desliza o acerca la tarjeta</h4>
                <p class="text-xs text-gray-400 max-w-xs mx-auto">Terminal PIN-Pad conectada y lista para autorizar
                    transacción bancaria.</p>
                <div class="flex items-center justify-center gap-2 text-xs font-mono text-purple-300 pt-2">
                    <span>VISA</span> &bull; <span>MASTERCARD</span> &bull; <span>AMEX</span> &bull; <span>APPLE
                        PAY</span>
                </div>
            </div>

            <!-- PANEL 3: SPEI / QR -->
            <div id="pay-panel-spei" class="hidden py-4 text-center space-y-3">
                <div class="w-36 h-36 bg-white p-2 rounded-2xl mx-auto shadow-xl flex items-center justify-center">
                    <!-- SVG QR Code Placeholder -->
                    <div
                        class="w-full h-full bg-[radial-gradient(#000_3px,transparent_3px)] [background-size:12px_12px] border-4 border-black p-2 flex flex-col justify-between">
                        <div class="flex justify-between">
                            <div class="w-6 h-6 border-2 border-black bg-black"></div>
                            <div class="w-6 h-6 border-2 border-black bg-black"></div>
                        </div>
                        <span class="text-[9px] font-mono font-black text-black tracking-tighter">CODI / SPEI
                            VOID</span>
                        <div class="flex justify-between">
                            <div class="w-6 h-6 border-2 border-black bg-black"></div>
                            <div class="w-4 h-4 bg-black"></div>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-gray-300">Escanea con la app bancaria para transferencia instantánea</p>
            </div>

            <!-- PANEL 4: CRÉDITO -->
            <div id="pay-panel-credito" class="hidden py-4 space-y-3">
                <div class="p-4 rounded-2xl glass-panel border border-purple-500/20">
                    <span class="text-xs text-gray-400 block mb-1">Cliente Seleccionado</span>
                    <h4 class="text-sm font-bold text-white">Lic. Sofía Morales</h4>
                    <div class="flex justify-between text-xs font-mono mt-2 pt-2 border-t border-purple-900/30">
                        <span class="text-gray-400">Límite disponible:</span>
                        <span class="text-emerald-400 font-bold">$3,550.00</span>
                    </div>
                </div>
            </div>

            <!-- Modal Action Confirmation -->
            <div class="mt-6 pt-4 border-t border-purple-900/30 flex gap-3">
                <button onclick="voidPos.closeModals()"
                    class="flex-1 py-3 rounded-xl glass-panel text-sm font-semibold text-gray-300 hover:text-white transition-all">
                    Cancelar
                </button>
                <button onclick="voidPos.processSale()"
                    class="flex-2 py-3 px-6 rounded-xl neon-glow-btn text-sm font-bold text-white shadow-xl flex items-center justify-center gap-2">
                    <span>✨</span>
                    <span>Confirmar & Finalizar Venta</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ================================================================= -->
    <!-- MODAL 3: TICKET TÉRMICO & COMPROBANTE DE VENTA -->
    <!-- ================================================================= -->
    <div id="receipt-modal"
        class="pos-modal fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop hidden">
        <div class="max-w-md w-full flex flex-col items-center">

            <!-- Receipt Printable Content -->
            <div id="printable-receipt" class="w-full animate-receipt mb-4">
                <!-- Rendered dynamically by app.js -->
            </div>

            <!-- Receipt Actions -->
            <div class="w-full flex items-center gap-2">
                <button onclick="voidPos.printReceipt()"
                    class="flex-1 py-3 rounded-xl glass-panel-elevated border border-purple-500/40 text-xs font-bold text-white hover:bg-purple-900/40 flex items-center justify-center gap-1.5 transition-all shadow-lg">
                    <span>🖨️</span> <span>Imprimir</span>
                </button>
                <button onclick="voidPos.simulateWhatsAppShare()"
                    class="flex-1 py-3 rounded-xl glass-panel-elevated border border-emerald-500/40 text-xs font-bold text-emerald-300 hover:bg-emerald-950/40 flex items-center justify-center gap-1.5 transition-all shadow-lg">
                    <span>📲</span> <span>WhatsApp</span>
                </button>
                <button onclick="voidPos.closeModals()"
                    class="py-3 px-4 rounded-xl neon-glow-btn text-xs font-bold text-white shadow-lg">
                    Listo
                </button>
            </div>
        </div>
    </div>

</body>

</html>