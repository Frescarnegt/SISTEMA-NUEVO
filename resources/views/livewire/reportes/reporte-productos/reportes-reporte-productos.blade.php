<div x-data="reportesReporteProductos()" x-init="inicio()" class="">
    <div class="card mb-2">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Sede</label>
                        <select class="form-control" x-model="sede_selected">
                            <option value="">TODAS LAS SEDES</option>
                            <template x-for="sede in sedes">
                                <option :value="sede.id" x-text="sede.name"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Desde</label>
                        <input type="date" class="form-control" x-model="fecha_inicio"
                            :max="moment().format('YYYY-MM-DD')">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Hasta</label>
                        <input type="date" class="form-control" x-model="fecha_fin"
                            :max="moment().format('YYYY-MM-DD')">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Items</label>
                        <input type="number" class="form-control" x-model="n_productos" min="1" max="100">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Orden</label>
                        <select class="form-control" x-model="order_by">
                            <option value="peso_total">PESO </option>
                            <option value="total">DINERO</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-danger w-100" wire:click="exportPdf">
                        PDF <i class="fas fa-file-pdf ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Ventas por Proteína -->
    <div class="card mb-3">
        <div class="card-header pt-3 pb-0 text-center">
            <h4 class="fw-bold">Resumen de Ventas por Proteína</h4>
        </div>
        <div class="card-body">
            <p class="text-center mb-3">Este reporte consolida las ventas totales clasificadas por tipo de proteína
                (res, cerdo, pollo, etc...), incluyendo libras vendidas y monto facturado.</p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Proteína</th>
                            <th>Libras Vendidas</th>
                            <th>Total Vendido (Q)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="r in resumen_proteinas">
                            <tr>
                                <td x-text="r.categoria"></td>
                                <td class="text-end" x-text="moneda(r.libras_vendidas)"></td>
                                <td class="text-end" x-text="'Q ' + moneda(r.total_vendido)"></td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td>TOTAL</td>
                            <td class="text-end"
                                x-text="moneda(resumen_proteinas.reduce((acc, item) => acc + parseFloat(item.libras_vendidas), 0))">
                            </td>
                            <td class="text-end"
                                x-text="'Q ' + moneda(resumen_proteinas.reduce((acc, item) => acc + parseFloat(item.total_vendido), 0))">
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-3 pb-0">
            <h5>
                <i class="fas fa-chart-line"></i> Reporte los Mejores Productos
                <span x-text="change"></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Id Producto</th>
                            <th>Nombre Producto</th>
                            <th>Nombre Empaque</th>
                            <th>LBs</th>
                            <th>VENDIDO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="producto in productos">
                            <tr>
                                <td class="py-1">
                                    <span x-text="producto.producto_id"></span>
                                </td>

                                <td class="py-1">
                                    <span x-text="producto.producto.corte.name"></span>
                                </td>
                                <td class="py-1">
                                    <span x-text="producto.producto.producto_empaque.name"></span>
                                </td>
                                <td class="py-1 text-end">
                                    <span x-text="moneda(producto.peso_total)"></span>
                                </td>

                                <td class="py-1 text-end">
                                    <span x-text="'Q.'+moneda(producto.total)"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    {{-- <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) )"></span>
                            </th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) + facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>
                        </tr>
                    </tfoot> --}}
                </table>
            </div>
        </div>
    </div>
    @include("livewire.reportes.reporte-productos.reportes-reporte-productos-alpine")
</div>