<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07060c">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VOID POS — Panel de Administración</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Admin-specific overrides ── */
        :root {
            --sidebar-w: 260px;
            --sidebar-collapsed: 64px;
            --header-h: 60px;
        }

        body { overflow: hidden; }

        /* Sidebar */
        #sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: rgba(10, 8, 20, 0.97);
            border-right: 1px solid rgba(168,85,247,0.18);
            display: flex; flex-direction: column;
            transition: width 0.3s cubic-bezier(0.4,0,0.2,1);
            z-index: 50;
            backdrop-filter: blur(20px);
        }
        #sidebar.collapsed { width: var(--sidebar-collapsed); }
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .group-label,
        #sidebar.collapsed .nav-badge { opacity: 0; width: 0; overflow: hidden; }
        #sidebar.collapsed .sidebar-logo-text { opacity: 0; }
        #sidebar.collapsed .nav-item { justify-content: center; padding: 0.65rem 0; }

        /* Main layout */
        #main-layout {
            margin-left: var(--sidebar-w);
            height: 100vh;
            display: flex; flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1);
            overflow: hidden;
        }
        #main-layout.sidebar-collapsed { margin-left: var(--sidebar-collapsed); }

        /* Header */
        #admin-header {
            height: var(--header-h);
            flex-shrink: 0;
            display: flex; align-items: center; gap: 12px;
            padding: 0 24px;
            background: rgba(14,11,24,0.95);
            border-bottom: 1px solid rgba(168,85,247,0.18);
            backdrop-filter: blur(16px);
        }

        /* Content area */
        #content-area {
            flex: 1; overflow-y: auto;
            padding: 24px;
            background: var(--bg-void);
        }

        /* Nav groups */
        .nav-group-title {
            font-size: 10px; font-weight: 700; letter-spacing: 0.12em;
            color: rgba(168,85,247,0.5); text-transform: uppercase;
            padding: 18px 16px 6px;
            white-space: nowrap; overflow: hidden;
            transition: opacity 0.2s;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 0.55rem 14px;
            border-radius: 10px;
            margin: 1px 8px;
            cursor: pointer;
            font-size: 13px; font-weight: 500;
            color: rgba(200,190,230,0.75);
            transition: all 0.18s ease;
            white-space: nowrap;
            position: relative;
        }
        .nav-item:hover { background: rgba(168,85,247,0.1); color: #d8b4fe; }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(147,51,234,0.25), rgba(124,58,237,0.15));
            color: #e9d5ff;
            border: 1px solid rgba(168,85,247,0.3);
            box-shadow: 0 0 12px rgba(168,85,247,0.12);
        }
        .nav-item .nav-icon { font-size: 16px; flex-shrink: 0; width: 20px; text-align: center; }
        .nav-label { transition: opacity 0.2s, width 0.2s; }
        .nav-badge {
            margin-left: auto; font-size: 10px; font-weight: 700;
            background: rgba(168,85,247,0.2); color: #c084fc;
            border: 1px solid rgba(168,85,247,0.3);
            padding: 1px 7px; border-radius: 999px;
            transition: opacity 0.2s;
        }

        /* Table styles */
        .admin-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .admin-table thead th {
            background: rgba(15,11,28,0.9);
            color: rgba(196,180,252,0.7);
            font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
            padding: 10px 14px;
            border-bottom: 1px solid rgba(168,85,247,0.2);
            position: sticky; top: 0; z-index: 2;
            white-space: nowrap;
            cursor: pointer; user-select: none;
        }
        .admin-table thead th:hover { color: #c084fc; }
        .admin-table tbody tr {
            transition: background 0.15s;
            border-bottom: 1px solid rgba(168,85,247,0.06);
        }
        .admin-table tbody tr:hover { background: rgba(168,85,247,0.05); }
        .admin-table tbody td {
            padding: 9px 14px;
            font-size: 13px; color: rgba(220,210,245,0.85);
            max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .admin-table tbody td.id-cell {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px; color: rgba(168,85,247,0.7);
        }

        /* Pills/Badges */
        .badge-active { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-inactive { background: rgba(107,114,128,0.15); color: #9ca3af; border: 1px solid rgba(107,114,128,0.3); padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-purple { background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3); padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }

        /* Action buttons in table */
        .btn-edit {
            background: rgba(59,130,246,0.12); border: 1px solid rgba(59,130,246,0.3);
            color: #93c5fd; padding: 4px 10px; border-radius: 7px; font-size: 12px;
            cursor: pointer; transition: all 0.15s; margin-right: 4px;
        }
        .btn-edit:hover { background: rgba(59,130,246,0.25); }
        .btn-delete {
            background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5; padding: 4px 10px; border-radius: 7px; font-size: 12px;
            cursor: pointer; transition: all 0.15s;
        }
        .btn-delete:hover { background: rgba(239,68,68,0.25); }

        /* Modals */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(4,3,10,0.88);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity 0.2s ease;
        }
        .modal-overlay.open { opacity: 1; pointer-events: all; }
        .modal-box {
            background: rgba(16,12,32,0.98);
            border: 1px solid rgba(168,85,247,0.3);
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.6), 0 0 40px rgba(147,51,234,0.12);
            padding: 28px;
            width: 100%; max-width: 560px; max-height: 85vh;
            overflow-y: auto;
            transform: scale(0.95) translateY(10px);
            transition: transform 0.2s cubic-bezier(0.34,1.56,0.64,1);
        }
        .modal-overlay.open .modal-box { transform: scale(1) translateY(0); }
        .modal-box.wide { max-width: 720px; }

        /* Form fields */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: rgba(196,180,252,0.8); margin-bottom: 6px; letter-spacing: 0.04em; }
        .form-input {
            width: 100%; padding: 9px 12px; border-radius: 10px;
            background: rgba(8,6,18,0.9); border: 1px solid rgba(168,85,247,0.2);
            color: #f0e8ff; font-size: 13px; font-family: inherit;
            transition: all 0.18s ease; outline: none;
        }
        .form-input:focus { border-color: #c084fc; box-shadow: 0 0 12px rgba(168,85,247,0.25); }
        .form-input.error { border-color: rgba(239,68,68,0.6); }
        .form-error { font-size: 11px; color: #fca5a5; margin-top: 4px; }
        .form-select {
            width: 100%; padding: 9px 12px; border-radius: 10px;
            background: rgba(8,6,18,0.9); border: 1px solid rgba(168,85,247,0.2);
            color: #f0e8ff; font-size: 13px; font-family: inherit;
            transition: all 0.18s ease; outline: none; cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%239333ea'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 10px center; background-size: 18px;
        }
        .form-select:focus { border-color: #c084fc; box-shadow: 0 0 12px rgba(168,85,247,0.25); }
        .form-textarea { width: 100%; min-height: 80px; resize: vertical; }
        .toggle-label { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .toggle-switch {
            position: relative; width: 44px; height: 24px; flex-shrink: 0;
        }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-track {
            position: absolute; inset: 0; border-radius: 999px;
            background: rgba(60,50,90,0.8); border: 1px solid rgba(168,85,247,0.2);
            transition: all 0.2s;
        }
        .toggle-switch input:checked ~ .toggle-track {
            background: linear-gradient(135deg,#9333ea,#7c3aed);
            border-color: rgba(192,132,252,0.5);
            box-shadow: 0 0 10px rgba(147,51,234,0.4);
        }
        .toggle-thumb {
            position: absolute; top: 3px; left: 3px;
            width: 18px; height: 18px; border-radius: 50%;
            background: #fff; transition: transform 0.2s cubic-bezier(0.34,1.56,0.64,1);
            box-shadow: 0 1px 4px rgba(0,0,0,0.4);
        }
        .toggle-switch input:checked ~ .toggle-thumb { transform: translateX(20px); }

        /* Search bar */
        #search-input {
            background: rgba(12,9,24,0.8); border: 1px solid rgba(168,85,247,0.2);
            color: #f0e8ff; padding: 8px 14px; border-radius: 12px;
            font-size: 13px; width: 280px; outline: none; transition: all 0.2s;
        }
        #search-input:focus { border-color: #c084fc; box-shadow: 0 0 10px rgba(168,85,247,0.2); }

        /* Pagination */
        .page-btn {
            padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600;
            background: rgba(168,85,247,0.08); border: 1px solid rgba(168,85,247,0.2);
            color: #c084fc; cursor: pointer; transition: all 0.15s;
        }
        .page-btn:hover { background: rgba(168,85,247,0.2); }
        .page-btn.active { background: linear-gradient(135deg,#9333ea,#7c3aed); color: white; border-color: transparent; box-shadow: 0 0 12px rgba(147,51,234,0.3); }
        .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

        /* Dashboard stat cards */
        .stat-card {
            background: rgba(14,10,30,0.9);
            border: 1px solid rgba(168,85,247,0.15);
            border-radius: 16px; padding: 20px 24px;
            transition: all 0.2s ease;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(147,51,234,0.05), transparent);
            opacity: 0; transition: opacity 0.2s;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-card:hover { border-color: rgba(168,85,247,0.3); box-shadow: 0 8px 24px rgba(0,0,0,0.3), 0 0 20px rgba(147,51,234,0.08); transform: translateY(-2px); }

        /* Toast */
        .toast {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 18px; border-radius: 12px; font-size: 13px; font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
            animation: toastIn 0.3s cubic-bezier(0.16,1,0.3,1) forwards;
            max-width: 360px;
        }
        .toast-success { background: rgba(16,40,30,0.97); border: 1px solid rgba(16,185,129,0.4); color: #6ee7b7; }
        .toast-error { background: rgba(40,12,16,0.97); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; }
        .toast-info { background: rgba(12,20,40,0.97); border: 1px solid rgba(59,130,246,0.4); color: #93c5fd; }
        @keyframes toastIn { from { opacity:0; transform: translateX(40px); } to { opacity:1; transform: translateX(0); } }

        /* Loading spinner */
        .spinner { width: 28px; height: 28px; border: 3px solid rgba(168,85,247,0.2); border-top-color: #9333ea; border-radius: 50%; animation: spin 0.7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Section transition */
        .section-panel { animation: fadeSlide 0.2s ease forwards; }
        @keyframes fadeSlide { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

        /* Empty state */
        .empty-state { text-align: center; padding: 60px 20px; color: rgba(168,85,247,0.4); }
        .empty-state .empty-icon { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; color: rgba(200,190,230,0.5); }

        /* Scrollbar for sidebar */
        #sidebar-nav::-webkit-scrollbar { width: 4px; }
        #sidebar-nav::-webkit-scrollbar-thumb { background: rgba(168,85,247,0.2); border-radius: 999px; }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- SIDEBAR --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<aside id="sidebar">
    {{-- Brand --}}
    <div class="flex items-center gap-3 px-4 py-4 border-b border-purple-500/10">
        <div class="w-9 h-9 rounded-xl flex-shrink-0 flex items-center justify-center"
             style="background:linear-gradient(135deg,#9333ea,#6366f1);box-shadow:0 0 16px rgba(147,51,234,0.5)">
            <span style="font-size:16px">⚡</span>
        </div>
        <div class="sidebar-logo-text transition-opacity duration-200">
            <div class="font-extrabold text-sm tracking-tight"
                 style="background:linear-gradient(135deg,#fff,#c084fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent">
                VOID POS
            </div>
            <div class="text-[10px] text-purple-400/60 font-medium">Admin Panel</div>
        </div>
    </div>

    {{-- Nav scroll area --}}
    <nav id="sidebar-nav" class="flex-1 overflow-y-auto py-2">

        {{-- Dashboard --}}
        <div class="nav-item active" onclick="loadSection('dashboard')" id="nav-dashboard">
            <span class="nav-icon">📊</span>
            <span class="nav-label">Dashboard</span>
        </div>

        {{-- Empresa --}}
        <div class="nav-group-title group-label">EMPRESA</div>
        <div class="nav-item" onclick="loadSection('businesses')" id="nav-businesses">
            <span class="nav-icon">🏢</span><span class="nav-label">Negocios</span>
        </div>
        <div class="nav-item" onclick="loadSection('sucursales')" id="nav-sucursales">
            <span class="nav-icon">🏪</span><span class="nav-label">Sucursales</span>
        </div>
        <div class="nav-item" onclick="loadSection('dispositivos-pos')" id="nav-dispositivos-pos">
            <span class="nav-icon">🖥️</span><span class="nav-label">Dispositivos POS</span>
        </div>
        <div class="nav-item" onclick="loadSection('sesiones')" id="nav-sesiones">
            <span class="nav-icon">🔌</span><span class="nav-label">Sesiones</span>
        </div>

        {{-- Usuarios & Acceso --}}
        <div class="nav-group-title group-label">USUARIOS & ACCESO</div>
        <div class="nav-item" onclick="loadSection('users')" id="nav-users">
            <span class="nav-icon">👤</span><span class="nav-label">Usuarios</span>
        </div>
        <div class="nav-item" onclick="loadSection('roles')" id="nav-roles">
            <span class="nav-icon">🎭</span><span class="nav-label">Roles</span>
        </div>
        <div class="nav-item" onclick="loadSection('permisos')" id="nav-permisos">
            <span class="nav-icon">🔑</span><span class="nav-label">Permisos</span>
        </div>
        <div class="nav-item" onclick="loadSection('rol-permiso')" id="nav-rol-permiso">
            <span class="nav-icon">🔗</span><span class="nav-label">Rol-Permiso</span>
        </div>
        <div class="nav-item" onclick="loadSection('usuario-rol')" id="nav-usuario-rol">
            <span class="nav-icon">👥</span><span class="nav-label">Usuario-Rol</span>
        </div>

        {{-- SaaS --}}
        <div class="nav-group-title group-label">SAAS & SUSCRIPCIONES</div>
        <div class="nav-item" onclick="loadSection('planes-suscripcion')" id="nav-planes-suscripcion">
            <span class="nav-icon">💎</span><span class="nav-label">Planes</span>
        </div>
        <div class="nav-item" onclick="loadSection('estados-suscripcion')" id="nav-estados-suscripcion">
            <span class="nav-icon">📋</span><span class="nav-label">Estados Suscripción</span>
        </div>
        <div class="nav-item" onclick="loadSection('origenes-renovacion')" id="nav-origenes-renovacion">
            <span class="nav-icon">🔄</span><span class="nav-label">Orígenes Renovación</span>
        </div>
        <div class="nav-item" onclick="loadSection('suscripciones')" id="nav-suscripciones">
            <span class="nav-icon">📅</span><span class="nav-label">Suscripciones</span>
        </div>
        <div class="nav-item" onclick="loadSection('suscripcion-eventos')" id="nav-suscripcion-eventos">
            <span class="nav-icon">📝</span><span class="nav-label">Eventos Suscripción</span>
        </div>
        <div class="nav-item" onclick="loadSection('motivos-cancelacion')" id="nav-motivos-cancelacion">
            <span class="nav-icon">❌</span><span class="nav-label">Motivos Cancelación</span>
        </div>
        <div class="nav-item" onclick="loadSection('cancelaciones-suscripcion')" id="nav-cancelaciones-suscripcion">
            <span class="nav-icon">🚫</span><span class="nav-label">Cancelaciones</span>
        </div>
        <div class="nav-item" onclick="loadSection('metodos-pago-saas')" id="nav-metodos-pago-saas">
            <span class="nav-icon">💳</span><span class="nav-label">Métodos Pago SaaS</span>
        </div>
        <div class="nav-item" onclick="loadSection('pagos-suscripcion')" id="nav-pagos-suscripcion">
            <span class="nav-icon">💰</span><span class="nav-label">Pagos Suscripción</span>
        </div>
        <div class="nav-item" onclick="loadSection('facturas-saas')" id="nav-facturas-saas">
            <span class="nav-icon">🧾</span><span class="nav-label">Facturas SaaS</span>
        </div>

        {{-- Catálogo --}}
        <div class="nav-group-title group-label">CATÁLOGO & PRODUCTOS</div>
        <div class="nav-item" onclick="loadSection('categorias')" id="nav-categorias">
            <span class="nav-icon">🏷️</span><span class="nav-label">Categorías</span>
        </div>
        <div class="nav-item" onclick="loadSection('unidades-medida')" id="nav-unidades-medida">
            <span class="nav-icon">📏</span><span class="nav-label">Unidades de Medida</span>
        </div>
        <div class="nav-item" onclick="loadSection('productos')" id="nav-productos">
            <span class="nav-icon">📦</span><span class="nav-label">Productos</span>
        </div>
        <div class="nav-item" onclick="loadSection('variantes-producto')" id="nav-variantes-producto">
            <span class="nav-icon">🔀</span><span class="nav-label">Variantes</span>
        </div>
        <div class="nav-item" onclick="loadSection('precios-sucursal')" id="nav-precios-sucursal">
            <span class="nav-icon">💲</span><span class="nav-label">Precios Sucursal</span>
        </div>
        <div class="nav-item" onclick="loadSection('grupos-modificadores')" id="nav-grupos-modificadores">
            <span class="nav-icon">⚙️</span><span class="nav-label">Grupos Modificadores</span>
        </div>
        <div class="nav-item" onclick="loadSection('opciones-modificador')" id="nav-opciones-modificador">
            <span class="nav-icon">🎛️</span><span class="nav-label">Opciones Modificador</span>
        </div>
        <div class="nav-item" onclick="loadSection('producto-grupo-modificador')" id="nav-producto-grupo-modificador">
            <span class="nav-icon">🔧</span><span class="nav-label">Prod-Grupo Modificador</span>
        </div>
        <div class="nav-item" onclick="loadSection('recetas-insumos')" id="nav-recetas-insumos">
            <span class="nav-icon">🍳</span><span class="nav-label">Recetas e Insumos</span>
        </div>
        <div class="nav-item" onclick="loadSection('lotes-caducidad')" id="nav-lotes-caducidad">
            <span class="nav-icon">📆</span><span class="nav-label">Lotes Caducidad</span>
        </div>

        {{-- Compras --}}
        <div class="nav-group-title group-label">COMPRAS & PROVEEDORES</div>
        <div class="nav-item" onclick="loadSection('proveedores')" id="nav-proveedores">
            <span class="nav-icon">🚚</span><span class="nav-label">Proveedores</span>
        </div>
        <div class="nav-item" onclick="loadSection('estados-orden-compra')" id="nav-estados-orden-compra">
            <span class="nav-icon">📌</span><span class="nav-label">Estados Orden Compra</span>
        </div>
        <div class="nav-item" onclick="loadSection('ordenes-compra')" id="nav-ordenes-compra">
            <span class="nav-icon">🛒</span><span class="nav-label">Órdenes de Compra</span>
        </div>
        <div class="nav-item" onclick="loadSection('ordenes-compra-detalle')" id="nav-ordenes-compra-detalle">
            <span class="nav-icon">📄</span><span class="nav-label">Detalle Orden Compra</span>
        </div>

        {{-- Inventario --}}
        <div class="nav-group-title group-label">INVENTARIO & STOCK</div>
        <div class="nav-item" onclick="loadSection('stock-sucursal')" id="nav-stock-sucursal">
            <span class="nav-icon">🏗️</span><span class="nav-label">Stock Sucursal</span>
        </div>
        <div class="nav-item" onclick="loadSection('tipos-movimiento-inventario')" id="nav-tipos-movimiento-inventario">
            <span class="nav-icon">↔️</span><span class="nav-label">Tipos Movimiento</span>
        </div>
        <div class="nav-item" onclick="loadSection('movimientos-inventario')" id="nav-movimientos-inventario">
            <span class="nav-icon">📊</span><span class="nav-label">Movimientos</span>
        </div>

        {{-- Clientes --}}
        <div class="nav-group-title group-label">CLIENTES & CRÉDITO</div>
        <div class="nav-item" onclick="loadSection('clientes')" id="nav-clientes">
            <span class="nav-icon">🙋</span><span class="nav-label">Clientes</span>
        </div>
        <div class="nav-item" onclick="loadSection('abonos-credito-cliente')" id="nav-abonos-credito-cliente">
            <span class="nav-icon">💵</span><span class="nav-label">Abonos Crédito</span>
        </div>

        {{-- POS --}}
        <div class="nav-group-title group-label">OPERACIÓN POS</div>
        <div class="nav-item" onclick="loadSection('cajas')" id="nav-cajas">
            <span class="nav-icon">🗄️</span><span class="nav-label">Cajas</span>
        </div>
        <div class="nav-item" onclick="loadSection('turnos-caja')" id="nav-turnos-caja">
            <span class="nav-icon">⏱️</span><span class="nav-label">Turnos de Caja</span>
        </div>
        <div class="nav-item" onclick="loadSection('estados-mesa')" id="nav-estados-mesa">
            <span class="nav-icon">🟢</span><span class="nav-label">Estados Mesa</span>
        </div>
        <div class="nav-item" onclick="loadSection('mesas-areas')" id="nav-mesas-areas">
            <span class="nav-icon">🍽️</span><span class="nav-label">Mesas & Áreas</span>
        </div>
        <div class="nav-item" onclick="loadSection('estados-orden')" id="nav-estados-orden">
            <span class="nav-icon">🔖</span><span class="nav-label">Estados Orden</span>
        </div>
        <div class="nav-item" onclick="loadSection('series-folio')" id="nav-series-folio">
            <span class="nav-icon">🔢</span><span class="nav-label">Series Folio</span>
        </div>
        <div class="nav-item" onclick="loadSection('ordenes')" id="nav-ordenes">
            <span class="nav-icon">🧾</span><span class="nav-label">Órdenes</span>
        </div>
        <div class="nav-item" onclick="loadSection('orden-detalles')" id="nav-orden-detalles">
            <span class="nav-icon">📃</span><span class="nav-label">Detalles Orden</span>
        </div>
        <div class="nav-item" onclick="loadSection('orden-detalle-modificadores')" id="nav-orden-detalle-modificadores">
            <span class="nav-icon">✏️</span><span class="nav-label">Modificadores Detalle</span>
        </div>
        <div class="nav-item" onclick="loadSection('metodos-pago-pos')" id="nav-metodos-pago-pos">
            <span class="nav-icon">💴</span><span class="nav-label">Métodos Pago POS</span>
        </div>
        <div class="nav-item" onclick="loadSection('pagos-orden')" id="nav-pagos-orden">
            <span class="nav-icon">✅</span><span class="nav-label">Pagos de Orden</span>
        </div>

    </nav>

    {{-- Bottom: toggle & back --}}
    <div class="flex items-center justify-between px-3 py-3 border-t border-purple-500/10">
        <button onclick="toggleSidebar()" id="sidebar-toggle"
            class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-purple-500/10 transition-colors"
            title="Colapsar sidebar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(168,85,247,0.7)" stroke-width="2">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
        </button>
        <a href="/" class="nav-label text-xs text-purple-400/60 hover:text-purple-300 transition-colors flex items-center gap-1">
            <span>← POS</span>
        </a>
    </div>
</aside>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- MAIN LAYOUT --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<div id="main-layout">

    {{-- Admin Header --}}
    <header id="admin-header">
        <button onclick="toggleSidebar()" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-purple-500/10 transition-colors xl:hidden">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(168,85,247,0.8)" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
        </button>

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm">
            <span class="text-purple-400/50 font-medium">Admin</span>
            <span class="text-purple-500/30">/</span>
            <span id="breadcrumb-title" class="text-purple-200 font-semibold">Dashboard</span>
        </div>

        <div class="flex-1"></div>

        {{-- Search --}}
        <div class="relative hidden sm:block">
            <input type="text" id="search-input" placeholder="Buscar en tabla..." oninput="onSearch(this.value)">
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="rgba(168,85,247,0.5)" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
        </div>

        {{-- Create button --}}
        <button id="btn-create" onclick="openCreateModal()"
            class="hidden items-center gap-2 px-4 py-2 rounded-12 font-semibold text-sm text-white neon-glow-btn" style="border-radius:12px">
            <span>+</span>
            <span id="btn-create-label">Nuevo</span>
        </button>

        {{-- Refresh --}}
        <button onclick="refreshCurrentSection()" title="Refrescar"
            class="w-9 h-9 rounded-xl flex items-center justify-center hover:bg-purple-500/10 transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(168,85,247,0.7)" stroke-width="2">
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>
            </svg>
        </button>
    </header>

    {{-- Content area --}}
    <div id="content-area">

        {{-- ── DASHBOARD ─────────────────────────────────────────── --}}
        <div id="section-dashboard" class="section-panel">
            <h2 class="text-xl font-bold text-white mb-6">
                <span style="background:linear-gradient(135deg,#fff,#c084fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent">
                    Bienvenido al Panel de Administración
                </span>
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" id="dashboard-stats">
                <div class="stat-card" onclick="loadSection('businesses')" style="cursor:pointer">
                    <div class="text-3xl mb-2">🏢</div>
                    <div class="text-2xl font-bold text-white" id="stat-businesses">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Negocios</div>
                </div>
                <div class="stat-card" onclick="loadSection('users')" style="cursor:pointer">
                    <div class="text-3xl mb-2">👤</div>
                    <div class="text-2xl font-bold text-white" id="stat-users">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Usuarios</div>
                </div>
                <div class="stat-card" onclick="loadSection('productos')" style="cursor:pointer">
                    <div class="text-3xl mb-2">📦</div>
                    <div class="text-2xl font-bold text-white" id="stat-products">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Productos</div>
                </div>
                <div class="stat-card" onclick="loadSection('ordenes')" style="cursor:pointer">
                    <div class="text-3xl mb-2">🧾</div>
                    <div class="text-2xl font-bold text-white" id="stat-orders">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Órdenes</div>
                </div>
                <div class="stat-card" onclick="loadSection('clientes')" style="cursor:pointer">
                    <div class="text-3xl mb-2">🙋</div>
                    <div class="text-2xl font-bold text-white" id="stat-clients">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Clientes</div>
                </div>
                <div class="stat-card" onclick="loadSection('sucursales')" style="cursor:pointer">
                    <div class="text-3xl mb-2">🏪</div>
                    <div class="text-2xl font-bold text-white" id="stat-branches">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Sucursales</div>
                </div>
                <div class="stat-card" onclick="loadSection('suscripciones')" style="cursor:pointer">
                    <div class="text-3xl mb-2">💎</div>
                    <div class="text-2xl font-bold text-white" id="stat-subs">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Suscripciones</div>
                </div>
                <div class="stat-card" onclick="loadSection('proveedores')" style="cursor:pointer">
                    <div class="text-3xl mb-2">🚚</div>
                    <div class="text-2xl font-bold text-white" id="stat-suppliers">—</div>
                    <div class="text-xs text-purple-300/60 mt-1 font-medium">Proveedores</div>
                </div>
            </div>

            {{-- Quick access grid --}}
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-purple-300/60 uppercase tracking-widest mb-4">Acceso Rápido</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach([
                        ['icon'=>'🏢','label'=>'Negocios','key'=>'businesses'],
                        ['icon'=>'👤','label'=>'Usuarios','key'=>'users'],
                        ['icon'=>'📦','label'=>'Productos','key'=>'productos'],
                        ['icon'=>'🏷️','label'=>'Categorías','key'=>'categorias'],
                        ['icon'=>'🙋','label'=>'Clientes','key'=>'clientes'],
                        ['icon'=>'🧾','label'=>'Órdenes','key'=>'ordenes'],
                        ['icon'=>'🚚','label'=>'Proveedores','key'=>'proveedores'],
                        ['icon'=>'🗄️','label'=>'Cajas','key'=>'cajas'],
                        ['icon'=>'💎','label'=>'Planes','key'=>'planes-suscripcion'],
                        ['icon'=>'📊','label'=>'Stock','key'=>'stock-sucursal'],
                        ['icon'=>'🍽️','label'=>'Mesas','key'=>'mesas-areas'],
                        ['icon'=>'🔑','label'=>'Roles','key'=>'roles'],
                    ] as $item)
                    <button onclick="loadSection('{{ $item['key'] }}')"
                        class="stat-card flex flex-col items-center gap-2 py-4 hover:border-purple-500/40 cursor-pointer w-full text-center">
                        <span class="text-2xl">{{ $item['icon'] }}</span>
                        <span class="text-xs text-purple-200/70 font-medium">{{ $item['label'] }}</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── GENERIC TABLE SECTION ─────────────────────────────── --}}
        <div id="section-table" class="section-panel hidden">

            {{-- Table wrapper --}}
            <div class="rounded-2xl overflow-hidden" style="background:rgba(12,9,26,0.95);border:1px solid rgba(168,85,247,0.15)">

                {{-- Table controls bar --}}
                <div class="flex items-center justify-between px-4 py-3 border-b" style="border-color:rgba(168,85,247,0.12)">
                    <div class="flex items-center gap-3">
                        <span id="table-count" class="text-xs text-purple-400/60 font-medium"></span>
                        <div id="table-loading" class="hidden">
                            <div class="spinner" style="width:18px;height:18px;border-width:2px"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-purple-400/40">Por página:</span>
                        <select id="per-page-select" onchange="changePerPage(this.value)"
                            class="form-select text-xs px-2 py-1" style="width:auto;padding:4px 24px 4px 8px">
                            <option value="10">10</option>
                            <option value="20" selected>20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="admin-table" id="data-table">
                        <thead id="table-head"></thead>
                        <tbody id="table-body"></tbody>
                    </table>
                </div>

                {{-- Empty state --}}
                <div id="table-empty" class="empty-state hidden">
                    <div class="empty-icon">🌌</div>
                    <p>No se encontraron registros</p>
                </div>

                {{-- Pagination --}}
                <div id="pagination-bar"
                    class="flex items-center justify-between px-4 py-3 border-t" style="border-color:rgba(168,85,247,0.12)">
                    <span id="pagination-info" class="text-xs text-purple-400/50"></span>
                    <div id="pagination-btns" class="flex items-center gap-1.5 flex-wrap"></div>
                </div>
            </div>
        </div>

    </div>{{-- /content-area --}}
</div>{{-- /main-layout --}}

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- CRUD MODAL --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<div id="crud-modal" class="modal-overlay" onclick="handleOverlayClick(event)">
    <div class="modal-box" id="crud-modal-box">
        <div class="flex items-center justify-between mb-6">
            <h3 id="modal-title" class="text-lg font-bold text-white"></h3>
            <button onclick="closeModal()" class="w-8 h-8 rounded-xl hover:bg-red-500/15 flex items-center justify-center text-gray-400 hover:text-red-400 transition-all">✕</button>
        </div>
        <form id="crud-form" onsubmit="submitCrudForm(event)">
            <div id="form-fields-container"></div>
            <div id="form-api-error" class="hidden mb-4 p-3 rounded-12 text-sm" style="background:rgba(40,12,16,0.9);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;border-radius:12px"></div>
            <div class="flex items-center gap-3 mt-6 pt-4 border-t" style="border-color:rgba(168,85,247,0.12)">
                <button type="submit" id="modal-submit-btn" class="flex-1 neon-glow-btn py-2.5 rounded-xl font-semibold text-sm text-white flex items-center justify-center gap-2" style="border-radius:12px">
                    <span id="submit-spinner" class="hidden spinner" style="width:16px;height:16px;border-width:2px;border-top-color:white;border-color:rgba(255,255,255,0.3)"></span>
                    <span id="submit-label">Guardar</span>
                </button>
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 rounded-xl font-semibold text-sm border text-purple-300 hover:bg-purple-500/10 transition-all" style="border-color:rgba(168,85,247,0.25);border-radius:12px">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- DELETE CONFIRM MODAL --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<div id="delete-modal" class="modal-overlay" onclick="handleDeleteOverlayClick(event)">
    <div class="modal-box" style="max-width:400px">
        <div class="text-center mb-5">
            <div class="text-5xl mb-3">⚠️</div>
            <h3 class="text-lg font-bold text-white mb-2">¿Eliminar registro?</h3>
            <p class="text-sm text-purple-200/60" id="delete-confirm-text">Esta acción no se puede deshacer.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="confirmDelete()" id="btn-confirm-delete"
                class="flex-1 py-2.5 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-all"
                style="background:rgba(239,68,68,0.2);border:1px solid rgba(239,68,68,0.4);color:#fca5a5;border-radius:12px">
                <span id="delete-spinner" class="hidden spinner" style="width:14px;height:14px;border-width:2px;border-top-color:#fca5a5;border-color:rgba(252,165,165,0.3)"></span>
                Eliminar
            </button>
            <button onclick="closeDeleteModal()"
                class="flex-1 py-2.5 rounded-xl font-semibold text-sm transition-all"
                style="background:rgba(168,85,247,0.1);border:1px solid rgba(168,85,247,0.2);color:#c084fc;border-radius:12px">
                Cancelar
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- TOAST CONTAINER --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<div id="toast-container" class="fixed bottom-6 right-6 z-[200] flex flex-col gap-2 items-end pointer-events-none"></div>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- JAVASCRIPT ENGINE --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<script>
// ─────────────────────────────────────────────────────────────────────────────
// MODULE DEFINITIONS
// Each module maps to an API endpoint with its display columns and form fields
// ─────────────────────────────────────────────────────────────────────────────
const MODULES = {
  businesses: {
    title: 'Negocios', icon: '🏢', endpoint: '/api/v1/businesses',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'razon_social',label:'Razón Social'},{key:'rfc_tax_id',label:'RFC/Tax ID'},
      {key:'tipo_negocio',label:'Tipo',type:'badge'},{key:'moneda',label:'Moneda'},
      {key:'es_activo',label:'Activo',type:'bool'},{key:'created_at',label:'Creado',type:'date'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'razon_social',label:'Razón Social',type:'text'},
      {name:'rfc_tax_id',label:'RFC / Tax ID',type:'text'},
      {name:'tipo_negocio',label:'Tipo de Negocio',type:'select',required:true,options:['retail','restaurante','farmacia','servicios','mixto']},
      {name:'moneda',label:'Moneda (3 letras)',type:'text',placeholder:'MXN'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  sucursales: {
    title: 'Sucursales', icon: '🏪', endpoint: '/api/v1/sucursales',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_business',label:'Business ID',type:'id'},{key:'telefono',label:'Teléfono'},
      {key:'es_matriz',label:'Matriz',type:'bool'},{key:'es_activa',label:'Activa',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'direccion',label:'Dirección',type:'textarea'},
      {name:'telefono',label:'Teléfono',type:'text'},
      {name:'es_matriz',label:'Es Matriz',type:'toggle'},
      {name:'es_activa',label:'Activa',type:'toggle'},
    ],
  },
  'dispositivos-pos': {
    title: 'Dispositivos POS', icon: '🖥️', endpoint: '/api/v1/dispositivos-pos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_sucursal',label:'Sucursal ID',type:'id'},{key:'tipo',label:'Tipo'},
      {key:'uuid_dispositivo',label:'UUID'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'tipo',label:'Tipo',type:'select',options:['tablet','pc','movil','impresora']},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  sesiones: {
    title: 'Sesiones', icon: '🔌', endpoint: '/api/v1/sesiones',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_usuario',label:'Usuario ID',type:'id'},
      {key:'id_dispositivo',label:'Dispositivo ID',type:'id'},{key:'ip',label:'IP'},
      {key:'created_at',label:'Inicio',type:'date'},{key:'updated_at',label:'Última act.',type:'date'},
    ],
    fields: [
      {name:'id_usuario',label:'Usuario ID',type:'number',required:true},
      {name:'id_dispositivo',label:'Dispositivo ID',type:'number'},
      {name:'ip',label:'IP',type:'text'},
    ],
  },
  users: {
    title: 'Usuarios', icon: '👤', endpoint: '/api/v1/users',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'email',label:'Email'},{key:'id_business',label:'Business',type:'id'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'es_activo',label:'Activo',type:'bool'},
      {key:'created_at',label:'Creado',type:'date'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number'},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'email',label:'Email',type:'email',required:true},
      {name:'password',label:'Contraseña',type:'password',required:true,hint:'Mínimo 8 caracteres'},
      {name:'pin_acceso',label:'PIN de Acceso',type:'text',placeholder:'4-6 dígitos'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  roles: {
    title: 'Roles', icon: '🎭', endpoint: '/api/v1/roles',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'descripcion',label:'Descripción'},{key:'id_business',label:'Business',type:'id'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  permisos: {
    title: 'Permisos', icon: '🔑', endpoint: '/api/v1/permisos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'clave',label:'Clave'},{key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'clave',label:'Clave (slug)',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'rol-permiso': {
    title: 'Rol-Permiso', icon: '🔗', endpoint: '/api/v1/rol-permiso',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_rol',label:'Rol ID',type:'id'},
      {key:'id_permiso',label:'Permiso ID',type:'id'},{key:'created_at',label:'Creado',type:'date'},
    ],
    fields: [
      {name:'id_rol',label:'Rol ID',type:'number',required:true},
      {name:'id_permiso',label:'Permiso ID',type:'number',required:true},
    ],
  },
  'usuario-rol': {
    title: 'Usuario-Rol', icon: '👥', endpoint: '/api/v1/usuario-rol',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_usuario',label:'Usuario ID',type:'id'},
      {key:'id_rol',label:'Rol ID',type:'id'},{key:'created_at',label:'Creado',type:'date'},
    ],
    fields: [
      {name:'id_usuario',label:'Usuario ID',type:'number',required:true},
      {name:'id_rol',label:'Rol ID',type:'number',required:true},
    ],
  },
  'planes-suscripcion': {
    title: 'Planes de Suscripción', icon: '💎', endpoint: '/api/v1/planes-suscripcion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'precio',label:'Precio',type:'currency'},{key:'duracion_dias',label:'Duración (días)'},
      {key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'precio',label:'Precio',type:'number',required:true},
      {name:'duracion_dias',label:'Duración (días)',type:'number',required:true},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'estados-suscripcion': {
    title: 'Estados de Suscripción', icon: '📋', endpoint: '/api/v1/estados-suscripcion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'origenes-renovacion': {
    title: 'Orígenes de Renovación', icon: '🔄', endpoint: '/api/v1/origenes-renovacion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  suscripciones: {
    title: 'Suscripciones', icon: '📅', endpoint: '/api/v1/suscripciones',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_business',label:'Business',type:'id'},
      {key:'id_plan',label:'Plan',type:'id'},{key:'id_estado',label:'Estado',type:'id'},
      {key:'fecha_inicio',label:'Inicio',type:'date'},{key:'fecha_fin',label:'Fin',type:'date'},
      {key:'monto',label:'Monto',type:'currency'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_plan',label:'Plan ID',type:'number',required:true},
      {name:'id_estado',label:'Estado ID',type:'number',required:true},
      {name:'id_origen_renovacion',label:'Origen Renovación ID',type:'number'},
      {name:'fecha_inicio',label:'Fecha Inicio',type:'date',required:true},
      {name:'fecha_fin',label:'Fecha Fin',type:'date'},
      {name:'monto',label:'Monto',type:'number'},
    ],
  },
  'suscripcion-eventos': {
    title: 'Eventos de Suscripción', icon: '📝', endpoint: '/api/v1/suscripcion-eventos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_suscripcion',label:'Suscripción',type:'id'},
      {key:'tipo_evento',label:'Tipo'},{key:'descripcion',label:'Descripción'},
      {key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_suscripcion',label:'Suscripción ID',type:'number',required:true},
      {name:'tipo_evento',label:'Tipo Evento',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'motivos-cancelacion': {
    title: 'Motivos de Cancelación', icon: '❌', endpoint: '/api/v1/motivos-cancelacion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'cancelaciones-suscripcion': {
    title: 'Cancelaciones', icon: '🚫', endpoint: '/api/v1/cancelaciones-suscripcion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_suscripcion',label:'Suscripción',type:'id'},
      {key:'id_motivo',label:'Motivo',type:'id'},{key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_suscripcion',label:'Suscripción ID',type:'number',required:true},
      {name:'id_motivo',label:'Motivo ID',type:'number',required:true},
      {name:'comentario',label:'Comentario',type:'textarea'},
    ],
  },
  'metodos-pago-saas': {
    title: 'Métodos de Pago SaaS', icon: '💳', endpoint: '/api/v1/metodos-pago-saas',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'proveedor',label:'Proveedor'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'proveedor',label:'Proveedor',type:'text'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'pagos-suscripcion': {
    title: 'Pagos de Suscripción', icon: '💰', endpoint: '/api/v1/pagos-suscripcion',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_suscripcion',label:'Suscripción',type:'id'},
      {key:'id_metodo_pago',label:'Método',type:'id'},{key:'monto',label:'Monto',type:'currency'},
      {key:'fecha_pago',label:'Fecha Pago',type:'date'},{key:'referencia',label:'Referencia'},
    ],
    fields: [
      {name:'id_suscripcion',label:'Suscripción ID',type:'number',required:true},
      {name:'id_metodo_pago',label:'Método Pago ID',type:'number',required:true},
      {name:'monto',label:'Monto',type:'number',required:true},
      {name:'fecha_pago',label:'Fecha Pago',type:'date'},
      {name:'referencia',label:'Referencia',type:'text'},
    ],
  },
  'facturas-saas': {
    title: 'Facturas SaaS', icon: '🧾', endpoint: '/api/v1/facturas-saas',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_pago_suscripcion',label:'Pago ID',type:'id'},
      {key:'folio',label:'Folio'},{key:'uuid_fiscal',label:'UUID'},
      {key:'fecha',label:'Fecha',type:'date'},{key:'total',label:'Total',type:'currency'},
    ],
    fields: [
      {name:'id_pago_suscripcion',label:'Pago Suscripción ID',type:'number',required:true},
      {name:'folio',label:'Folio',type:'text',required:true},
      {name:'uuid_fiscal',label:'UUID Fiscal',type:'text'},
      {name:'fecha',label:'Fecha',type:'date'},
      {name:'total',label:'Total',type:'number'},
      {name:'xml',label:'XML',type:'textarea'},
    ],
  },
  categorias: {
    title: 'Categorías', icon: '🏷️', endpoint: '/api/v1/categorias',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_business',label:'Business',type:'id'},{key:'id_padre',label:'Padre ID',type:'id'},
      {key:'es_activa',label:'Activa',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_padre',label:'Categoría Padre ID',type:'number'},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
      {name:'es_activa',label:'Activa',type:'toggle'},
    ],
  },
  'unidades-medida': {
    title: 'Unidades de Medida', icon: '📏', endpoint: '/api/v1/unidades-medida',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'abreviatura',label:'Abreviatura'},{key:'id_business',label:'Business',type:'id'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'abreviatura',label:'Abreviatura',type:'text',required:true},
    ],
  },
  productos: {
    title: 'Productos', icon: '📦', endpoint: '/api/v1/productos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_business',label:'Business',type:'id'},{key:'id_categoria',label:'Categoría',type:'id'},
      {key:'id_unidad',label:'Unidad',type:'id'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_categoria',label:'Categoría ID',type:'number'},
      {name:'id_unidad',label:'Unidad Medida ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'variantes-producto': {
    title: 'Variantes de Producto', icon: '🔀', endpoint: '/api/v1/variantes-producto',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_producto',label:'Producto',type:'id'},{key:'sku',label:'SKU'},
      {key:'precio_base',label:'Precio',type:'currency'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_producto',label:'Producto ID',type:'number',required:true},
      {name:'nombre',label:'Nombre / Descripción variante',type:'text',required:true},
      {name:'sku',label:'SKU',type:'text'},
      {name:'precio_base',label:'Precio Base',type:'number'},
      {name:'costo',label:'Costo',type:'number'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'precios-sucursal': {
    title: 'Precios por Sucursal', icon: '💲', endpoint: '/api/v1/precios-sucursal',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_variante',label:'Variante',type:'id'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'precio',label:'Precio',type:'currency'},
    ],
    fields: [
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'precio',label:'Precio',type:'number',required:true},
    ],
  },
  'grupos-modificadores': {
    title: 'Grupos de Modificadores', icon: '⚙️', endpoint: '/api/v1/grupos-modificadores',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_business',label:'Business',type:'id'},
      {key:'seleccion_minima',label:'Mín.'},{key:'seleccion_maxima',label:'Máx.'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'seleccion_minima',label:'Selección Mínima',type:'number'},
      {name:'seleccion_maxima',label:'Selección Máxima',type:'number'},
      {name:'es_requerido',label:'Requerido',type:'toggle'},
    ],
  },
  'opciones-modificador': {
    title: 'Opciones de Modificador', icon: '🎛️', endpoint: '/api/v1/opciones-modificador',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_grupo',label:'Grupo',type:'id'},{key:'precio_adicional',label:'Precio +',type:'currency'},
      {key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_grupo',label:'Grupo Modificador ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'precio_adicional',label:'Precio Adicional',type:'number'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'producto-grupo-modificador': {
    title: 'Producto-Grupo Modificador', icon: '🔧', endpoint: '/api/v1/producto-grupo-modificador',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_producto',label:'Producto',type:'id'},
      {key:'id_grupo_modificador',label:'Grupo Mod.',type:'id'},
    ],
    fields: [
      {name:'id_producto',label:'Producto ID',type:'number',required:true},
      {name:'id_grupo_modificador',label:'Grupo Modificador ID',type:'number',required:true},
    ],
  },
  'recetas-insumos': {
    title: 'Recetas e Insumos', icon: '🍳', endpoint: '/api/v1/recetas-insumos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_producto_resultado',label:'Producto Result.',type:'id'},
      {key:'id_insumo',label:'Insumo ID',type:'id'},{key:'cantidad',label:'Cantidad'},
      {key:'id_unidad',label:'Unidad',type:'id'},
    ],
    fields: [
      {name:'id_producto_resultado',label:'Producto Resultado ID',type:'number',required:true},
      {name:'id_insumo',label:'Insumo (Variante) ID',type:'number',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
      {name:'id_unidad',label:'Unidad Medida ID',type:'number'},
    ],
  },
  'lotes-caducidad': {
    title: 'Lotes de Caducidad', icon: '📆', endpoint: '/api/v1/lotes-caducidad',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_variante',label:'Variante',type:'id'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'numero_lote',label:'Lote'},
      {key:'fecha_caducidad',label:'Caducidad',type:'date'},{key:'cantidad',label:'Cantidad'},
    ],
    fields: [
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'numero_lote',label:'Número de Lote',type:'text',required:true},
      {name:'fecha_caducidad',label:'Fecha de Caducidad',type:'date',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
    ],
  },
  proveedores: {
    title: 'Proveedores', icon: '🚚', endpoint: '/api/v1/proveedores',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'rfc',label:'RFC'},{key:'email',label:'Email'},
      {key:'telefono',label:'Teléfono'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'rfc',label:'RFC',type:'text'},
      {name:'email',label:'Email',type:'email'},
      {name:'telefono',label:'Teléfono',type:'text'},
      {name:'contacto',label:'Contacto',type:'text'},
      {name:'direccion',label:'Dirección',type:'textarea'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'estados-orden-compra': {
    title: 'Estados Orden de Compra', icon: '📌', endpoint: '/api/v1/estados-orden-compra',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'ordenes-compra': {
    title: 'Órdenes de Compra', icon: '🛒', endpoint: '/api/v1/ordenes-compra',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'folio',label:'Folio'},
      {key:'id_proveedor',label:'Proveedor',type:'id'},{key:'id_sucursal',label:'Sucursal',type:'id'},
      {key:'id_estado',label:'Estado',type:'id'},{key:'total',label:'Total',type:'currency'},
      {key:'fecha',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'id_proveedor',label:'Proveedor ID',type:'number',required:true},
      {name:'id_estado',label:'Estado ID',type:'number',required:true},
      {name:'folio',label:'Folio',type:'text',required:true},
      {name:'fecha',label:'Fecha',type:'date'},
      {name:'total',label:'Total',type:'number'},
      {name:'notas',label:'Notas',type:'textarea'},
    ],
  },
  'ordenes-compra-detalle': {
    title: 'Detalle Orden de Compra', icon: '📄', endpoint: '/api/v1/ordenes-compra-detalle',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_orden_compra',label:'Orden',type:'id'},
      {key:'id_variante',label:'Variante',type:'id'},{key:'cantidad',label:'Cantidad'},
      {key:'precio_unitario',label:'P. Unitario',type:'currency'},{key:'subtotal',label:'Subtotal',type:'currency'},
    ],
    fields: [
      {name:'id_orden_compra',label:'Orden Compra ID',type:'number',required:true},
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
      {name:'precio_unitario',label:'Precio Unitario',type:'number',required:true},
      {name:'subtotal',label:'Subtotal',type:'number'},
    ],
  },
  'stock-sucursal': {
    title: 'Stock por Sucursal', icon: '🏗️', endpoint: '/api/v1/stock-sucursal',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_variante',label:'Variante',type:'id'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'cantidad',label:'Cantidad'},
      {key:'cantidad_minima',label:'Mín.'},{key:'updated_at',label:'Actualizado',type:'date'},
    ],
    fields: [
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
      {name:'cantidad_minima',label:'Cantidad Mínima (alerta)',type:'number'},
    ],
  },
  'tipos-movimiento-inventario': {
    title: 'Tipos de Movimiento', icon: '↔️', endpoint: '/api/v1/tipos-movimiento-inventario',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'tipo',label:'Tipo (+/-)'},{key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'tipo',label:'Tipo',type:'select',required:true,options:['entrada','salida','ajuste','traspaso']},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'movimientos-inventario': {
    title: 'Movimientos de Inventario', icon: '📊', endpoint: '/api/v1/movimientos-inventario',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_variante',label:'Variante',type:'id'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'id_tipo',label:'Tipo',type:'id'},
      {key:'cantidad',label:'Cantidad'},{key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'id_tipo_movimiento',label:'Tipo Movimiento ID',type:'number',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
      {name:'referencia',label:'Referencia',type:'text'},
      {name:'notas',label:'Notas',type:'textarea'},
    ],
  },
  clientes: {
    title: 'Clientes', icon: '🙋', endpoint: '/api/v1/clientes',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'telefono',label:'Teléfono'},{key:'email',label:'Email'},
      {key:'rfc',label:'RFC'},{key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'telefono',label:'Teléfono',type:'text'},
      {name:'email',label:'Email',type:'email'},
      {name:'rfc',label:'RFC',type:'text'},
      {name:'limite_credito',label:'Límite de Crédito',type:'number'},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'abonos-credito-cliente': {
    title: 'Abonos a Crédito', icon: '💵', endpoint: '/api/v1/abonos-credito-cliente',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_cliente',label:'Cliente',type:'id'},
      {key:'monto',label:'Monto',type:'currency'},{key:'referencia',label:'Referencia'},
      {key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_cliente',label:'Cliente ID',type:'number',required:true},
      {name:'monto',label:'Monto',type:'number',required:true},
      {name:'referencia',label:'Referencia',type:'text'},
      {name:'notas',label:'Notas',type:'textarea'},
    ],
  },
  cajas: {
    title: 'Cajas', icon: '🗄️', endpoint: '/api/v1/cajas',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'es_activa',label:'Activa',type:'bool'},
    ],
    fields: [
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'es_activa',label:'Activa',type:'toggle'},
    ],
  },
  'turnos-caja': {
    title: 'Turnos de Caja', icon: '⏱️', endpoint: '/api/v1/turnos-caja',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_caja',label:'Caja',type:'id'},
      {key:'id_usuario',label:'Usuario',type:'id'},{key:'fondo_inicial',label:'Fondo Ini.',type:'currency'},
      {key:'created_at',label:'Apertura',type:'date'},{key:'updated_at',label:'Cierre',type:'date'},
    ],
    fields: [
      {name:'id_caja',label:'Caja ID',type:'number',required:true},
      {name:'id_usuario',label:'Usuario ID',type:'number',required:true},
      {name:'fondo_inicial',label:'Fondo Inicial',type:'number',required:true},
    ],
  },
  'estados-mesa': {
    title: 'Estados de Mesa', icon: '🟢', endpoint: '/api/v1/estados-mesa',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'color',label:'Color'},{key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'color',label:'Color (hex)',type:'text',placeholder:'#ffffff'},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'mesas-areas': {
    title: 'Mesas & Áreas', icon: '🍽️', endpoint: '/api/v1/mesas-areas',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'capacidad',label:'Capacidad'},
      {key:'id_estado',label:'Estado',type:'id'},
    ],
    fields: [
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'id_estado',label:'Estado Mesa ID',type:'number',required:true},
      {name:'nombre',label:'Nombre/Número',type:'text',required:true},
      {name:'capacidad',label:'Capacidad',type:'number'},
      {name:'area',label:'Área/Zona',type:'text'},
    ],
  },
  'estados-orden': {
    title: 'Estados de Orden', icon: '🔖', endpoint: '/api/v1/estados-orden',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'color',label:'Color'},{key:'descripcion',label:'Descripción'},
    ],
    fields: [
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'color',label:'Color (hex)',type:'text',placeholder:'#ffffff'},
      {name:'descripcion',label:'Descripción',type:'textarea'},
    ],
  },
  'series-folio': {
    title: 'Series de Folio', icon: '🔢', endpoint: '/api/v1/series-folio',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'id_sucursal',label:'Sucursal',type:'id'},{key:'prefijo',label:'Prefijo'},
      {key:'consecutivo_actual',label:'Consecutivo'},
    ],
    fields: [
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'prefijo',label:'Prefijo',type:'text'},
      {name:'consecutivo_actual',label:'Consecutivo Actual',type:'number'},
      {name:'padding',label:'Padding (ceros)',type:'number'},
    ],
  },
  ordenes: {
    title: 'Órdenes', icon: '🧾', endpoint: '/api/v1/ordenes',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'folio',label:'Folio'},
      {key:'tipo_servicio',label:'Tipo',type:'badge'},{key:'id_sucursal',label:'Sucursal',type:'id'},
      {key:'id_estado',label:'Estado',type:'id'},{key:'total',label:'Total',type:'currency'},
      {key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'id_sucursal',label:'Sucursal ID',type:'number',required:true},
      {name:'id_usuario',label:'Usuario ID',type:'number',required:true},
      {name:'id_estado',label:'Estado Orden ID',type:'number',required:true},
      {name:'folio',label:'Folio',type:'text',required:true},
      {name:'tipo_servicio',label:'Tipo Servicio',type:'select',required:true,options:['mostrador','para_llevar','mesa','delivery']},
      {name:'id_cliente',label:'Cliente ID (opcional)',type:'number'},
      {name:'id_mesa',label:'Mesa ID (opcional)',type:'number'},
      {name:'subtotal',label:'Subtotal',type:'number',required:true},
      {name:'impuestos',label:'Impuestos',type:'number',required:true},
      {name:'total',label:'Total',type:'number',required:true},
    ],
  },
  'orden-detalles': {
    title: 'Detalles de Orden', icon: '📃', endpoint: '/api/v1/orden-detalles',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_orden',label:'Orden',type:'id'},
      {key:'id_variante',label:'Variante',type:'id'},{key:'cantidad',label:'Cantidad'},
      {key:'precio_unitario',label:'P. Unit.',type:'currency'},{key:'subtotal',label:'Subtotal',type:'currency'},
    ],
    fields: [
      {name:'id_orden',label:'Orden ID',type:'number',required:true},
      {name:'id_variante',label:'Variante ID',type:'number',required:true},
      {name:'cantidad',label:'Cantidad',type:'number',required:true},
      {name:'precio_unitario',label:'Precio Unitario',type:'number',required:true},
      {name:'subtotal',label:'Subtotal',type:'number'},
      {name:'notas',label:'Notas del ítem',type:'text'},
    ],
  },
  'orden-detalle-modificadores': {
    title: 'Modificadores por Detalle', icon: '✏️', endpoint: '/api/v1/orden-detalle-modificadores',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_orden_detalle',label:'Detalle',type:'id'},
      {key:'id_opcion_modificador',label:'Opción Mod.',type:'id'},{key:'precio_aplicado',label:'Precio',type:'currency'},
    ],
    fields: [
      {name:'id_orden_detalle',label:'Detalle Orden ID',type:'number',required:true},
      {name:'id_opcion_modificador',label:'Opción Modificador ID',type:'number',required:true},
      {name:'precio_aplicado',label:'Precio Aplicado',type:'number'},
    ],
  },
  'metodos-pago-pos': {
    title: 'Métodos de Pago POS', icon: '💴', endpoint: '/api/v1/metodos-pago-pos',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'nombre',label:'Nombre'},
      {key:'tipo',label:'Tipo'},{key:'id_business',label:'Business',type:'id'},
      {key:'es_activo',label:'Activo',type:'bool'},
    ],
    fields: [
      {name:'id_business',label:'Business ID',type:'number',required:true},
      {name:'nombre',label:'Nombre',type:'text',required:true},
      {name:'tipo',label:'Tipo',type:'select',required:true,options:['efectivo','tarjeta','transferencia','credito','otro']},
      {name:'es_activo',label:'Activo',type:'toggle'},
    ],
  },
  'pagos-orden': {
    title: 'Pagos de Orden', icon: '✅', endpoint: '/api/v1/pagos-orden',
    columns: [
      {key:'id',label:'ID',type:'id'},{key:'id_orden',label:'Orden',type:'id'},
      {key:'id_metodo_pago',label:'Método',type:'id'},{key:'monto',label:'Monto',type:'currency'},
      {key:'referencia',label:'Referencia'},{key:'created_at',label:'Fecha',type:'date'},
    ],
    fields: [
      {name:'id_orden',label:'Orden ID',type:'number',required:true},
      {name:'id_metodo_pago',label:'Método Pago ID',type:'number',required:true},
      {name:'monto',label:'Monto',type:'number',required:true},
      {name:'referencia',label:'Referencia',type:'text'},
      {name:'cambio',label:'Cambio',type:'number'},
    ],
  },
};

// ─────────────────────────────────────────────────────────────────────────────
// STATE
// ─────────────────────────────────────────────────────────────────────────────
let currentSection = 'dashboard';
let currentPage = 1;
let currentPerPage = 20;
let currentSearch = '';
let currentSortBy = 'id';
let currentSortDir = 'asc';
let pendingDeleteId = null;
let editingId = null;
let searchTimer = null;
let sidebarCollapsed = false;

// ─────────────────────────────────────────────────────────────────────────────
// SIDEBAR
// ─────────────────────────────────────────────────────────────────────────────
function toggleSidebar() {
    sidebarCollapsed = !sidebarCollapsed;
    document.getElementById('sidebar').classList.toggle('collapsed', sidebarCollapsed);
    document.getElementById('main-layout').classList.toggle('sidebar-collapsed', sidebarCollapsed);
    const toggle = document.getElementById('sidebar-toggle');
    if (toggle) toggle.style.transform = sidebarCollapsed ? 'rotate(180deg)' : '';
}

// ─────────────────────────────────────────────────────────────────────────────
// NAVIGATION
// ─────────────────────────────────────────────────────────────────────────────
function loadSection(key) {
    // Update nav active state
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    const navEl = document.getElementById('nav-' + key);
    if (navEl) navEl.classList.add('active');

    currentSection = key;
    currentPage = 1;
    currentSearch = '';
    document.getElementById('search-input').value = '';

    if (key === 'dashboard') {
        document.getElementById('section-dashboard').classList.remove('hidden');
        document.getElementById('section-table').classList.add('hidden');
        document.getElementById('breadcrumb-title').textContent = 'Dashboard';
        document.getElementById('btn-create').classList.add('hidden');
        document.getElementById('btn-create').classList.remove('flex');
        return;
    }

    const mod = MODULES[key];
    if (!mod) return;

    document.getElementById('section-dashboard').classList.add('hidden');
    document.getElementById('section-table').classList.remove('hidden');
    document.getElementById('breadcrumb-title').textContent = mod.title;
    document.getElementById('btn-create-label').textContent = 'Nuevo ' + mod.title.split(' ')[0];
    document.getElementById('btn-create').classList.remove('hidden');
    document.getElementById('btn-create').classList.add('flex');

    fetchTableData();
}

// ─────────────────────────────────────────────────────────────────────────────
// TABLE DATA
// ─────────────────────────────────────────────────────────────────────────────
async function fetchTableData() {
    if (currentSection === 'dashboard') return;
    const mod = MODULES[currentSection];
    if (!mod) return;

    const tbody = document.getElementById('table-body');
    const thead = document.getElementById('table-head');
    const loadingEl = document.getElementById('table-loading');
    const emptyEl = document.getElementById('table-empty');
    const countEl = document.getElementById('table-count');

    loadingEl.classList.remove('hidden');
    emptyEl.classList.add('hidden');

    const params = new URLSearchParams({
        page: currentPage,
        per_page: currentPerPage,
        sort_by: currentSortBy,
        sort_dir: currentSortDir,
    });
    if (currentSearch) params.append('search', currentSearch);

    try {
        const res = await fetch(mod.endpoint + '?' + params.toString());
        const json = await res.json();
        loadingEl.classList.add('hidden');

        const data = json.data;
        let rows = [];
        let total = 0;
        let lastPage = 1;
        let from = 0;
        let to = 0;

        if (data && data.data) {
            rows = data.data;
            total = data.total;
            lastPage = data.last_page;
            from = data.from || 0;
            to = data.to || 0;
        } else if (Array.isArray(data)) {
            rows = data;
            total = rows.length;
            from = 1;
            to = rows.length;
        }

        countEl.textContent = total + ' registros';

        // Render header
        thead.innerHTML = `<tr>${mod.columns.map(col => `
            <th onclick="sortBy('${col.key}')" class="${currentSortBy === col.key ? 'text-purple-300' : ''}">
                ${col.label} ${currentSortBy === col.key ? (currentSortDir === 'asc' ? '↑' : '↓') : ''}
            </th>
        `).join('')}<th>Acciones</th></tr>`;

        // Render rows
        if (!rows.length) {
            tbody.innerHTML = '';
            emptyEl.classList.remove('hidden');
        } else {
            emptyEl.classList.add('hidden');
            tbody.innerHTML = rows.map(row => `
                <tr>
                    ${mod.columns.map(col => `<td class="${col.type === 'id' ? 'id-cell' : ''}">${renderCell(row[col.key], col.type)}</td>`).join('')}
                    <td class="whitespace-nowrap">
                        <button class="btn-edit" onclick="openEditModal(${row.id})">✏️ Editar</button>
                        <button class="btn-delete" onclick="openDeleteModal(${row.id}, '${escHtml(String(row[mod.columns[1]?.key] || row.id))}')">🗑️</button>
                    </td>
                </tr>
            `).join('');
        }

        // Pagination
        renderPagination(currentPage, lastPage, from, to, total);

    } catch (e) {
        loadingEl.classList.add('hidden');
        toast('Error al cargar datos: ' + e.message, 'error');
    }
}

function renderCell(value, type) {
    if (value === null || value === undefined) return '<span class="text-purple-400/30">—</span>';
    switch (type) {
        case 'bool':
            return value
                ? '<span class="badge-active">✓ Sí</span>'
                : '<span class="badge-inactive">✗ No</span>';
        case 'currency':
            return '$' + Number(value).toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        case 'date':
            if (!value) return '<span class="text-purple-400/30">—</span>';
            return new Date(value).toLocaleDateString('es-MX', {day:'2-digit',month:'short',year:'numeric'});
        case 'badge':
            return `<span class="badge-purple">${value}</span>`;
        default:
            return escHtml(String(value));
    }
}

function sortBy(key) {
    if (currentSortBy === key) {
        currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
    } else {
        currentSortBy = key;
        currentSortDir = 'asc';
    }
    fetchTableData();
}

function changePerPage(val) {
    currentPerPage = parseInt(val);
    currentPage = 1;
    fetchTableData();
}

function onSearch(val) {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        currentSearch = val;
        currentPage = 1;
        fetchTableData();
    }, 400);
}

function refreshCurrentSection() {
    if (currentSection === 'dashboard') loadDashboardStats();
    else fetchTableData();
}

// ─────────────────────────────────────────────────────────────────────────────
// PAGINATION
// ─────────────────────────────────────────────────────────────────────────────
function renderPagination(page, lastPage, from, to, total) {
    document.getElementById('pagination-info').textContent =
        from && to ? `Mostrando ${from}–${to} de ${total}` : '';

    const container = document.getElementById('pagination-btns');
    const pages = [];

    pages.push({ label: '←', page: page - 1, disabled: page <= 1 });

    const delta = 2;
    for (let i = Math.max(1, page - delta); i <= Math.min(lastPage, page + delta); i++) {
        pages.push({ label: i, page: i, active: i === page });
    }
    if (page + delta < lastPage) {
        pages.push({ label: '...', page: null });
        pages.push({ label: lastPage, page: lastPage });
    }

    pages.push({ label: '→', page: page + 1, disabled: page >= lastPage });

    container.innerHTML = pages.map(p => {
        if (!p.page && p.label === '...')
            return `<span class="text-purple-400/30 px-1">…</span>`;
        const disabled = p.disabled ? 'disabled' : '';
        const active = p.active ? 'active' : '';
        return `<button class="page-btn ${active}" onclick="goToPage(${p.page})" ${disabled}>${p.label}</button>`;
    }).join('');
}

function goToPage(page) {
    if (!page) return;
    currentPage = page;
    fetchTableData();
}

// ─────────────────────────────────────────────────────────────────────────────
// CRUD MODAL
// ─────────────────────────────────────────────────────────────────────────────
function openCreateModal() {
    editingId = null;
    const mod = MODULES[currentSection];
    if (!mod) return;
    document.getElementById('modal-title').textContent = 'Nuevo: ' + mod.title;
    document.getElementById('submit-label').textContent = 'Crear registro';
    renderFormFields(mod.fields, null);
    clearFormErrors();
    document.getElementById('crud-modal').classList.add('open');
}

async function openEditModal(id) {
    const mod = MODULES[currentSection];
    if (!mod) return;
    editingId = id;
    document.getElementById('modal-title').textContent = 'Editar #' + id + ' — ' + mod.title;
    document.getElementById('submit-label').textContent = 'Guardar cambios';
    clearFormErrors();
    document.getElementById('crud-modal').classList.add('open');

    // Show loading in form
    document.getElementById('form-fields-container').innerHTML = `
        <div class="flex items-center justify-center py-12">
            <div class="spinner"></div>
        </div>`;

    try {
        const res = await fetch(mod.endpoint + '/' + id);
        const json = await res.json();
        const record = json.data || json;
        renderFormFields(mod.fields, record);
    } catch (e) {
        toast('Error al cargar registro', 'error');
        closeModal();
    }
}

function renderFormFields(fields, record) {
    const container = document.getElementById('form-fields-container');
    container.innerHTML = fields.map(field => {
        const val = record ? (record[field.name] !== null && record[field.name] !== undefined ? record[field.name] : '') : '';
        return renderField(field, val);
    }).join('');
}

function renderField(field, value) {
    let input = '';

    if (field.type === 'toggle') {
        const checked = value == 1 || value === true || value === 'true' ? 'checked' : '';
        input = `
            <label class="toggle-label">
                <span class="toggle-switch">
                    <input type="checkbox" id="field_${field.name}" name="${field.name}" value="1" ${checked}>
                    <span class="toggle-track"></span>
                    <span class="toggle-thumb"></span>
                </span>
                <span class="text-sm text-purple-200/70">${value == 1 || value === true ? 'Habilitado' : 'Deshabilitado'}</span>
            </label>`;
    } else if (field.type === 'select') {
        const opts = field.options.map(o => `<option value="${o}" ${value == o ? 'selected' : ''}>${o}</option>`).join('');
        input = `<select id="field_${field.name}" name="${field.name}" class="form-select" ${field.required ? 'required' : ''}>
            <option value="">— Seleccionar —</option>${opts}</select>`;
    } else if (field.type === 'textarea') {
        input = `<textarea id="field_${field.name}" name="${field.name}" class="form-input form-textarea" rows="3" placeholder="${field.placeholder || ''}">${escHtml(String(value))}</textarea>`;
    } else {
        input = `<input type="${field.type || 'text'}" id="field_${field.name}" name="${field.name}"
            class="form-input" value="${escHtml(String(value))}"
            placeholder="${field.placeholder || ''}"
            ${field.required ? 'required' : ''}>`;
    }

    return `
        <div class="form-group">
            <label class="form-label" for="field_${field.name}">
                ${field.label}${field.required ? ' <span style="color:#f87171">*</span>' : ''}
            </label>
            ${input}
            ${field.hint ? `<p class="form-error" style="color:rgba(192,132,252,0.6)">${field.hint}</p>` : ''}
            <p class="form-error hidden" id="error_${field.name}"></p>
        </div>`;
}

async function submitCrudForm(e) {
    e.preventDefault();
    const mod = MODULES[currentSection];
    if (!mod) return;

    clearFormErrors();

    // Collect form data
    const formData = {};
    mod.fields.forEach(field => {
        const el = document.getElementById('field_' + field.name);
        if (!el) return;
        if (field.type === 'toggle') {
            formData[field.name] = el.checked ? 1 : 0;
        } else {
            formData[field.name] = el.value;
        }
    });

    const isEdit = editingId !== null;
    const url = isEdit ? `${mod.endpoint}/${editingId}` : mod.endpoint;
    const method = isEdit ? 'PUT' : 'POST';

    const submitBtn = document.getElementById('modal-submit-btn');
    const spinner = document.getElementById('submit-spinner');
    const label = document.getElementById('submit-label');
    submitBtn.disabled = true;
    spinner.classList.remove('hidden');
    label.textContent = isEdit ? 'Guardando...' : 'Creando...';

    try {
        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(formData),
        });
        const json = await res.json();

        if (res.ok && json.success !== false) {
            toast(json.message || (isEdit ? 'Registro actualizado' : 'Registro creado'), 'success');
            closeModal();
            fetchTableData();
        } else if (json.errors) {
            // Validation errors
            Object.entries(json.errors).forEach(([field, msgs]) => {
                const errEl = document.getElementById('error_' + field);
                const inputEl = document.getElementById('field_' + field);
                if (errEl) { errEl.textContent = msgs[0]; errEl.classList.remove('hidden'); }
                if (inputEl) inputEl.classList.add('error');
            });
        } else {
            const errBox = document.getElementById('form-api-error');
            errBox.textContent = json.message || 'Error al procesar la solicitud';
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        toast('Error de red: ' + err.message, 'error');
    } finally {
        submitBtn.disabled = false;
        spinner.classList.add('hidden');
        label.textContent = isEdit ? 'Guardar cambios' : 'Crear registro';
    }
}

function closeModal() {
    document.getElementById('crud-modal').classList.remove('open');
    editingId = null;
}

function handleOverlayClick(e) {
    if (e.target === document.getElementById('crud-modal')) closeModal();
}

function clearFormErrors() {
    document.querySelectorAll('.form-error').forEach(el => { el.textContent = ''; el.classList.add('hidden'); });
    document.querySelectorAll('.form-input.error').forEach(el => el.classList.remove('error'));
    document.getElementById('form-api-error').classList.add('hidden');
}

// ─────────────────────────────────────────────────────────────────────────────
// DELETE MODAL
// ─────────────────────────────────────────────────────────────────────────────
function openDeleteModal(id, label) {
    pendingDeleteId = id;
    document.getElementById('delete-confirm-text').textContent = `¿Eliminar "${label}" (ID: ${id})? Esta acción no se puede deshacer.`;
    document.getElementById('delete-modal').classList.add('open');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.remove('open');
    pendingDeleteId = null;
}

function handleDeleteOverlayClick(e) {
    if (e.target === document.getElementById('delete-modal')) closeDeleteModal();
}

async function confirmDelete() {
    if (!pendingDeleteId) return;
    const mod = MODULES[currentSection];
    if (!mod) return;

    const btn = document.getElementById('btn-confirm-delete');
    const spinner = document.getElementById('delete-spinner');
    btn.disabled = true;
    spinner.classList.remove('hidden');

    try {
        const res = await fetch(`${mod.endpoint}/${pendingDeleteId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });
        const json = await res.json();

        if (res.ok && json.success !== false) {
            toast(json.message || 'Registro eliminado exitosamente', 'success');
            closeDeleteModal();
            fetchTableData();
        } else {
            toast(json.message || 'Error al eliminar', 'error');
        }
    } catch (err) {
        toast('Error de red: ' + err.message, 'error');
    } finally {
        btn.disabled = false;
        spinner.classList.add('hidden');
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// DASHBOARD STATS
// ─────────────────────────────────────────────────────────────────────────────
async function loadDashboardStats() {
    const stats = [
        { id: 'stat-businesses', endpoint: '/api/v1/businesses' },
        { id: 'stat-users', endpoint: '/api/v1/users' },
        { id: 'stat-products', endpoint: '/api/v1/productos' },
        { id: 'stat-orders', endpoint: '/api/v1/ordenes' },
        { id: 'stat-clients', endpoint: '/api/v1/clientes' },
        { id: 'stat-branches', endpoint: '/api/v1/sucursales' },
        { id: 'stat-subs', endpoint: '/api/v1/suscripciones' },
        { id: 'stat-suppliers', endpoint: '/api/v1/proveedores' },
    ];

    for (const s of stats) {
        fetch(s.endpoint + '?per_page=1')
            .then(r => r.json())
            .then(json => {
                const el = document.getElementById(s.id);
                if (!el) return;
                const total = json.data?.total ?? json.data?.length ?? '—';
                el.textContent = total;
            })
            .catch(() => {});
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// TOASTS
// ─────────────────────────────────────────────────────────────────────────────
function toast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const icons = { success: '✅', error: '❌', info: 'ℹ️' };
    const el = document.createElement('div');
    el.className = `toast toast-${type} pointer-events-auto`;
    el.innerHTML = `<span>${icons[type]}</span><span>${escHtml(message)}</span>`;
    container.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(40px)';
        el.style.transition = 'all 0.3s ease';
        setTimeout(() => el.remove(), 300);
    }, 3500);
}

// ─────────────────────────────────────────────────────────────────────────────
// UTILS
// ─────────────────────────────────────────────────────────────────────────────
function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Keyboard shortcuts
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeModal();
        closeDeleteModal();
    }
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('search-input').focus();
    }
});

// ─────────────────────────────────────────────────────────────────────────────
// INIT
// ─────────────────────────────────────────────────────────────────────────────
loadDashboardStats();
</script>

</body>
</html>
