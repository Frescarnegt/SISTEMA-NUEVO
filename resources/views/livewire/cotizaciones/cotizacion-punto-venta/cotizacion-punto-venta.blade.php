<div x-data="cotizacionPuntoVenta()" x-init="inicio()" class="row">
    {{-- Detalles de la cotización --}}
    <div class="col-md-8 col-12">
        {{-- Buscador de productos --}}
        <template x-if="!venta_realizada">
            <div class="card mb-2">
                <div class="card-body">
                    Buscar Producto
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <input type="search" name="search" id="search" x-ref="search" class="form-control" placeholder="Buscar Producto" x-on:click.away="hideOptions" x-model="search" x-on:click="showOptions" autofocus  >
                                <div class="position-relative " style="z-index: 1001;" >
                                    <div class="card px-1 border overflow-auto position-absolute zindex-dropdown w-100" x-show="optionsVisible" style="height:40vh;">
                                        <template x-if="optionsVisible && search.length >= 1">
                                            <div class="card-body p-2">
                                                <template x-for="item in filteredData">
                                                    <div>
                                                        <div class="my-1 px-2 btn btn-outline-primary border-none w-100 text-white fw-lighter " style="justify-content: left !important;" x-on:click="selectItem(item); hideOptions()" >
                                                            <span x-text="item.name" ></span>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>                        
                </div>
            </div>
        </template>

        {{-- Productos Seleccionados --}}
        <template x-if="cotizacion_detalle.length > 0">
            <div class="card mb-2 p-2">
                <template x-if="cotizacion_detalle.length > 0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Peso</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>
                            <tbody>

                                <template x-for="(item, index) in productos_seleccionados">
                                    <tr class="" >
                                        <td class="py-1">
                                            <template x-if="!venta_realizada">
                                                <span class="me-2" >
                                                    <button class="btn btn-danger btn-sm" x-on:click="quitarProducto(item.id)" x-init="$nextTick(() => new bootstrap.Tooltip($el))"  data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </span>
                                            </template>
                                        </td>
                                        <td>
                                            <span x-text="item.name" style="font-size: 0.8rem"></span>
                                        </td>
                                        <td>
                                            <input type="number" step='0.01' class="form-control form-control-sm text-center" x-model="item.peso" :readonly="venta_realizada" >
                                        </td>
                                        <td>
                                            <span x-text="moneda(item.precio)" ></span>
                                        </td>
                                        <td>
                                            <span x-text="moneda(item.precio * item.peso)" ></span>
                                        </td>
                                    </tr>
                                </template>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end">
                                        <span class="fw-bold">TOTAL</span>
                                    </td>
                                    <td>
                                        <span x-text="moneda(total)" ></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </template>
            </div>
        </template>

    </div>

    {{-- Datos de la cotizació --}}
    <div class="col-md-4 col-12">

        <div class="card mb-2">
            <div class="card-body">
                METODO DE PAGO
                {{-- eFECTIVO --}}
                <template x-if="contado_credito == 2">
                    <div class="ro mt-4">
                        <div class="col-12">
                            <template x-for="tipo_pago in tipo_pagos">
                                <template x-if="tipo_pago.name != 'CHEQUE' && tipo_pago.name != 'RETENCIÓN DE IMPUESTOS'">
                                    <div class="form-check ">
                                        <label class="form-check-label" >
                                            <input name="contado_metodo" class="form-check-input" type="radio" :value="tipo_pago.id" x-model="contado_metodo" :disabled="venta_realizada">
                                            <span x-text="tipo_pago.name"></span>
                                        </label>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="contado_metodo == 2">
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">No. DE CONFIRMACIÓN</label>
                                <input type="number" class="form-control" x-model="confirmacion_neolink" :readonly="venta_realizada" >
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="contado_metodo == 4 || contado_metodo == 5">
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">No. DE CONFIRMACIÓN</label>
                                <input type="number" class="form-control" x-model="confirmacion_transferencia" :readonly="venta_realizada" >
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Factura Electrónica --}}
        <input type="hidden" x-model="filtroFacturar" >
        
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <template x-if="!facturacion_obligatoria"> 
                            <div class="form-check form-switch mb-2" >
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" x-model="selector_facturacion" :disabled="venta_realizada">
                                    EMITIR FACTURA ELECTRONICA
                                </label>
                            </div>
                        </template>

                        <template x-if="(selector_facturacion || facturacion_obligatoria) && total < 2500 ">
                            <div class="form-check form-check-info mb-2"  x-on:click="seleccionarConsumidorFinal()">
                                <label class="form-check-label" >
                                    <input class="form-check-input" type="checkbox" x-model="selector_cliente_final" :disabled="venta_realizada">
                                    CONSUMIDOR FINAL
                                </label>
                            </div>
                        </template>

                        <template x-if="selector_facturacion || facturacion_obligatoria ">
                            <div class="">
                                <div class="input-group mb-1">
                                    <span class="input-group-text">NIT</span>
                                    <input type="text" class="form-control" x-model="nit_receptor" :readonly="selector_cliente_final || venta_realizada" >
                                </div>
                                <template x-if="nit_receptor.length <= 4 && nit_receptor != 'CF' ">
                                    <div class="btn btn-success w-100 disabled" >
                                        <i class="fa-light fa-user-magnifying-glass"></i> 
                                        <span>
                                            VALIDAR NIT
                                        </span>
                                    </div>
                                </template>
                                <template x-if="nit_receptor.length > 4 && nombre_receptor == '' ">
                                    <div class="btn btn-success w-100" x-on:click="consultarNombre()" >
                                        <i class="fa-light fa-user-magnifying-glass"></i> 
                                        <span>
                                            VALIDAR NIT
                                        </span>
                                    </div>
                                </template>
                                <template x-if="nit_valido">
                                    <div class="form-group">
                                        <span class="">NOMBRE: </span>
                                        <strong class="text-info" x-text="nombre_receptor"></strong>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- GUARDAR COTIZACION --}}
        <template x-if="!venta_realizada &&
            total > 0  && 
            nit_valido &&
            (
                contado_metodo == 1 ||
                (contado_metodo == 2 && confirmacion_neolink.length >= 4) || 
                ((contado_metodo == 4 || contado_metodo == 5) && confirmacion_transferencia.length >= 4)
            )
            " >
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <button class="btn btn-success w-100" x-on:click="guardarCotizacion()">GUARDAR VENTA</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- imprimir factura --}}
        <template x-if="venta_realizada && cotizacion_id != null">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <a :href="'{{ config("app.url") . "/admin/cotizaciones/envio/" }}' + cotizacion_id" target="_blank" class="btn btn-primary w-100" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF FACTURA">
                                IMPRIMIR <span x-text="selector_facturacion || facturacion_obligatoria ? ' FACTURA' : ' RECIBO'"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="venta_realizada">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <a :href="'{{ config("app.url") . "/admin/punto-venta" }}'" class="btn btn-success w-100">
                                INICIAR NUEVA VENTA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    @include("livewire.cotizaciones.cotizacion-punto-venta.cotizacion-punto-venta-alpine")
</div>