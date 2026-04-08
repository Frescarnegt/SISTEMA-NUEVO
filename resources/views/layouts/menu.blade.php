
<li class="nav-item">
    <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Users</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Users</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('logErrores.index') }}" class="nav-link {{ Request::is('logErrores*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Log Errores</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('transactionTypes.index') }}" class="nav-link {{ Request::is('transactionTypes*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Transaction Types</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('transactions.index') }}" class="nav-link {{ Request::is('transactions*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Transactions</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('customers.index') }}" class="nav-link {{ Request::is('customers*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Customers</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('roles.index') }}" class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Roles</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('permissions.index') }}" class="nav-link {{ Request::is('permissions*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Permissions</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('menuGroups.index') }}" class="nav-link {{ Request::is('menuGroups*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Menu Groups</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('menuItems.index') }}" class="nav-link {{ Request::is('menuItems*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Menu Items</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('notifications.index') }}" class="nav-link {{ Request::is('notifications*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Notifications</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('proveedores.index') }}" class="nav-link {{ Request::is('proveedores*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Proveedores</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('compraCategorias.index') }}" class="nav-link {{ Request::is('compraCategorias*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Compra Categorias</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('depositos.index') }}" class="nav-link {{ Request::is('depositos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Depositos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ventas.index') }}" class="nav-link {{ Request::is('ventas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Ventas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('servicios.index') }}" class="nav-link {{ Request::is('servicios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Servicios</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('costos.index') }}" class="nav-link {{ Request::is('costos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Costos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('otros.index') }}" class="nav-link {{ Request::is('otros*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Otros</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('compras.index') }}" class="nav-link {{ Request::is('compras*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Compras</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('gastos.index') }}" class="nav-link {{ Request::is('gastos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Gastos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ajustes.index') }}" class="nav-link {{ Request::is('ajustes*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Ajustes</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('datos.index') }}" class="nav-link {{ Request::is('datos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Datos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('inicioConsolidaciones.index') }}" class="nav-link {{ Request::is('inicioConsolidaciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Inicio Consolidaciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('finConsolidaciones.index') }}" class="nav-link {{ Request::is('finConsolidaciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Fin Consolidaciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('asistencias.index') }}" class="nav-link {{ Request::is('asistencias*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Asistencias</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ausencias.index') }}" class="nav-link {{ Request::is('ausencias*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Ausencias</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('sueldoPagados.index') }}" class="nav-link {{ Request::is('sueldoPagados*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Sueldo Pagados</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Users</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('sedes.index') }}" class="nav-link {{ Request::is('sedes*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Sedes</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('sedeUsers.index') }}" class="nav-link {{ Request::is('sedeUsers*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Sede Users</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clienteTipos.index') }}" class="nav-link {{ Request::is('clienteTipos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cliente Tipos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productoCategorias.index') }}" class="nav-link {{ Request::is('productoCategorias*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Producto Categorias</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clientes.index') }}" class="nav-link {{ Request::is('clientes*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Clientes</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clienteDirecciones.index') }}" class="nav-link {{ Request::is('clienteDirecciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cliente Direcciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clienteTelefonos.index') }}" class="nav-link {{ Request::is('clienteTelefonos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cliente Telefonos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productos.index') }}" class="nav-link {{ Request::is('productos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Productos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productoPrecios.index') }}" class="nav-link {{ Request::is('productoPrecios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Producto Precios</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productoPresentaciones.index') }}" class="nav-link {{ Request::is('productoPresentaciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Producto Presentaciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('precioPresentaciones.index') }}" class="nav-link {{ Request::is('precioPresentaciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Precio Presentaciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('corteCategorias.index') }}" class="nav-link {{ Request::is('corteCategorias*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Corte Categorias</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('cortes.index') }}" class="nav-link {{ Request::is('cortes*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cortes</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productoEmpaques.index') }}" class="nav-link {{ Request::is('productoEmpaques*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Producto Empaques</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ventaTipos.index') }}" class="nav-link {{ Request::is('ventaTipos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Venta Tipos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('sedeTraslados.index') }}" class="nav-link {{ Request::is('sedeTraslados*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Sede Traslados</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ventaStatus.index') }}" class="nav-link {{ Request::is('ventaStatus*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Venta Status</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('productoProducciones.index') }}" class="nav-link {{ Request::is('productoProducciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Producto Producciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('cotizaciones.index') }}" class="nav-link {{ Request::is('cotizaciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cotizaciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('cotizacionDetalles.index') }}" class="nav-link {{ Request::is('cotizacionDetalles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cotizacion Detalles</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('trasladoDetalles.index') }}" class="nav-link {{ Request::is('trasladoDetalles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Traslado Detalles</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ventaDetalles.index') }}" class="nav-link {{ Request::is('ventaDetalles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Venta Detalles</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('pagoTipos.index') }}" class="nav-link {{ Request::is('pagoTipos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Pago Tipos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('pagos.index') }}" class="nav-link {{ Request::is('pagos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Pagos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('facturas.index') }}" class="nav-link {{ Request::is('facturas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Facturas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('precioReglas.index') }}" class="nav-link {{ Request::is('precioReglas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Precio Reglas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('sedePrecioReglas.index') }}" class="nav-link {{ Request::is('sedePrecioReglas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Sede Precio Reglas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('cotizacionDetalleProducciones.index') }}" class="nav-link {{ Request::is('cotizacionDetalleProducciones*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cotizacion Detalle Producciones</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('asignarPilotoEnvios.index') }}" class="nav-link {{ Request::is('asignarPilotoEnvios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Asignar Piloto Envios</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('asignarCarniceroVentas.index') }}" class="nav-link {{ Request::is('asignarCarniceroVentas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Asignar Carnicero Ventas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clienteHorarios.index') }}" class="nav-link {{ Request::is('clienteHorarios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cliente Horarios</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('agenciaVirtuales.index') }}" class="nav-link {{ Request::is('agenciaVirtuales*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Agencia Virtuales</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('adicionalProductos.index') }}" class="nav-link {{ Request::is('adicionalProductos*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Adicional Productos</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('cotizacionAdicionalDetalles.index') }}" class="nav-link {{ Request::is('cotizacionAdicionalDetalles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cotizacion Adicional Detalles</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('clienteProductoPrecios.index') }}" class="nav-link {{ Request::is('clienteProductoPrecios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Cliente Producto Precios</p>
    </a>
</li>
