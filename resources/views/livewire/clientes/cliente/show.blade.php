<div x-data="show()" x-init="inicio()">
    <div
        class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-4 text-center text-sm-start gap-2">
        <div class="mb-2 mb-sm-0">
            <h4 class="mb-1">
                Cliente ID # <span x-text="cliente.id"></span>
            </h4>
            <p class="mb-0">
                {{-- <span x-text="cliente.cliente_tipo.name"></span> --}}
            </p>
        </div>

        <button type="button" class="btn btn-label-success delete-customer">Realizar Cotización</button>
    </div>

    <div class="row">
        <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
            <!-- Customer-detail Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="customer-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            <img class="img-fluid rounded my-3" src="{{ asset('assets/img/avatars/15.png') }}"
                                height="110" width="110" alt="User avatar" />
                            <div class="customer-info text-center">
                                <h4 class="mb-1">
                                    <span x-text="cliente.name"></span>
                                </h4>
                                <i class="fa-regular fa-circle-phone"></i>
                                <small>
                                    <span
                                        x-text="cliente.cliente_telefonos.filter(telefono => {return telefono.principal == 1})[0].numero"></span>
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around flex-wrap my-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar">
                                <div class="avatar-initial rounded bg-label-primary">
                                    <i class='ti ti-shopping-cart ti-md'></i>
                                </div>
                            </div>
                            <div class="gap-0 d-flex flex-column">
                                <p class="mb-0 fw-medium" x-text="cliente.total_compras_count"></p>
                                <small>Compras</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar">
                                <div class="avatar-initial rounded bg-label-primary">
                                    <i class='ti ti-currency-dollar ti-md'></i>
                                </div>
                            </div>
                            <div class="gap-0 d-flex flex-column">
                                <p class="mb-0 fw-medium" x-text="moneda(cliente.total_comprado_amount)"></p>
                                <small>Comprado</small>
                            </div>
                        </div>
                    </div>

                    <div class="info-container">
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">Detalle</small>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <span class="fw-medium me-2">Dirección:</span>
                                <span
                                    x-text="cliente.cliente_direcciones.filter(direccion => {return direccion.principal == 1})[0].direccion"></span>,
                                <span
                                    x-text="cliente.cliente_direcciones.filter(direccion => {return direccion.principal == 1})[0].municipio"></span>,
                                <span
                                    x-text="cliente.cliente_direcciones.filter(direccion => {return direccion.principal == 1})[0].departamento"></span>

                            </li>

                            <li class="mb-3">
                                <span class="fw-medium me-2">Email:</span>
                                <span x-text="cliente.email"></span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Estatus:</span>
                                <span class="badge bg-label-success">Active</span>
                            </li>

                        </ul>
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('clientes.edit', ['cliente' => $cliente['id']]) }}" class="btn btn-primary me-3" >Editar Cliente</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->

            <!-- Plan Card -->
            {{-- <div class="card mb-4 bg-gradient-primary">
                <div class="card-body">
                    <div class="row justify-content-between mb-3">
                        <div
                            class="col-md-12 col-lg-7 col-xl-12 col-xxl-7 text-center text-lg-start text-xl-center text-xxl-start order-1  order-lg-0 order-xl-1 order-xxl-0">
                            <h4 class="card-title text-white text-nowrap">Upgrade to premium</h4>
                            <p class="card-text text-white">Upgrade customer to premium membership to access pro
                                features.</p>
                        </div>
                        <span class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-2"><img
                                src="{{ asset('assets/img/illustrations/rocket.png') }}" class="w-px-75 m-2"
                                alt="3dRocket"></span>
                    </div>
                    <button class="btn btn-white text-primary w-100 fw-medium shadow-md"
                        data-bs-target="#upgradePlanModal" data-bs-toggle="modal">Upgrade to premium</button>
                </div>
            </div> --}}
            <!-- /Plan Card -->

        </div>
        <!--/ Customer Sidebar -->

        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- Customer Pills -->
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item">
                    <a class="nav-link py-2" :class="{ 'active': activeTab === 'general' }" href="javascript:void(0);"
                        @click="activeTab = 'general'">
                        <i class="ti ti-user me-1"></i>Datos Generales
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2" :class="{ 'active': activeTab === 'direcciones' }"
                        href="javascript:void(0);" @click="activeTab = 'direcciones'">
                        <i class="ti ti-lock me-1"></i>Direcciones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2" :class="{ 'active': activeTab === 'telefonos' }" href="javascript:void(0);"
                        @click="activeTab = 'telefonos'">
                        <i class="ti ti-file-invoice me-1"></i>Telefonos
                    </a>
                </li>
            </ul>
            <!--/ Customer Pills -->

            <!-- General Tab -->
            <div x-show="activeTab === 'general'">

                <template x-if="cotizaciones.length > 0">
                    <div class="row">
                        <div class="col-12" style="font-size: 0.75rem">
                            <!-- Invoice table -->
                            <div class="card mb-4">

                                <div class="card-header mb-0">
                                    <h4>
                                        <span x-text="cliente.name"></span>
                                    </h4>
                                </div>

                                <div class="card-body mb-0">
                                    <div class="table-responsive mb-3">
                                        <table class="table datatables-customer-order border-top">
                                            <thead>
                                                <tr>
                                                    <th class="px-1"></th>
                                                    <th class="px-1">Fecha</th>
                                                    <th class="px-1">COT</th>
                                                    <th class="px-1">No. FEL</th>
                                                    <th class="px-1">TOTAL</th>
                                                    <th class="px-1">ABONOS</th>
                                                    <th class="px-1">SALDO</th>
                                                    <th class="px-1">DIAS DE CRÉDITO</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-for="cotizacion in cotizaciones">
                                                    <tr :class="cotizacion.selected ? 'bg-label-primary' : ''">
                                                        <td>
                                                            <div class="form-check ">
                                                                <input class="form-check-input" type="checkbox"
                                                                    x-model="cotizacion.selected" />
                                                            </div>
                                                        </td>
                                                        <td class="px-1">
                                                            <span x-text="cotizacion.fecha"></span>
                                                        </td>
                                                        <td class="px-1">
                                                            <span x-text="cotizacion.id"></span>
                                                        </td>
                                                        <td class="px-1">
                                                            <span x-text="cotizacion.numero"></span>
                                                        </td>
                                                        <td class="text-end px-1">
                                                            <span x-text="cotizacion.total_real"></span>
                                                        </td>
                                                        <td class="text-end px-1">
                                                            <span x-text="cotizacion.abonado"></span>
                                                        </td>
                                                        <td class="text-end px-1">
                                                            <span x-text="cotizacion.saldo"></span>
                                                        </td>
                                                        <td class="text-end px-1">
                                                            <span x-text="cotizacion.dias_credito"></span>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5">Total</th>
                                                    <th class="text-end fw-bolder"><span
                                                            x-text="moneda(total_deuda)"></span></th>
                                                    <th class="text-end fw-bolder"><span
                                                            x-text="moneda(total_pagos)"></span></th>
                                                    <th class="text-end fw-bolder"><span
                                                            x-text="moneda(total_saldo)"></span></th>
                                                    <th colspan=""></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-body mb-0 ">
                                    <template x-if="total_seleccionadas.length > 0">
                                        <button type="button" class="btn btn-danger " x-on:click="crearPdf()">Crear
                                            PDF</button>
                                    </template>
                                </div>
                            </div>
                            <!-- /Invoice table -->
                        </div>
                    </div>
                </template>

                <!-- Customer cards -->
                <div class="row text-nowrap">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="card-icon mb-3">
                                    <div class="avatar">
                                        <div class="avatar-initial rounded bg-label-primary">
                                            <i class='ti ti-currency-dollar ti-md'></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h4 class="card-title mb-3">PENDIENTE DE PAGO</h4>
                                    <div class="d-flex align-items-baseline mb-1 gap-1">
                                        <h4 class="text-danger mb-0" x-text="moneda(total_saldo)"></h4>
                                        <p class="mb-0"> Crédito</p>
                                    </div>
                                    <p class="mb-0 text-truncate"
                                        :class="(parseFloat(cliente.limite_credito || 0) < parseFloat(total_saldo)) ? 'text-danger' : 'text-success'"
                                        x-text="(parseFloat(cliente.limite_credito || 0) < parseFloat(total_saldo)) ? 'NO PUEDE HACER PEDIDO' : 'Puede hacer pedido.'">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="card-icon mb-3">
                                    <div class="avatar">
                                        <div class="avatar-initial rounded bg-label-success">
                                            <i class='ti ti-gift ti-md'></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h4 class="card-title mb-3">LÍMITE DE CRÉDITO</h4>
                                    <div class="d-flex align-items-baseline mb-1 gap-1">
                                        <h4 class="text-success mb-0" x-text="moneda(cliente.limite_credito)"></h4>
                                        <p class="mb-0">Crédito</p>
                                    </div>
                                    <p class="text-muted mb-0 text-truncate">Saldo de cuenta para la próxima compra</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Productos Con Precios Especiales -->
                    <div class="col-12 mb-4" x-show="cliente.producto_precios && cliente.producto_precios.length > 0">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Productos con Precios Especiales</h5>
                            </div>
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Producto</th>
                                            <th>Precio Especial</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="pp in cliente.producto_precios" :key="pp.id">
                                            <tr>
                                                <td>
                                                    <span class="badge bg-label-primary" x-text="pp.producto.id"></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ms-2">
                                                            <h6 class="mb-0"
                                                                x-text=" pp.producto.corte.name + ' - ' + pp.producto.producto_empaque.name ">
                                                            </h6>
                                                            <small class="text-muted"
                                                                x-text="pp.producto ? pp.producto.codigo : ''"></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-label-success"
                                                        x-text="moneda(pp.price)"></span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- / Productos Con Precios Especiales -->

                </div>
            </div>
            <!-- /General Tab -->

            <!-- Direcciones Tab -->
            <div x-show="activeTab === 'direcciones'">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Direcciones del Cliente</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Dirección</th>
                                    <th>Municipio</th>
                                    <th>Departamento</th>
                                    <th>Principal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="direccion in cliente.cliente_direcciones" :key="direccion.id">
                                    <tr>
                                        <td x-text="direccion.direccion"></td>
                                        <td x-text="direccion.municipio"></td>
                                        <td x-text="direccion.departamento"></td>
                                        <td>
                                            <span class="badge"
                                                :class="direccion.principal == 1 ? 'bg-label-success' : 'bg-label-secondary'"
                                                x-text="direccion.principal == 1 ? 'Principal' : 'Secundaria'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /Direcciones Tab -->

            <!-- Telefonos Tab -->
            <div x-show="activeTab === 'telefonos'">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Teléfonos del Cliente</h5>
                    </div>
                    <template x-if="cliente.cliente_telefonos.length == 0">
                        <div class="card-body">
                            <div class="text-center">
                                <h4 class="mb-1">Teléfonos del Cliente</h4>
                                <p class="mb-3">No se encontraron teléfonos para este cliente.</p>
                            </div>
                        </div>
                    </template>
                    <template x-if="cliente.cliente_telefonos.length > 0">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Número</th>
                                        <th>Principal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="telefono in cliente.cliente_telefonos" :key="telefono.id">
                                        <tr>
                                            <td x-text="telefono.numero"></td>
                                            <td>
                                                <span class="badge"
                                                    :class="telefono.principal == 'SI' ? 'bg-label-success' : 'bg-label-secondary'"
                                                    x-text="telefono.principal == 'SI' ? 'Principal' : 'Secundario'"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>
            </div>
            <!-- /Telefonos Tab -->


            <template x-if="cotizaciones.length == 0">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h4 class="mb-1">Cotizaciones pendientes de pago</h4>
                                <p class="mb-3">No se encontraron cotizaciones para este cliente.</p>
                                @can('cotizaciones.create')
                                    <a href="{{ route('cotizaciones.create') }}" type="button"
                                        class="btn btn-primary">Realizar
                                        Cotización</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </template>



            @include('livewire.clientes.cliente.show-alpine')
        </div>