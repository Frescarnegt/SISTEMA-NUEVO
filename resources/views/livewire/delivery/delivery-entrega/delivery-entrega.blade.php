<div x-data="deliveryEntrega()" x-init="inicio()" class="">
    
    <div class="card">
        <div class="card-header pt-1 pb-0">
            <h3 class="card-title">Entregas</h3>
        </div>

        
        
        {{-- sin entregas --}}
        <template x-if="entregas.length == 0">
            <div class="card-body py-0">
                <div class="alert alert-success" role="alert">
                    No hay entregas pendientes
                </div>
            </div>
        </template>

        {{-- entregas pendientes --}}
        <template x-if="entregas.length > 0">
            <div class="card-body p-1">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm">
                        <thead>
                            <tr class="bg-primary text-center ">
                                <th class="align-middle px-1">COT</th>
                                <th class="align-middle px-1">Fecha</th>
                                <th class="align-middle px-1">Cliente</th>
                                <th class="align-middle px-1">Status</th>
                                <th class="align-middle px-1">Total</th>
                                <th class="align-middle px-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="entrega in entregas" :key="entrega.id">
                                <tr>
                                    <!-- ID en dos filas (rowspan) -->
                                    <td  class="px-1 text-center align-middle">
                                        @can('cotizaciones.show')    
                                            <a :href="'{{ route('cotizaciones.index') }}/'+entrega.id" target="_blank" >
                                                <span x-text="entrega.id"></span>
                                            </a>
                                        @else
                                            <span x-text="entrega.id"></span>
                                        @endcan
                                            
                                    </td>
                                    <td>
                                        <span x-text="moment(entrega.created_at).format('DD/MM/YYYY')"></span>
                                    </td>
                                    <!-- Nombre del cliente en 4 columnas -->
                                    <td class="px-1">
                                        <span x-text="entrega.cliente.name" class="text-primary"></span> <br>
                                        <span x-text="entrega.nombre_a_facturar"></span>
                                    </td>
                                    <!-- Venta y tipo de pago en la misma fila -->
                                    <td class="px-1 text-center">
                                        <span class="badge bg-label-danger mb-2">
                                            <span x-text="entrega.venta_statu.name"></span>
                                        </span>
                                        <template x-if="entrega.venta_tipo_id == 2">
                                            <span class="badge bg-label-info mb-2">
                                                <span x-text="entrega.pago_tipo.name"></span>
                                            </span>
                                        </template>

                                        <template x-if="entrega.venta_tipo_id == 1">
                                            <span class="badge bg-label-success mb-2">
                                                <span x-text="entrega.venta_tipo.name"></span>
                                            </span>
                                        </template>
                                    </td>
                                    <!-- Total -->
                                    <td class="px-1">
                                        <span x-text="'Q. ' + moneda(entrega.total_real - entrega.discount)"></span>
                                    </td>
                                    <!-- Botón de acción -->
                                    <template x-if="entrega.venta_tipo_id == 2">
                                        <td class="px-1">
                                            <template x-if="entrega.pago_tipo.name == 'EFECTIVO' && entrega.venta_statu_id < 8">
                                                <button class="btn btn-success" x-on:click="verificarCobro(entrega.id)">
                                                    Cobrado
                                                </button>
                                            </template>
    
                                            <template x-if="entrega.pago_tipo.name == 'EFECTIVO' && entrega.venta_statu.name == 'LISTA PARA ENTREGAR'">
                                                <button class="btn btn-info" x-on:click="verificarEntrega(entrega.id)">
                                                    Entregado
                                                </button>
                                            </template>
    
                                            <template x-if="entrega.pago_tipo.name == 'NEOLINK' && entrega.total_pagado >= entrega.total_real">
                                                <button class="btn btn-info" x-on:click="verificarEntrega(entrega.id)">
                                                    Entregado
                                                </button>
                                            </template>
    
                                            <template x-if="entrega.pago_tipo.name == 'TRANSFERENCIA' && entrega.total_pagado >= entrega.total_real">
                                                <button class="btn btn-info" x-on:click="verificarEntrega(entrega.id)">
                                                    Entregado
                                                </button>
                                            </template>
    
                                            <template x-if="entrega.pago_tipo.name == 'NEOLINK' && entrega.total_pagado < entrega.total_real">
                                                <button class="btn btn-danger" >
                                                    PENDIENTE DE PAGO
                                                </button>
                                            </template>
                                        </td>
                                    </template>

                                    <!-- Botón de acción -->
                                    <template x-if="entrega.venta_tipo_id == 1">
                                        <td class="px-1">
                                            <button class="btn btn-info" x-on:click="verificarEntrega(entrega.id)">
                                                Entregado
                                            </button>
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </div>

    @if(auth()->user()->hasRole('DEV'))
        {{-- Error GPS --}}
        <template x-if="error != null">
            <div class="card-body py-0">
                <div class="alert alert-danger" role="alert">
                    <span x-text="error"></span>
                </div>
            </div>
        </template>

        <template x-if="error == null && posicion_gps.latitud != ''">
            <div class="card-body py-0">
                <div class="alert alert-danger" role="alert">
                    Latitud: <span x-text="posicion_gps.latitud"></span>
                    Longitud: <span x-text="posicion_gps.longitud"></span>
                    speed: <span x-text="posicion_gps.speed"></span>
                </div>
            </div>
        </template>

    @endif

    {{-- modal sweetalert --}}


    @include("livewire.delivery.delivery-entrega.delivery-entrega-alpine")
</div>