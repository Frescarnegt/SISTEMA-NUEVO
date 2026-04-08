<div x-data="cotizacionCompletar()" x-init="inicio()" >
    <h1>Completar Cotización de forma Manual -  <span x-text="cotizacion.id"></span></h1>

    {{-- Pendiente --}}
    <template x-if="cotizacion.venta_statu_id == 2">
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="alert alert-warning" role="alert">
                    <h4 class="alert-heading">Cotización Pendiente</h4>
                    <p>La cotización se encuentra pendiente de PRE CONFIRMACIóN.</p>
                </div>
            </div>
        </div>
    </template>

    {{-- Completar la cotización --}}
    <template x-if="cotizacion.venta_statu_id == 3">
        <div>
            <div class="card mb-2">
                <div class="card-body p-2">
                    <h2 class="">
                        Detalle de Cotización <b><span class="text-primary" x-text="moneda(porcentaje) + '%'"></span></b> Completado
                    </h2>
                    <div class="demo-vertical-spacing">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" :style="'width:' + moneda(porcentaje) + '%';" :aria-valuenow="moneda(porcentaje)" aria-valuemin="0" aria-valuemax="100" :class="porcentaje < 50 ? 'bg-danger' : porcentaje >= 50 && porcentaje < 100 ? 'bg-primary' : 'bg-success'  " >
                                <span x-text="moneda((peso_real/peso_solicitado)*100) + '%'"></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-1">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td style="width: 50px !important;">Código</td>
                                    <td>Producto</td>
                                    <td>Empaque</td>
                                    <td>Peso Solicitado</td>
                                    <td>Peso Real</td>
                                </tr>
                            </thead>
    
                            <tbody>
                                <template x-for="item in detalles" :key="item.id">
                                    <tr>
                                        <td x-text="item.producto.id"></td>
                                        <td x-text="item.producto.corte.name"></td>
                                        <td x-text="item.producto.producto_empaque.name"></td>
                                        <td x-text="item.peso_solicitado"></td>
                                        <td >
                                            <input type="number" class="form-control" x-model="item.peso_real" >
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>      
            </div> 
            
            <template x-if="liberar">
                <div class="card mb-2">
                    <div class="card-body p-3">
                        <button class="btn btn-success float-end" x-on:click="completarManual()" >
                            <span class="px-2">TERMINAR</span>
                            <i class="fal fa-save"></i>
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="!liberar">
                <div class="card mb-2">
                    <div class="card-body p-3">
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">Cotización Pendiente</h4>
                            <p>La cotización se encuentra pendiente de completar.</p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    {{-- COTIZACION Completa --}}
    <template x-if="cotizacion.venta_statu_id >= 4">
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Cotización Completada</h4>
                    <p>La cotización ha sido completada exitosamente.</p>
                </div>
            </div>
        </div>
    </template>
    
    @include("livewire.cotizaciones.cotizacion-completar.cotizacion-completar-manual-alpine") 
    
</div>