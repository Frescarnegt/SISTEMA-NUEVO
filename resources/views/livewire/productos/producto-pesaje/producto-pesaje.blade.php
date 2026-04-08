<div x-data="productoPesaje()" x-init="inicio()" >
    
    <div>
        <h1>REGISTRO DE PESAJES</h1>

        <template x-if="camaraActiva">
            <div class="btn btn-danger mb-2 float-end" x-on:click="switchCamara()"  :class="isMobile ? 'w-100' :  '' ">
                APAGAR ESCANER
            </div>
        </template>

        <template x-if="!camaraActiva">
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

    

    <template x-if="producto_completo != undefined">
        <div class="mt-4">
            <div class="card ">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <span x-text="producto_completo.corte.name"></span>
                        </div>
    
                        <div class="col-md-3 col-12">
                            <span x-text="producto_completo.producto_presentacione.name"></span>
                        </div>
    
                        <div class="col-md-3 col-12">
                            <span x-text="producto_completo.producto_empaque.name"></span>
                        </div>
    
                        <div class="col-md-3 col-12">
                            PESO: <span x-text="parseInt(peso)/100"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mt-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12  ">
                            <div class="btn btn-success float-end" x-on:click="guardarPesaje"  :class="isMobile ? 'w-100' : ''">
                                GUARDAR REGISTRO
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    @include("livewire.productos.producto-pesaje.producto-pesaje-alpine")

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