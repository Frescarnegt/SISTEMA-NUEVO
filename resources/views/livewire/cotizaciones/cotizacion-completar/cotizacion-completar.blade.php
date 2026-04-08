<div x-data="cotizacionCompletar()" x-init="inicio()" >
    <h1>Completar Cotización <span x-text="cotizacion.id"></span></h1>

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
            {{-- CAMARA O PISTOLA --}}
            <div>
                <template x-if="camaraActiva && !pistola">
                    <div class="btn btn-danger mb-2 float-end" x-on:click="switchCamara()"  :class="isMobile ? 'w-100' :  '' ">
                        APAGAR ESCANER
                    </div>
                </template>
    
                <template x-if="!camaraActiva && !pistola">
                    <div class="btn btn-success mb-2 float-end" x-on:click="switchCamara()" :class="isMobile ? 'w-100' :  '' ">
                        ENCENDER ESCANER
                    </div>
                </template>
                
                <div id="scanner-container">
                    <video id="video" autoplay playsinline></video>
                </div>
                
                <template x-if="code != ''">
                    <div class="mb-4">
                        <div class="text-center " >
                            <span x-text="code" class="fs-4 text-success"></span>
                            <div x-on:click="limpiar" class="btn btn-xs btn-danger ms-2">
                                <span class="me-2">Limpiar </span>
                                <i class="fa-light fa-trash-can"></i>
                            </div>
                        </div>
                    </div>
                </template>
    
                <template x-if="code == '' && camaraActiva">
                    <div class="mb-4">
                        <div class="text-center text-warning" >
                            <span class="fs-4 " x-text="message"></span>
                        </div>
                    </div>
                </template>
            </div>
            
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
                                    <td style="width: 50px !important;">Porcentaje</td>
                                    <td>Producto</td>
                                    <td>Empaque</td>
                                    <td>Peso Solicitado</td>
                                    <td>Peso Real</td>
                                    <td>códigos</td>
                                </tr>
                            </thead>
    
                            <tbody>
                                <template x-for="item in detalles" :key="item.id">
                                    <tr>
                                        <td x-text="item.producto.id"></td>
                                        <td >
                                            <div class="progress">
                                                <div class="progress-bar" role="progressbar" :style="'width:' + moneda(item.porcentaje) + '%';" :aria-valuenow="moneda(item.porcentaje)" aria-valuemin="0" aria-valuemax="100" :class="item.porcentaje < 50 ? 'bg-danger' : item.porcentaje >= 50 && item.porcentaje < 100 ? 'bg-primary' : 'bg-success'  " >
                                                    <span x-text="moneda(item.porcentaje) + '%'"></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td x-text="item.producto.corte.name"></td>
                                        <td x-text="item.producto.producto_empaque.name"></td>
                                        <td x-text="item.peso_solicitado"></td>
                                        <td x-html="'<b>'+item.peso_real+'</b>'"></td>
                                        <td >
                                            <template x-for="codigo in item.cotizacion_detalle_producciones" :key="codigo.id">
                                                <div>
                                                    <span x-text="codigo.producto_produccione.codigo_barra"></span>
                                                    <div class="btn btn-xs btn-danger" x-on:click="eliminarCodigo(codigo.producto_produccione.codigo_barra)">
                                                        <i class="fa-light fa-trash-can"></i>
                                                    </div>
                                                    <br>
                                                </div>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>      
            </div>
            
            <div class="card mb-2">
                <div class="card-body p-3">
                    <button class="btn btn-success float-end" x-on:click="completarCotizacion()" >
                        <span class="px-2">TERMINAR</span>
                        <i class="fal fa-save"></i>
                    </button>
                </div>
            </div>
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
    
    @include("livewire.cotizaciones.cotizacion-completar.cotizacion-completar-alpine") 

    <style>
        #scanner-container {
            width: 100%;
            /* max-width: 600px; */
            height: 120px; /* Alto del video */
            overflow: hidden; /* Esconde las partes fuera de esta área */
            position: relative;
        }

        video {
            position: absolute;
            top: -100%; /* Mueve la imagen hacia arriba para mostrar la parte inferior */
            width: 100%;
        }

        #barcode-result {
            margin-top: 20px;
            font-size: 18px;
            color: green;
        }
    </style>
</div>