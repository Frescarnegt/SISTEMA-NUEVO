<div x-data="cotizacionPago()" x-init="inicio()" class="">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    CUENTAS POR COBRAR  <span x-text="'Q. '+moneda(total)"></span>
                </h4>
            </div>

            {{-- sin Cobros Pendientes --}}
            <template x-if="cotizaciones.length == 0">
                <div class="card-body py-0">
                    <div class="alert alert-success" role="alert">
                        No hay Cobros pendientes
                    </div>
                </div>
            </template> 

            {{-- cobros Pendientes --}}
            <template x-if="cotizaciones.length > 0">
                <div class="card-body p-1">
                    <div class="">

                        <div class="row mb-2">
                            <div class="col-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Buscar por nombre o No. Cotización" x-model="search">
                                </div>
                            </div>
                            @can('pagos.pendientes_pdf')
                                <template x-if="total_seleccionadas.length > 0 && crear_pdf">
                                    <div class="col-6">
                                        <div class="btn btn-danger" x-on:click="crearPdf()">
                                            Crear PDF
                                        </div>
                                    </div>
                                </template>

                                <template x-if="total_seleccionadas.length == 0 && crear_pdf_todos">
                                    <div class="col-6">
                                        <div class="btn btn-danger" x-on:click="crearPdftodos()">
                                            Crear PDF
                                        </div>
                                    </div>
                                </template>
                            @endcan
                        </div>

                        <table class="table table-hover table-bordered" style="font-size: 0.75rem">
                            <thead>
                                <tr class="bg-primary text-white" >
                                    <th  class="px-1 text-center"></th>
                                    <th  class="px-1 text-center">Cliente</th>
                                    <th  class="px-1 text-center">COT</th>
                                    <th  class="px-1 text-center">Fecha</th>
                                    <th  class="px-1 text-center">Dias de Crédito</th>
                                    <th  class="px-1 text-center">Transcurridos</th>
                                    <th  class="px-1 text-center">Vencimiento</th>
                                    <th  class="px-1 text-center">Factura / Serie</th>
                                    <th  class="px-1 text-center">Total</th>
                                    <th  class="px-1 text-center">Pagado</th>
                                    <th  class="px-1 text-center">Detalle</th>
                                    <th  class="px-1 text-center">Saldo</th>
                                    <th  class="px-1 text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(cotizacion, index) in cotizacionesFiltradas" :key="index">
                                    <tr :class="cotizacion.selected ? 'bg-label-primary' : ''">
                                        <td>
                                            <div class="form-check ">
                                                <input class="form-check-input" type="checkbox" x-model="cotizacion.selected" />
                                            </div>
                                        </td>
                                        <td  class="px-1" >
                                            <a target="_blank" :href="'{{ config('app.url') }}/admin/clientes/'+cotizacion.cliente_id " class="text-primary" >
                                                <span x-text="cotizacion.cliente.name" ></span>
                                            </a>
                                        </td>
                                        <td  class="px-1 text-center "  >
                                            <a target="_blank" :href="'{{ config('app.url') }}/admin/cotizaciones/'+cotizacion.id " class="text-info" >
                                                <span x-text="cotizacion.id"></span>
                                            </a>
                                        </td>
                                        <td  class="px-1" x-text="moment(cotizacion.created_at).format('DD/MM/YYYY')" ></td>
                                        <td  class="px-1 text-center" x-text="cotizacion.dias_credito" ></td>
                                        <td  class="px-1 text-center" x-text="cotizacion.dias_cotizacion" :class="cotizacion.bg_color"></td>
                                        <td  class="px-1" x-text="moment(cotizacion.created_at).add(cotizacion.dias_credito,'d').format('DD/MM/YYYY')" :class="cotizacion.bg_color"></td>
                                        <td  class="px-1" >
                                            <span x-text="cotizacion.factura" ></span>
                                            <span x-text="cotizacion.serie" ></span>
                                        </td>
                                        <td  class="px-1 text-end" x-text="'Q.' + cotizacion.total_real" ></td>
                                        <td class="px-1 text-end"  >
                                            <span x-text="'Q.' + moneda(cotizacion.pagado)"></span>
                                        </td>
                                        <td  class="px-1" >
                                            <template x-for="pago in cotizacion.pagos" >
                                                <div class="border-bottom">
                                                    <span x-text="'Q.' + moneda(pago.valor)"></span>
                                                    <span x-text="pago.pago_tipo.name"></span>
                                                </div>
                                            </template>
                                        </td>
                                        <td class="px-1 text-end" x-text="'Q. ' + moneda(cotizacion.saldo1)" ></td>
                                        <td >
                                            @can('pagos.create')
                                                <template x-if="cotizacion.saldo1 > 0">
                                                    <a :href="'{{ config('app.url') }}/admin/pagos/realizar-pago/'+cotizacion.id" class="btn btn-success btn-sm " >
                                                        Registrar
                                                        <span class="ms-1">
                                                            <i class="fa-light fa-hand-holding-circle-dollar"></i>
                                                        </span>
                                                    </a>
                                                </template>                                             
                                            @endcan
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="bg-primary">
                                    <th colspan="11" class="text-start">Total</th>
                                    <th class="text-end px-1 " x-text="'Q.' + moneda(total)"></th>
                                    <th class="text-end"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </template>
        </div>

    @include("livewire.cotizaciones.cotizacion-pago.cotizacion-pago-modal")
    
    @include("livewire.cotizaciones.cotizacion-pago.cotizacion-pago-alpine")
</div>