<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
		<img src="{{ asset('images/logo.svg') }}" alt="Logo" style="width:160px; height:45px;">
    </a>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('/home') }}" class="brand-link text-center">
        <img src="{{ asset('images/logo.svg') }}" alt="VentasPro" style="width:150px;height:40px;">
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ url('/home') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Panel de Control</p>
                    </a>
                </li>
                {{-- VENTAS --}}
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Ventas <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('facturas.index') }}" class="nav-link">
                                <i class="fas fa-file-invoice nav-icon"></i><p>Facturas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('facturas.create') }}" class="nav-link">
                                <i class="fas fa-plus-circle nav-icon"></i><p>Nueva Venta</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- PARÁMETROS --}}
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Parámetros <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('clientes.index') }}" class="nav-link">
                                <i class="fas fa-users nav-icon"></i><p>Clientes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('productos.index') }}" class="nav-link">
                                <i class="fas fa-box nav-icon"></i><p>Productos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('metodo_pagos.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-credit-card"></i> <p>Metodo de Pago</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pagos.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-wallet"></i> <p>Pagos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('facturas.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-cash-register"></i> <p>Facturas</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
</aside>