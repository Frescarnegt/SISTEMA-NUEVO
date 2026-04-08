<div x-data="reporteDiario()" x-init="inicio()" class="">
    <span x-text="pagosActualizados"></span>
    <div class="card mb-2">
        <div class="card-header">
            <h3 class="card-title">REPORTE COBROS POR DIA</h3>
        </div>
        <div class="col-12 m-0 row ">
            <div class="col-md-3 col-12 form-group  mb-2">
                <input type="date" class="form-control" x-model="fecha">
            </div>

            <template x-if="sedes.length > 1">
                <div class="col-md-3 col-12 form-group  mb-2">
                    <select type="date" class="form-control" x-model="sedeSelected">
                        <option value="">Todas las sucursales</option>
                        <template x-for="sede in sedes">
                            <option x-text="sede.name" :value="sede.id"></option>
                        </template>
                    </select>
                </div>
            </template>

            {{-- <div class="col-md-3 col-12 form-group  mb-2">
                <div class="btn btn-success w-100" x-on:click="generarExcel()">
                    Descargar Excel
                    <i class="fa-light fa-file-xls ms-2"></i>
                </div>
            </div> --}}

            <div class="col-md-3 col-12 form-group  mb-2">
                <div class="btn btn-danger w-100" x-on:click="crearPdf()">
                    Descargar PDF
                    <i class="fa-light fa-file-pdf ms-2"></i>
                </div>
            </div>
        </div>
    </div>

    <template x-if="pagos_credito_filtered.length > 0">
        <div class="card mb-2">
            <div class="card-header mb-0 pb-0">
                PAGOS DE CUENTA POR COBRAR <span
                    x-text="sedeSelected == '' ? 'Todas las Sucursales' : sedes.filter(sede => sede.id == sedeSelected)[0].name "></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>TIPO PAGO</th>
                                <th>TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="tipo_pago in pago_tipos">
                                <template
                                    x-if="pagos_credito_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id).length > 0">
                                    <tr>
                                        <td x-text="tipo_pago.name"></td>
                                        <td class="text-end"
                                            x-text="'Q. '+moneda(pagos_credito_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id).reduce((acc, pago) => acc + parseFloat(pago.valor), 0))">
                                        </td>
                                    </tr>
                                </template>
                            </template>
                            <tr>
                                <td>TOTAL</td>
                                <td class="text-end"
                                    x-text="'Q. '+moneda(pagos_credito_filtered.reduce((acc, pago) => acc + parseFloat(pago.valor), 0))">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <template x-for="tipo_pago in pago_tipos">
                        <template
                            x-if="pagos_credito_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id).length > 0">
                            <div class="mt-3">
                                <h5 class="font-weight-bold" x-text="tipo_pago.name"></h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm table-hover text-sm">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                <th>CLIENTE</th>
                                                <th>User</th>
                                                <th>NO. COT</th>
                                                <th>FEL</th>
                                                <th>FEL Fecha</th>
                                                <th>MONTO</th>
                                                <template x-if="tipo_pago.id > 1">
                                                    <th>Confirmación</th>
                                                </template>
                                                <template x-if="tipo_pago.id > 2 && tipo_pago.id < 6">
                                                    <th>Banco</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template
                                                x-for="pago in pagos_credito_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id)">
                                                <tr>
                                                    <td x-text="pago.cliente ? pago.cliente.name : 'N/A'"></td>
                                                    <td x-text="pago.user ? pago.user.name : 'N/A'"></td>
                                                    <td x-text="pago.cotizacione_id"></td>
                                                    <td x-text="pago.cotizacion.factura_electronicas.length > 0 ? pago.cotizacion.factura_electronicas[0].numero + ' - ' +  pago.cotizacion.factura_electronicas[0].serie : 'SIN FEL'"></td>
                                                    <td x-text="pago.cotizacion.factura_electronicas.length > 0 ? moment(pago.cotizacion.factura_electronicas[0].created_at).format('DD/MM/YYYY') : ''"></td>
                                                    <td class="text-end" x-text="'Q. ' + moneda(pago.valor)"></td>
                                                    <template x-if="tipo_pago.id > 1">
                                                        <td class="text-end">
                                                            <span x-text="pago.confirmacion"></span>
                                                        </td>
                                                    </template>
                                                    <template x-if="tipo_pago.id > 2 && tipo_pago.id < 6">
                                                        <td class="text-end">
                                                            <span x-text="pago.nombre_banco"></span>
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td colspan="5" class="text-right font-weight-bold">TOTAL</td>
                                                <td class="text-end font-weight-bold">
                                                    <span
                                                        x-text="'Q. ' + moneda(pagos_credito_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id).reduce((acc, pago) => acc + parseFloat(pago.valor), 0))"></span>
                                                </td>
                                                <template x-if="tipo_pago.id > 1">
                                                    <td></td>
                                                </template>
                                                <template x-if="tipo_pago.id > 2 && tipo_pago.id < 6">
                                                    <td></td>
                                                </template>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
    </template>

    <template x-if="pagos_credito_filtered.length == 0">
        <div class="alert alert-info mt-3">
            No hay pagos de cuenta por cobrar.
        </div>
    </template>

    <div class="card mb-2">
        <div class="card-header mb-0 pb-0">
            COBROS DEL DÍA <span
                x-text="sedeSelected == '' ? 'Todas las Sucursales' : sedes.filter(sede => sede.id == sedeSelected)[0].name "></span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>TIPO PAGO</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="tipo_pago in pago_tipos">
                            <tr>
                                <td x-text="tipo_pago.name"></td>
                                <td class="text-end"
                                    x-text="'Q. '+moneda(pagos_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id).reduce((acc, pago) => acc + parseFloat(pago.valor), 0))">
                                </td>
                            </tr>
                        </template>
                        <tr>
                            <td>TOTAL</td>
                            <td class="text-end"
                                x-text="'Q. '+moneda(pagos_filtered.reduce((acc, pago) => acc + parseFloat(pago.valor), 0))">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <template x-for="sede in sedes">
        <span>
            <template x-if="pagos_filtered.filter(pago => pago.sede_id == sede.id ).length > 0">
                <div class="card mb-2">
                    <div class="card-header pb-0 mb-0">
                        <h3 class="text-center">
                            <span x-text="sede.name"></span>
                        </h3>
                    </div>
                    <div class="card-body p-1 row">
                        <template x-for="tipo_pago in pago_tipos">
                            <span>
                                <template
                                    x-if="pagos_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id && pago.sede_id == sede.id ).length > 0">
                                    <div class="col-12 my-2">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th colspan="4" x-text="tipo_pago.name">
                                                    </tr>
                                                    <tr class="bg-primary">
                                                        <th>CLIENTE</th>
                                                        <th>User</th>
                                                        <th>NO. COT</th>
                                                        <th>FEL</th>
                                                        <th>FEL Fecha</th>
                                                        <th>MONTO</th>
                                                        <template x-if="tipo_pago.id > 1">
                                                            <th>Confirmación</th>
                                                        </template>
                                                        <template x-if="tipo_pago.id > 2 && tipo_pago.id < 6">
                                                            <th>Banco</th>
                                                        </template>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template
                                                        x-for="pago in pagos_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id && pago.sede_id == sede.id )">
                                                        <tr>
                                                            <td>
                                                                <span x-text="pago.cliente.name"></span>
                                                            </td>
                                                            <td>
                                                                <span x-text="pago.user.name"></span>
                                                            </td>
                                                            <td>
                                                                <span x-text="pago.cotizacione_id"></span>
                                                            </td>
                                                            <td>
                                                                <span x-text="pago.cotizacion.factura_electronicas.length > 0 ? pago.cotizacion.factura_electronicas[0].numero + ' - ' +  pago.cotizacion.factura_electronicas[0].serie : 'SIN FEL'"></span>
                                                            </td>
                                                            <td x-text="pago.cotizacion.factura_electronicas.length > 0 ? moment(pago.cotizacion.factura_electronicas[0].created_at).format('DD/MM/YYYY') : ''"></td>
                                                            <td class="text-end">
                                                                <span x-text="moneda(pago.valor)"></span>
                                                            </td>
                                                            <template x-if="tipo_pago.id > 1">
                                                                <td class="text-end">
                                                                    <span x-text="pago.confirmacion"></span>
                                                                </td>
                                                            </template>
                                                            <template x-if="tipo_pago.id > 2 && tipo_pago.id < 6">
                                                                <td class="text-end">
                                                                    <span x-text="pago.nombre_banco"></span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td colspan="5" class="text-right">TOTAL</td>
                                                        <td colspan="3" class="text-end">
                                                            <strong
                                                                x-text="moneda(pagos_filtered.filter(pago => pago.pago_tipo_id === tipo_pago.id && pago.sede_id == sede.id ).reduce((acc, pago) => acc + parseFloat(pago.valor), 0))"></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                                <template
                                    x-if="pagos_filtered.filter(pago => pago.pago_tipo_id == tipo_pago.id && pago.sede_id == sede.id ).length == 0">
                                    <template x-if="pagos_filtered.filter(pago => pago.sede_id == sede.id ).length > 0">
                                        <div class="alert alert-warning text-center">
                                            <strong>No hay pagos de <span x-text="tipo_pago.name"></span></strong>
                                        </div>
                                    </template>
                                </template>
                            </span>
                        </template>
                    </div>
                </div>
            </template>
            <template
                x-if="pagos_filtered.filter(pago => pago.sede_id == sede.id ).length == 0 && (sedeSelected == sede.id || sedeSelected == '')">
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="text-center">
                            <span x-text="sede.name"></span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning text-center">
                            <strong>No hay pagos registrados</strong>
                        </div>
                    </div>
                </div>
            </template>
        </span>
    </template>
    @include("livewire.pagos.reporte-diario.reporte-diario-alpine")
</div>