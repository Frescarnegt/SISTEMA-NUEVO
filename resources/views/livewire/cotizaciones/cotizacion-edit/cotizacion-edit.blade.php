<div x-data="cotizacionEdit()" x-init="inicio()" class="row">

    {{-- cotizacion EDITAR --}}
    <div class="row">
        {{-- Detalles de la cotización --}}
        <div class="col-md-8 col-12">
                
            {{-- Buscador de productos --}}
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
    
            {{-- Productos Seleccionados --}}
            <template x-if="cotizacion_detalle.length > 0">
                <div class="card mb-2 p-2">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Peso</th>
                                    <th scope="col">Precio</th>
                                    @hasanyrole('SUPERADMIN|DEV')
                                        <th scope="col">SubTotal</th>
                                        <th scope="col">Descuento</th>
                                    @endhasanyrole
                                    <th scope="col">Total</th>
                                    
                                </tr>
                            </thead>
                            <tbody>

                                <template x-for="(item, index) in productos_seleccionados">
                                    <tr :key="item.id">
                                        <td class="py-1">
                                            <span class="me-2" >
                                                <button class="btn btn-danger btn-sm" x-on:click="quitarProducto(item.id)" x-init="$nextTick(() => new bootstrap.Tooltip($el))"  data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </span>
                                        </td>
                                        <td>
                                            <span x-text="item.name" style="font-size: 0.8rem"></span>
                                        </td>
                                        <td>
                                            <input type="number" step='0.01' class="form-control form-control-sm text-center" x-model="item.peso" >
                                        </td>
                                        <td>
                                            <span x-text="moneda(item.precio)" ></span>
                                        </td>

                                        @hasanyrole('SUPERADMIN|DEV')
                                        {{-- subtotal --}}
                                        <td>
                                            <span x-text="moneda(item.precio * item.peso)" ></span>
                                        </td>

                                        {{-- descuento --}}
                                        <td>
                                            <input type="number" step='0.01' class="form-control form-control-sm text-center" x-model="item.discount">
                                        </td>
                                        @endhasanyrole

                                        {{-- total --}}
                                        <td>
                                            <span x-text="moneda(item.precio * item.peso - (item.discount ?? 0))" ></span>
                                        </td>
                                        
                                    </tr>
                                </template>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="@hasanyrole('SUPERADMIN|DEV') 6 @else 4 @endhasanyrole" class="text-end">
                                        <span class="fw-bold">Sub Total</span>
                                    </td>
                                    <td>
                                        <span x-text="moneda(sub_total)" ></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="@hasanyrole('SUPERADMIN|DEV') 6 @else 4 @endhasanyrole" class="text-end">
                                        <span class="fw-bold">DESCUENTO</span>
                                    </td>
                                    <td>
                                        <span x-text="moneda(descuento)" ></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="@hasanyrole('SUPERADMIN|DEV') 6 @else 4 @endhasanyrole" class="text-end">
                                        <span class="fw-bold">TOTAL</span>
                                    </td>
                                    <td>
                                        <span x-text="moneda(total)" ></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </template>
    
            {{-- Buscador de OTROS productos --}}
            <div class="card mb-2">
                <div class="card-body">
                    Buscar Producto ADICIONAL
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <input type="search" x-ref="search_otros" class="form-control" placeholder="Buscar Producto" x-on:click.away="hideOptionsOtros" x-model="search_otros" x-on:click="showOptionsOtros" >
                                <div class="position-relative " style="z-index: 1001;" >
                                    <div class="card px-1 border overflow-auto position-absolute zindex-dropdown w-100" x-show="optionsVisibleOtros" style="height:40vh;">
                                        <template x-if="optionsVisibleOtros && search_otros.length >= 0">
                                            <div class="card-body p-2">
                                                <template x-for="item in filteredDataOtros">
                                                    <div>
                                                        <div class="my-1 px-2 btn btn-outline-primary border-none w-100 text-white fw-lighter " style="justify-content: left !important;" x-on:click="selectItemOtros(item); hideOptionsOtros()" >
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
    
            {{-- OTROS Productos Seleccionados --}}
            <template x-if="cotizacion_otros_detalle.length > 0">
                <div class="card mb-2 p-2">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>
                            <tbody>
    
                                <template x-for="(item, index) in otros_productos_seleccionados">
                                    <tr class="" >
                                        <td class="py-1">
                                            <span class="me-2" >
                                                <button class="btn btn-danger btn-sm" x-on:click="quitarProductoOtros(item.id)" x-init="$nextTick(() => new bootstrap.Tooltip($el))"  data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </span>
                                        </td>
                                        <td>
                                            <span x-text="item.name" style="font-size: 0.8rem"></span>
                                        </td>
                                        <td>
                                            <input type="number" step='0.01' class="form-control form-control-sm text-center" x-model="item.cantidad" >
                                        </td>
                                        <td>
                                            <span x-text="moneda(item.precio)" ></span>
                                        </td>
                                        <td>
                                            <span x-text="moneda(item.precio * item.cantidad)" ></span>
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
                                        <span x-text="moneda(total_otros)" ></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </template> 
    
            <div class="row ">
                {{-- Observaciones --}}
                <div class="col-8 mb-2">
                    <div class="card ">
                        <template x-if="cotizacion_detalle.length > 0 && !isMobile">
                            <div class="row mt-2">
                                <div class="col-12 p-4">
                                    <div class="form-group">
                                        <label for="comentarios">Observaciones</label>
                                        <textarea class="form-control" rows="3" placeholder="Observaciones" x-model="comentarios"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
    
                {{-- Dia y Hora --}}
                <div class="col-4 mb-2">
                    <div class="card ">
    
                        <template x-if="cotizacion_detalle.length > 0 && !isMobile">
                            <div class="row mt-2">
                                <div class="col-12 px-4 pb-2">
                                    Dia y Hora
                                </div>
                                <div class="col-12 px-4 pb-4">
                                    <div class="form-group">
                                        <input type="date" class="form-control" x-model="day_delivery_at" >                       
                                    </div>
                                </div>
                                <div class="col-12 px-4 pb-4">
                                    <div class="form-group">
                                        <select class="form-control" x-model="hour_delivery">
                                            <option value="">Hora</option>
                                            <template x-for="i in 11">
                                                <option :value="i+7" :selected="hour_delivery === i+7"> <span x-text="i+7 + ':00'"></span></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    
        {{-- Datos de la cotizació --}}
        <div class="col-md-4 col-12">
            {{-- ACTUALIZAR COTIZACION --}}
            <template x-if="
                !isMobile && 
                cliente_selected != null && 
                direccion_selected != '' && 
                total > 0 && 
                nit_valido && 
                ((contado_credito == 2 && contado_metodo != '') || (contado_credito == 1 && dias_credito > 0))
            ">
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <button class="btn btn-success w-100" x-on:click="actualizarCotizacion()">ACTUALIZAR COTIZACION</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
    
            {{-- Clientes --}}
            <div class="card mb-2 pb-4">
                {{-- Nombre del Cliente Seleccionado --}}
                <template x-if="cliente_selected != null">
                    <div class="card-body mb-4 pb-0">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-0">
                                    <b><span x-text="cliente_selected.name"></span></b>
                                </h6>
                            </div>                        
                        </div>                        
                    </div>
                </template>
    
                {{-- Dirección de entrega --}}
                <template x-if="cliente_selected != null">
    
                    <div>
                        {{-- Entrega en local  --}}
                        <div class="card-body my-0 py-0">
                            <div class="form-check form-switch mb-2 " >
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  x-model="despacho_en_local" >
                                    Despachar en local
                                </label>
                            </div>
                        </div>
    
                        <template x-if="!despacho_en_local">
                            <div class="card-body my-0 py-0">
                                Dirección de entrega:
                                <div class="row">
                                    <template x-if="cliente_selected.cliente_direcciones.length > 1">
                                        <div class="col-12 form-group">
                                            <select class="form-control" x-model="direccion_selected" :class="direccion_selected == '' ? 'border-danger' : 'border-success' " >
                                                <option value="">Seleccione una direccion</option>
                                                <template x-for="direccion in cliente_selected.cliente_direcciones">
                                                    <option :value="direccion.id" :selected="direccion.id == direccion_selected"> <span x-text="direccion.direccion + ', ' + direccion.municipio + ', ' + direccion.departamento"></span></option>
                                                </template>
                                            </select>
                                        </div>
                                    </template>
            
                                    <template x-if="cliente_selected.cliente_direcciones.length == 1">
                                        <div class="col-12 form-group">
                                            <select class="form-control border-success" x-model="direccion_selected" >
                                                <template x-for="direccion in cliente_selected.cliente_direcciones">
                                                    <option :value="direccion.id" > 
                                                        <span x-text="direccion.nombre + ', ' +direccion.direccion + ', ' + direccion.municipio + ', ' + direccion.departamento"></span>
                                                    </option>
                                                </template>
                                            </select>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
    
            {{-- Crédito o efectivo--}}
            <template x-if="cliente_selected != null ">
                <div class="card mb-2">
                    <div class="card-body">
                        METODO DE PAGO
                        <template x-if=" cliente_selected.limite_credito > 0">
                            <div class="row my-2 border-bottom">
                                <div class="col-12 mt-2">
                                    <div class="form-check mb-2">
                                        <label class="form-check-label" >
                                            <input name="default-radio-1" class="form-check-input" type="radio" value="1" x-model="contado_credito" />
                                            Crédito
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input name="default-radio-1" class="form-check-input" type="radio" value="2" x-model="contado_credito" />
                                            Contado
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </template>
    
                        <template x-if="contado_credito == 1">
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text">Dias Credito</span>
                                        <input type="number" class="form-control" x-model="dias_credito" readonly>
                                    </div>
                                </div>
                            </div>
                        </template> 
    
                        <template x-if="contado_credito == 2">
                            <div class="ro mt-4">
                                <div class="col-12">
                                    <template x-for="tipo_pago in tipo_pagos">
                                        <template x-if="tipo_pago.name != 'CHEQUE'">
                                            <div class="form-check ">
                                                <label class="form-check-label" >
                                                    <input name="contado_metodo" class="form-check-input" type="radio" :value="tipo_pago.id" x-model="contado_metodo" >
                                                    <span x-text="tipo_pago.name"></span>
                                                </label>
                                            </div>
                                        </template>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
    
            {{-- Factura Electrónica --}}
            <input type="hidden" x-model="filtroFacturar" >
            <template x-if="cliente_selected != null">
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <template x-if="!facturacion_obligatoria"> 
                                    <div class="form-check form-switch mb-2" >
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" x-model="selector_facturacion" >
                                            EMITIR FACTURA ELECTRONICA
                                        </label>
                                    </div>
                                </template>
    
                                <template x-if="(selector_facturacion || facturacion_obligatoria) && total < 2500 ">
                                    <div class="form-check form-check-info mb-2"  x-on:click="seleccionarConsumidorFinal()">
                                        <label class="form-check-label" >
                                            <input class="form-check-input" type="checkbox" x-model="selector_cliente_final" >
                                            CONSUMIDOR FINAL
                                        </label>
                                    </div>
                                </template>
    
                                <template x-if="selector_facturacion || facturacion_obligatoria ">
                                    <div class="">
                                        <div class="input-group mb-1">
                                            <span class="input-group-text">NIT</span>
                                            <input type="text" class="form-control" x-model="nit_receptor" readonly>
                                        </div>
                                    <template x-if="nit_receptor.length > 4 && !nit_valido && $nit_receptor != cliente_selected.nit">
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
            </template>
    
            {{-- Observaciones --}}
            <div class="card mb-2">
                <template x-if="cotizacion_detalle.length > 0 && isMobile">
                    <div class="row mt-2">
                        <div class="col-12 p-4">
                            <div class="form-group">
                                <label for="comentarios">Observaciones</label>
                                <textarea class="form-control" rows="3" placeholder="Observaciones" x-model="comentarios"></textarea>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
    
            {{-- ACTUALIZAR COTIZACION --}}
            <template x-if="cliente_selected != null && total > 0 && direccion_selected != '' && isMobile  && nit_valido && contado_metodo != ''" >
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <button class="btn btn-success w-100" x-on:click="actualizarCotizacion()">ACTUALIZAR COTIZACION</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
    
            
        </div>
    </div>
    
    @include("livewire.cotizaciones.cotizacion-edit.cotizacion-edit-alpine")
</div>