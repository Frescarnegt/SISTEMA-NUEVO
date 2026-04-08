<div x-data="ventaNueva()" x-init="inicio()" class="row">
    {{-- Detalles de la cotización --}}
    <div class="col-md-8 col-12">
        
        {{-- Buscador de productos --}}
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <input type="search" name="search" id="search" x-ref="search" class="form-control" placeholder="Buscar Producto" x-on:click.away="hideOptions" x-model="search" x-on:click="showOptions" autofocus  >
                            <div class="position-relative " style="z-index: 1001;" >
                                <div class="card px-1 border overflow-auto position-absolute zindex-dropdown w-100" x-show="optionsVisible" style="height:40vh;">
                                    <template x-if="optionsVisible">
                                        <div class="card-body p-2">
                                            <template x-for="item in filteredData">
                                                <div>
                                                    <div class="my-1 px-2 btn border-none w-100 text-white fw-lighter" style="justify-content: left !important;" x-on:click="selectItem(item); hideOptions()" :class="item.id == selected.id ? 'btn-primary' : 'btn-outline-primary'" >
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
                                <template x-for="empaque in empaques.sort((a, b) => a.id - b.id)">
                                        <template x-for="(item, index) in cotizacion_detalle.sort((a, b) => a.empaque_id - b.empaque_id).filter(item => item.producto_empaque_id == empaque.id)">
                                            <tr :class="cotizacion_detalle.filter(item => item.producto_empaque_id == empaque.id).length == index + 1 ? 'border-bottom border-success' : ''" >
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
                                                <td>
                                                    <span x-text="moneda(item.precio * item.peso)" ></span>
                                                </td>
                                            </tr>
                                        </template>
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

        {{-- Observaciones --}}
        <div class="card mb-2">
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

    {{-- Datos de la cotizació --}}
    <div class="col-md-4 col-12">
        {{-- GUARDAR COTIZACION --}}
        <template x-if="cliente_selected != null && total > 0 && direccion_selected != '' && !isMobile">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <button class="btn btn-success w-100" x-on:click="guardarCotizacion()">GUARDAR COTIZACION</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Clientes --}}
        <div class="card mb-2 pb-4">
            <div class="card-body mb-0 pb-0">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <input type="search" class="form-control" placeholder="Buscar Cliente" x-on:click.away="hideOptions_cliente" x-model="search_cliente" x-on:click="showOptions_cliente">
                            <div class="position-relative " style="z-index: 1001;" >
                                <div class="card px-1 border overflow-auto position-absolute zindex-dropdown w-100" x-show="optionsVisible_cliente" style="height:40vh;">
                                    <template x-if="optionsVisible_cliente">
                                        <div class="card-body p-2">
                                            <template x-for="item in filteredData_cliente">
                                                <div>
                                                    <template x-if="cliente_selected == null">
                                                        <div class="my-1 px-2 btn border-none w-100 text-white fw-lighter" style="justify-content: left !important;" x-on:click="selectItem_cliente(item)">
                                                            <span x-text="item.fullname" ></span>
                                                        </div>
                                                    </template>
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

            <template x-if="cliente_selected != null">
                <div class="card-body mb-0 pb-0">
                    <div class="row">
                        <div class="col-12">
                            <h6 class="mb-0">
                                <b><span x-text="cliente_selected.name"></span></b>
                            </h6>
                        </div>                        
                    </div>                        
                </div>
            </template>

            <template x-if="cliente_selected != null">
                <div class="card-body mb-0 pb-0">
                    Dirección de entrega:
                    <div class="row">
                        <template x-if="cliente_selected.cliente_direcciones.length > 1">
                            <div class="col-12 form-group">
                                <select class="form-control" x-model="direccion_selected" :class="direccion_selected == '' ? 'border-danger' : 'border-success' " >
                                    <option value="">Seleccione una direccion</option>
                                    <template x-for="direccion in cliente_selected.cliente_direcciones">
                                        <option :value="direccion.id" > <span x-text="direccion.direccion + ', ' + direccion.municipio + ', ' + direccion.departamento"></span></option>
                                    </template>
                                </select>
                            </div>
                        </template>

                        <template x-if="cliente_selected.cliente_direcciones.length == 1">
                            <div class="col-12 form-group">
                                <select class="form-control border-success" x-model="direccion_selected" >
                                    <template x-for="direccion in cliente_selected.cliente_direcciones">
                                        <option :value="direccion.id" > <span x-text="direccion.direccion + ', ' + direccion.municipio + ', ' + direccion.departamento"></span></option>
                                    </template>
                                </select>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Crédito o efectivo--}}
        <template x-if="cliente_selected != null ">
            <div class="card mb-2">
                <div class="card-body">
                    METODO DE PAGO
                </div>
                <div class="card-body">
                    <div class="row mb-2 border-bottom">
                        <template x-if=" cliente_selected.limite_credito > 0">
                            <div class="col-12">
                                <div class="form-check mb-2">
                                    <label class="form-check-label" for="defaultRadio1">
                                        <input name="default-radio-1" class="form-check-input" type="radio" value="1" x-model="contado_credito" />
                                        Crédito
                                    </label>
                                </div>
                                <div class="form-check">
                                    <label class="form-check-label" for="defaultRadio2">
                                        <input name="default-radio-1" class="form-check-input" type="radio" value="2" x-model="contado_credito" />
                                        Contado
                                    </label>
                                </div>
                            </div>
                        </template>
                    </div>

                    <template x-if="contado_credito == 1">
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="input-group">
                                    <span class="input-group-text">Dias Credito</span>
                                    <input type="number" class="form-control" x-model="dias_credito">
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="contado_credito == 2">
                        <div class="ro mt-4">
                            <div class="col-12">
                                <template x-for="tipo_pago in tipo_pagos">
                                    <div class="form-check ">
                                        <label class="form-check-label" >
                                            <input name="contado_metodo" class="form-check-input" type="radio" :value="tipo_pago.id" x-model="contado_metodo" />
                                            <span x-text="tipo_pago.name"></span>
                                        </label>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- Factura Electrónica --}}
        <template x-if="cliente_selected != null">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-check form-switch mb-2">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" x-model="facturar">
                                    EMITIR FACTURA ELECTRONICA 
                                </label>
                            </div>
                            <template x-if="facturar">
                                <div class="">
                                    <div class="input-group mb-1">
                                        <span class="input-group-text">NIT</span>
                                        <input type="text" class="form-control" x-model="cliente_selected.nit">
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text">NOMBRE</span>
                                        <input type="text" class="form-control" x-model="cliente_selected.nombre_a_facturar">
                                    </div>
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

        {{-- GUARDAR VENTA --}}
        <template x-if="cliente_selected != null && total > 0 && direccion_selected != '' && isMobile">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <button class="btn btn-success w-100" x-on:click="guardarVenta()">GUARDAR VENTA</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    @include("livewire.cotizaciones.ventas.venta-nueva.venta-nueva-alpine")
</div>