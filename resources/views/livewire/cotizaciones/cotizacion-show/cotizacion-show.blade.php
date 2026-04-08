<div x-data="cotizacionShow()" x-init="inicio()" x-on:livewire-upload-start="uploading = true"
x-on:livewire-upload-finish="uploading = false"
x-on:livewire-upload-cancel="uploading = false"
x-on:livewire-upload-error="uploading = false"
x-on:livewire-upload-progress="progress = $event.detail.progress" >
    {{-- Modal para verificar conectividad con SAT --}}
    @livewire('agencias-virutal.agencia-virtual-test.agencia-virtual-test')
    {{-- Informacion y Accciones --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
        <div class="d-flex flex-column justify-content-center gap-2 gap-sm-0">
            <h5 class="mb-1 mt-3 d-flex flex-wrap gap-2 align-items-end">
                Cotización # <span x-text="cotizacion.id"></span> / <span x-text="'GTQ ' + moneda(cotizacion.total_solicitado)"></span> / REAL <span x-text="'GTQ ' + moneda(total_real)"></span>
            </h5>
            <div>
                <span x-text="cotizacion.sede.name"></span><br>
                <span x-text="moment(cotizacion.created_at).locale('es').format('dddd D MMMM Y - HH:mm')"></span>
            </div>

            {{-- Informacion --}}
            <p class="text-body">
                <span class="badge bg-label-danger mb-2">
                    <span x-text="cotizacion.venta_statu.name"></span>
                </span> 
                <span class="badge bg-label-success mb-2">
                    <span x-text="cotizacion.venta_tipo.name"></span>
                    <template x-if="cotizacion.venta_tipo.name == 'CONTADO'">
                        <span x-text="'/ ' + cotizacion.pago_tipo.name"></span>
                    </template>
                </span>

                <template x-if="cotizacion.facturar == 'SI' ">
                    <span class="badge bg-label-warning mb-2">
                        <span>FACTURAR</span> - 
                        <span x-text="cotizacion.nit"></span>
                    </span>
                </template>

                <span class="badge bg-label-info mb-2">
                    <span x-text="cotizacion.user.name"></span>
                </span>
            </p>

            {{-- Acciones --}}
            <p class="text-body">
                <a href="{{ route('cotizaciones.cotizacion.pdf', $cotizacion['id']) }}" target="_blank" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF COTIZACIÓN">
                    <i class="fa-light fa-file-pdf " x-ref="tooltip" x-init="actualizarTooltip"></i>
                </a>

                <template x-if="telefonos.length == 1">
                    <span class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="ENVIAR COTIZACIÓN" x-on:click="confirmarEnvio(telefonos[0].numero)" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-brands fa-whatsapp"></i>
                    </span>
                </template>

                <template x-if="telefonos.length > 1">
                    <span class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="ENVIAR COTIZACIÓN" x-on:click="seleccioneNumeroTelefono()" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-brands fa-whatsapp"></i>
                    </span>
                </template>

                <template x-if="cotizacion.venta_statu_id >= 3">
                    <a href="{{ route('cotizaciones.comanda.pdf', $cotizacion['id']) }}" target="_blank" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF COMANDA" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-light fa-file-pdf"></i>
                    </a>
                </template>

                <template x-if="cotizacion.venta_statu_id >= 3">
                    <span class="btn btn-sm btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="IMPRIMIR COMANDA" x-on:click="imprimirComanda()" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-light fa-print"></i>
                    </span>
                </template>

                <template x-if="cotizacion.facturar == 'NO'">
                    <a target="_blank" :href="cotizacion.url_fel" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="top" title="FACTURAR" x-ref="tooltip" x-init="actualizarTooltip" x-on:click="modificarFacturacion()">
                        <i class="fa-light fa-file-pdf"></i>
                    </a>
                </template>

                <template x-if="cotizacion.venta_statu_id >=5 && cotizacion.facturar == 'SI' && cotizacion.url_fel != null">
                    <a target="_blank" :href="cotizacion.url_fel" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="VER FACTURA" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-light fa-file-pdf"></i>
                    </a>
                </template>

                <template x-if="cotizacion.venta_statu_id >=5 && cotizacion.facturar == 'SI' && cotizacion.url_fel == null">
                    <span class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="CREAR FACTURA" x-ref="tooltip" x-init="actualizarTooltip" x-on:click="crearFactura()" >
                        <i class="fa-light fa-file-pdf"></i>
                    </span>
                </template>

                <template x-if="cotizacion.venta_statu_id >= 6">
                    <a href="{{ route('cotizaciones.envio.pdf', $cotizacion['id']) }}" target="_blank" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF ENVIO" x-ref="tooltip" x-init="actualizarTooltip">
                        <i class="fa-thin fa-truck"></i>
                    </a>
                </template>
            </p>
        </div>
    </div>
    
    <!-- Datos del pedido -->
    <div class="row">

        {{-- primera comlumna --}}
        <div class="col-12 col-lg-8">

            {{-- Buscador de productos --}}
            <template x-if="agregar_producto">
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

            <template x-if="cotizacion.cotizacion_detalles.length > 0">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title m-0">
                            Detalle de la Cotización 
                        </h5>
                        <h6 class="m-0">
                            
                        </h6>
                    </div>
                    <div class="card-datatable table-responsive">
                        <table class="datatables-order-details table border-top" >
                            <thead>
                                <tr >
                                    <th style="font-size: 0.75rem;" class="align-middle w-50 text-center">Producto</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Precio</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Libras Solicitadas</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Descuento</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">SubTotal Solicitado</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Libras Reales</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">SubTotal Real</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Porcentaje</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="item in cotizacion.cotizacion_detalles">
                                        <tr>
                                            <td style="font-size: 0.80rem;" >
                                                <span x-text="item.producto.corte.name"></span> - 
                                                <span x-text="item.producto.producto_presentacione.abreviatura"></span>
                                                <span x-text="item.producto.producto_empaque.abreviatura"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;" class="text-right">
                                                <span x-text="item.precio"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;" >
                                                <template x-if="!editar_detalle">
                                                    <span x-text="item.peso_solicitado"></span>
                                                </template>
                                                <template x-if="editar_detalle">
                                                    <input type="number" step="any" class="form-control" x-model="item.peso_solicitado" style="width: 100px;">
                                                </template>
                                            </td>
                                            <td style="font-size: 0.80rem;" >
                                                <span x-text="item.discount"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;">
                                                <span x-text="moneda(item.peso_solicitado * item.precio)"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;" >
                                                <span x-text="item.real"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;">
                                                <span x-text="moneda(item.real * item.precio)"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;">
                                                <div class="progress">
                                                    <div class="progress-bar text-black" role="progressbar" :style="'width:' + moneda(item.porcentaje) + '%';" :aria-valuenow="moneda(item.porcentaje)" aria-valuemin="0" aria-valuemax="100" :class="item.porcentaje < 50 ? 'bg-danger' : item.porcentaje >= 50 && item.porcentaje < 100 ? 'bg-primary' : 'bg-success'" >
                                                        <span x-text="moneda(item.porcentaje) + '%'"></span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    
                                </template>
                            </tbody>
                        </table>
                        <template x-if="editar_detalle">
                            <div class="btn btn-sm btn-primary m-2" x-on:click="agregar_producto = true">
                                Agregar producto
                            </div>
                        </template>
                        <div class="d-flex justify-content-end align-items-center m-3 mb-2 p-1">
                            <div class="order-calculations">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-150 text-heading">Sub Total Solicitado:</span>
                                    <h6 class="mb-0">
                                        <span x-text="'GTQ ' + moneda(total)"></span>
                                    </h6>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-150 text-heading">Descuento:</span>
                                    <h6 class="mb-0">
                                        <span x-text="'GTQ ' + moneda(descuento)"></span>
                                    </h6>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-150 text-heading">Total Solicitado:</span>
                                    <h6 class="mb-0">
                                        <span x-text="'GTQ ' + moneda(total-descuento)"></span>
                                    </h6>
                                </div>
                                <div class="d-flex justify-content-between ">
                                    <h4 class="w-px-150 mb-0 text-primary">TOTAL REAL:</h4>
                                    <h4 class="mb-0"><span x-text="'GTQ ' + moneda(total_real)" class="text-primary"></span></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            {{-- productos adicionales --}}
            <template x-if="cotizacion.cotizacion_adicional_detalles.length > 0">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title m-0">
                            Productos Adicionales
                        </h5>
                        <h6 class="m-0">
                            
                        </h6>
                    </div>
                    <div class="card-datatable table-responsive">
                        <table class="datatables-order-details table border-top" >
                            <thead>
                                <tr >
                                    <th style="font-size: 0.75rem;" class="align-middle w-50 text-center">Producto</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Precio</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Cantidad</th>
                                    <th style="font-size: 0.75rem;" class="align-middle w-25 text-center">Sub Total</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="item in cotizacion.cotizacion_adicional_detalles">
                                        <tr>
                                            <td style="font-size: 0.80rem;" >
                                                <span x-text="item.adicional_producto.name"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;" class="text-right">
                                                <span x-text="item.precio"></span>
                                            </td>
                                            <td style="font-size: 0.80rem;" >
                                                <template x-if="!editar_detalle">
                                                    <span x-text="item.cantidad"></span>
                                                </template>
                                                <template x-if="editar_detalle">
                                                    <input type="number" step="any" class="form-control" x-model="item.cantidad" style="width: 100px;">
                                                </template>
                                            </td>
                                            <td style="font-size: 0.80rem;">
                                                <span x-text="moneda(item.cantidad * item.precio)"></span>
                                            </td>
                                            
                                        </tr>
                                    
                                </template>
                            </tbody>
                        </table>
                        <template x-if="editar_detalle">
                            <div class="btn btn-sm btn-primary m-2" x-on:click="agregar_producto = true">
                                Agregar producto
                            </div>
                        </template>
                        <div class="d-flex justify-content-end align-items-center m-3 mb-2 p-1">
                            <div class="order-calculations">
                                
                                <div class="d-flex justify-content-between ">
                                    <h4 class="w-px-150 mb-0 text-primary">TOTAL:</h4>
                                    <h4 class="mb-0"><span x-text="'GTQ ' + moneda(cotizacion.cotizacion_adicional_detalles.reduce((a, b) => a + parseFloat(b.precio) * parseFloat(b.cantidad), 0))" class="text-primary"></span></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <div class="row">
                <div class="col-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            Comentarios
                        </div>
                        <div class="card-body">
                            <p x-text="cotizacion.comentarios"></p>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card mb-4">
                        <div class="card-header pb-2">
                            Dia y Hora
                        </div>
                        <div class="card-body">
                            <span x-text="cotizacion.day_delivery"></span> 
                            <span x-text="moment(cotizacion.day_delivery_at).format('DD/MM/YYYY')"></span> 
                            <span x-text="cotizacion.hour_delivery"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    PAGOS
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Monto</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="pago in cotizacion.pagos">
                                <tr>
                                    <td x-text="moment(pago.created_at).locale('es').format('ddd D/M/Y HH:mm')"></td>
                                    <td x-text="pago.pago_tipo.name"></td>
                                    <td x-text="moneda(pago.valor)"></td>
                                    <td x-text="pago.user.name"></td>
                                </tr>
                            </template>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

        {{-- segundo columna --}}
        <div class="col-12 col-lg-4">

            <template x-if="!editar_detalle">
                <div class="card mb-4">
                    <div class="card-body">
                        <a :href="'{{ config('app.url') }}/admin/cotizaciones/'+cotizacion.id+'/edit'" class="btn btn-info w-100" x-on:click="editarDetalle()">Editar </a>
                    </div>
                </div>
            </template>
            
            <template x-if="editar_detalle">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="btn btn-success w-100" x-on:click="actualizarDetalle()">Guardar</div>
                    </div>
                </div>
            </template>

            {{-- subir foto --}}
            <div class="card mb-4">
                <div class="card-body pb-0">
                    <div class="">Subir Archivo</div>
                </div>
                <div class="card-body pb-0" style="font-size: 0.8rem">
                    <input class="form-control" type="file" accept="image/*,application/pdf" wire:model="photo" @change="fileChosen($event)" >
                    <div class="form-check form-check-inline mt-3">
                        <label class="form-check-label" >
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" x-model="imagen_tipo_pago" value="Neolink"> Neolink
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label" >
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" x-model="imagen_tipo_pago" value="Transferencia" > Transferencia
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label" >
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" x-model="imagen_tipo_pago" value="Deposito"  />
                            Deposito
                        </label>
                    </div>
                    <div class="form-check form-check-inline text-info">
                        <label class="form-check-label" >
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" x-model="imagen_tipo_pago" value="Deposito"  />
                            Retención
                        </label>
                    </div>
                </div>

                <template x-if="preview != '' && $wire.photo_url.length == 0">
                    <div class="card-body pb-2 ">
                        <div class="d-flex justify-content-center">
                            <div class="spinner-border" role="status"></div>
                        </div>
                    </div>
                </template>

                <template x-if="imagen_tipo_pago != '' && $wire.photo_url.length > 0">
                    <div class="card-body pb-2 ">
                        <button class="btn w-100" x-on:click="gurdarImagen"  :class="type_file.includes('pdf') ? 'btn-primary' : 'btn-info' ">
                            <span x-text="type_file.includes('pdf') ? 'Guardar PDF' : 'Guardar Imagen' "></span>
                        </button>
                    </div>
                </template>

                <template x-if="preview != '' && type_file.includes('image')">
                    <div class="card-body pb-2">
                        <div class="d-flex justify-content-center">
                            <img :src="preview" alt="" class="img-fluid" style="width: 100%; height: auto;">
                        </div>
                    </div>
                </template>

                <template x-if="preview != '' && type_file.includes('pdf')">
                    <div class="card-body pb-2">
                        <div class="d-flex justify-content-center text-danger">
                            <span class="me-2">ARCHIVO PDF</span> 
                            <span class="fs-5"><i class="fa-light fa-file-pdf"></i></span>
                        </div>
                    </div>
                </template>

                <div class="card-body pb-2">
                    @foreach($photos as $photo)
                        <div class="mb-2">
                            <a target="_blank" href="{{ $photo['url'] }}" style="font-size: 0.75rem" >{{ $photo['name'] }}</a>
                            <button class="btn btn-outline btn-xs btn-danger float-end" x-on:click="borrarImagen({{ $photo['id'] }})">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- PRE confirmar respuesta del cliente --}}
            <template x-if="cotizacion.venta_statu_id == 2">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-titlem-0">PRE CONFIRMAR COTIZACIÓN</h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success w-100 mb-4" x-on:click="preAprobarCotizacion()">
                            PRE CONFIRMAR
                        </button>
                        <button class="btn btn-outline-danger w-100" x-on:click="cancelarCotizacion()">Cancelar Cotización</button>
                    </div>
            </template>

            {{-- Confirmar respuesta del cliente --}}
            <template x-if="cotizacion.venta_statu_id == 4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-titlem-0">CONFIRMAR COTIZACIÓN</h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success w-100 mb-4" x-on:click="aprobarCotizacion()">
                            CONFIRMAR
                        </button>
                        <button class="btn btn-outline-danger w-100" x-on:click="cancelarCotizacion()">Cancelar Cotización</button>
                    </div>
            </template>

            {{-- CONDUCTORES  --}}
            <template x-if="cotizacion.venta_tipo_id == 2 && cotizacion.despacho_en_local != 'SI' ">
                <template x-if="(cotizacion.asignar_piloto_envios.length == 0 && cotizacion.venta_statu_id == 5) && ((cotizacion.pago_tipo.name == 'TRANSFERENCIA' && cotizacion.confirmacion_transferencia != null) || (cotizacion.pago_tipo.name == 'EFECTIVO') || (cotizacion.pago_tipo.name == 'NEOLINK'))">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="card-title m-0">ASIGNAR PILOTO / CONDUCTOR</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <select name="" id="" class="form-control" x-model="repartidor_selected">
                                    <option value="">Seleccione un piloto</option>
                                    <template x-for="item in repartidores">
                                        <option :value="item.id" x-text="item.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <template x-if="repartidor_selected != ''">
                            <div class="card-body">
                                <button class="btn btn-primary btn-block" x-on:click="asignarRepartidor()">Asignar</button>
                            </div>
                        </template>
                    </div>
                </template>
            </template>

            {{-- CONDUCTORES  --}}
            <template x-if="cotizacion.venta_tipo_id == 1  && cotizacion.venta_statu_id == 5  && cotizacion.despacho_en_local != 'SI'">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title m-0">ASIGNAR PILOTO / CONDUCTOR</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <select name="" id="" class="form-control" x-model="repartidor_selected">
                                <option value="">Seleccione un piloto</option>
                                <template x-for="item in repartidores">
                                    <option :value="item.id" x-text="item.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <template x-if="repartidor_selected != ''">
                        <div class="card-body">
                            <button class="btn btn-primary btn-block" x-on:click="asignarRepartidor()">Asignar</button>
                        </div>
                    </template>
                </div>
            </template>

            {{-- confirmar transferencia --}}
            @can('cotizaciones.transferencia')
                <template x-if="cotizacion.venta_tipo_id == 2">
                    <span>
                        <template x-if="cotizacion.venta_statu_id == 5 &&  cotizacion.pago_tipo.name == 'TRANSFERENCIA' && cotizacion.confirmacion_transferencia == null">
                            <div class="card mb-4">
                                <div class="card-header pb-0">
                                    <h6 class="card-title m-0 py-0">
                                        <span>CONFIRMAR TRANSFERENCIA</span>
                                    </h6>
                                </div>
                                
                                <div class="card-body">
                                    <input type="text" class="form-control mb-2" placeholder="Ingrese el número de Transferencia" x-model="confirmacion_transferencia" >
                                    <button class="btn btn-success w-100 mb-4" x-on:click="pagoTransferencia()" :disabled="confirmacion_transferencia.length == 0">
                                        <template x-if="confirmacion_transferencia.length == 0">
                                            <span>
                                                Digite el Numero de Transferencia
                                            </span>
                                        </template>
    
                                        <template x-if="confirmacion_transferencia.length > 0">
                                            <span>
                                                Confirmar
                                            </span>
                                        </template>
                                    </button>
                                    <button class="btn btn-outline-danger w-100" x-on:click="cancelarCotizacion()">Cancelar Cotización</button>
                                </div>
                            </div>    
                        </template>
    
                        <template x-if="cotizacion.venta_statu_id == 5 &&  cotizacion.pago_tipo.name == 'DEPOSITO' && cotizacion.confirmacion_transferencia == null">
                            <div class="card mb-4">
                                <div class="card-header pb-0">
                                    <h6 class="card-title m-0 py-0">
                                        <span>CONFIRMAR DEPOSITO</span>
                                    </h6>
                                </div>
                                
                                <div class="card-body">
                                    <input type="text" class="form-control mb-2" placeholder="Ingrese el número de Boleta" x-model="confirmacion_transferencia" >
                                    <button class="btn btn-success w-100 mb-4" x-on:click="pagoTransferencia()" :disabled="confirmacion_transferencia.length == 0">
                                        <template x-if="confirmacion_transferencia.length == 0">
                                            <span>
                                                Numero de Boleta
                                            </span>
                                        </template>
    
                                        <template x-if="confirmacion_transferencia.length > 0">
                                            <span>
                                                Confirmar
                                            </span>
                                        </template>
                                    </button>
                                    <button class="btn btn-outline-danger w-100" x-on:click="cancelarCotizacion()">Cancelar Cotización</button>
                                </div>
                            </div>    
                        </template>
                    </span>
                </template>
            @endcan

            {{-- confirmar NEOLINK--}}
            @can('cotizaciones.neolink')
                <template x-if="cotizacion.venta_tipo_id == 2">
                    <template x-if="(cotizacion.venta_statu_id == 5 || cotizacion.venta_statu_id == 6) && cotizacion.pago_tipo.name == 'NEOLINK' && cotizacion.confirmacion_neolink == null ">
                        <div class="card mb-4">
                            <div class="card-header pb-0">
                                <h6 class="card-title m-0 py-0">
                                    <span>CONFIRMAR NEOLINK</span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <input type="text" class="form-control mb-2" placeholder="Ingrese el número de Confirmación" x-model="confirmacion_neolink" >
                                <button class="btn btn-success w-100 mb-4" x-on:click="pagoNeolink()" :disabled="confirmacion_neolink.length == 0">
                                    <template x-if="confirmacion_transferencia.length == 0">
                                        <span>
                                            Digite el Numero de Confirmación
                                        </span>
                                    </template>

                                    <template x-if="confirmacion_transferencia.length > 0">
                                        <span>
                                            Confirmar
                                        </span>
                                    </template>
                                </button>
                                <button class="btn btn-outline-danger w-100" x-on:click="cancelarCotizacion()">Cancelar Cotización</button>
                            </div>
                        </div>
                    </template>
                </template>
            @endcan

            @hasanyrole('DEV|SUPERADMIN|CONTABILIDAD')
                <template x-if="cotizacion.venta_statu_id >= 6">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <h6 class="card-title m-0 py-0">
                                <span>CANCELAR</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            
                            <button class="btn btn-danger w-100" x-on:click="cancelarCotizacion()">CANCELAR COTIZACIÓN</button>
                        </div>
                    </div>
                </template>
            @endhasanyrole

            {{-- ESPERANDO confirmar transferencia --}}
            @cannot('cotizaciones.transferencia')
                <template x-if="cotizacion.venta_tipo_id == 2">
                    <template x-if="cotizacion.venta_statu_id == 5 && cotizacion.pago_tipo.name == 'TRANSFERENCIA'">
                        <div class="card mb-4">
                            <div class="card-body pb-0">
                                <h6 >
                                    <span class="text-danger">
                                        ESPERANDO QUE CONFIRMEN CÓDIGO DE <b x-text="cotizacion.pago_tipo.name"></b>
                                    </span>
                                </h6>
                            </div>
                        </div>
                    </template>
                </template>
            @endcannot

            {{-- ESPERANDO confirmar NEOLINK--}}
            @cannot('cotizaciones.neolink')
                <template x-if="cotizacion.venta_tipo_id == 2">
                    <template x-if="cotizacion.venta_statu_id == 5 && cotizacion.pago_tipo.name == 'NEOLINK' ">
                        <div class="card mb-4">
                            <div class="card-body pb-0">
                                <h6 >
                                    <span class="text-danger">
                                        ESPERANDO QUE CONFIRMEN CÓDIGO DE <b x-text="cotizacion.pago_tipo.name"></b>
                                    </span>
                                </h6>
                            </div>
                        </div>
                    </template>
                </template>
            @endcannot

            {{-- abrir pagina para registrar pago por otro medio --}}
            <template x-if="cotizacion.venta_tipo_id == 2 && pagado < cotizacion.total_real" >
                <div class="card mb-4">
                    <div class="card-body ">
                        <a class="btn btn-primary" :href="'{{ config('app.url') }}/admin/pagos/realizar-pago/'+cotizacion.id" >REALIZAR PAGO POR OTRO MEDIO</a>
                    </div>
                </div>
            </template>

            {{-- datos del CONDUCTOR ASIGNADO  --}}
            <template x-if="cotizacion.asignar_piloto_envios.length > 0 &&  cotizacion.despacho_en_local != 'SI'">
                <div class="card mb-4">
                    <div class="card-body">
                        Repartidor Asignado: <span x-text="cotizacion.asignar_piloto_envios[0].user.name"></span>
                    </div>
                </div>
            </template>

            <template x-if="cotizacion.pago_tipo_id == 1 && cotizacion.despacho_en_local == 'SI' && cotizacion.venta_statu_id == 5 && show_pago_efectivo">
                <div class="card mb-4">
                    <div class="card-body">
                        <button class="btn btn-success w-100 mb-4" x-on:click="pagoEfectivo()">
                            PAGO EN EFECTIVO
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="cotizacion.venta_tipo_id == 1 && cotizacion.despacho_en_local == 'SI' && cotizacion.venta_statu_id == 5">
                <div class="card mb-4">
                    <div class="card-body">
                        <button class="btn btn-success w-100 mb-4" x-on:click="entregada()">
                            ENTREGADA
                        </button>
                    </div>
                </div>
            </template>

            {{-- datos del cliente --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title m-0">Detalles del Cliente</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-start align-items-center mb-4">
                        <div class="d-flex flex-column">
                            <a href="{{ url('app/user/view/account') }}" class="text-body text-nowrap">
                                <h6 class="mb-0 text-wrap  ">
                                    <span x-text="cotizacion.cliente.name"></span>
                                </h6>
                            </a>
                            <small class="text-muted">Cliente Código: #<span x-text="cotizacion.cliente.id"></span></small><br>

                            @hasanyrole('DEV|SUPERADMIN|CONTABILIDAD')
                                <div class="text-info">Telefono: <span x-text="cotizacion.cliente.cliente_telefonos[0]?.numero"></span></div>
                            @endhasanyrole
                        </div>
                    </div>

                    {{-- Dirección de entrega --}}
                    <div class="d-flex justify-content-between">
                        <h6 class="card-title m-0">Dirección de entrega</h6>
                    </div>

                    <template x-if="cotizacion.despacho_en_local != 'SI'">
                        <div class=" mb-4 text-info">
                            <span x-text="cotizacion.direccion_entrega"></span>
                        </div>
                    </template>

                    <template x-if="cotizacion.despacho_en_local == 'SI'">
                        <div class=" mb-4 text-danger">
                            ENTREGA EN LOCAL
                        </div>
                    </template>

                    {{-- <div class="d-flex justify-content-start align-items-center ">
                        <span class="avatar rounded-circle bg-label-success me-2 d-flex align-items-center justify-content-center">
                            <i class='ti ti-shopping-cart ti-sm'></i>
                        </span>
                        <h6 class="text-body text-nowrap mb-0">
                            <span x-text="cotizacion.cliente.cotizaciones.length"></span> Ventas
                        </h6>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor Styles -->
    @section('vendor-style')
    @vite(['resources/assets/vendor/libs/dropzone/dropzone.scss'])
    @endsection

    <!-- Vendor Scripts -->
    @section('vendor-script')
    @vite(['resources/assets/vendor/libs/dropzone/dropzone.js'])
    @endsection

    <!-- Page Scripts -->
    @section('page-script')
    @vite(['resources/assets/js/forms-file-upload.js'])
    @endsection

    @include("livewire.cotizaciones.cotizacion-show.cotizacion-show-alpine")
</div>