<div x-data="precioProductos()" x-init="inicio()">
    <div class="card mb-2">
        <div class="card-body position-sticky top-0 z-index-10">
            <div class="form-group">
                <select class="form-control" x-model="corteCategoriaSelected">
                    <option value="">TODAS LAS CATEGORÍAS</option>
                    <template x-for="corteCategoria in corteCategorias">
                        <option x-text="corteCategoria.name" :value="corteCategoria.id"></option>
                    </template>
                </select>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control border-success" placeholder="Nombre del Corte" x-model="corteName">
                <span class="input-group-text cursor-pointer border-white bg-danger text-white" x-on:click="limpiarNombre">X</span>
            </div>
        </div>
    </div> 

    <template x-for="categoria in categoriasFiltradas">
        <div class="card mb-2 px-0 overflow-hidden">
            <div class="card-body p-1">
                <h5 class="text-center mt-2">
                    <span x-text="categoria.name"></span>
                </h5>
            </div>
            <div class="card-body p-1">
                <div class="table-responsive" >
                    <table class="table table-bordered table-sm table-hover">
                        <thead class="position-sticky top-0 bg-primary text-white ">
                            <tr class="">
                                <th rowspan="3" class="py-1">
                                    <div class="py-2 my-3 text-center">
                                        <h3>CORTE</h3>
                                    </div>
                                </th>
                                <template x-for="regla in precioReglas">
                                    <th style="font-size: 0.6rem !important" class="px-0 py-1 text-black fw-bolder text-center">
                                        <span x-text="regla.producto_presentacione.name"></span>
                                    </th>
                                </template>
                            </tr>
                            <tr >
                                <template x-for="regla in precioReglas">
                                    <th style="font-size: 0.75rem !important" class="px-0 py-1 text-black fw-bolder text-center">
                                        <span x-text="regla.producto_empaque.abreviatura"></span>
                                    </th>
                                </template>
                            </tr>
                            <tr>
                                <template x-for="regla in precioReglas">
                                    <th style="font-size: 0.75rem !important" class="px-0 py-1 text-black fw-bolder text-center">
                                        <span class="text-white" x-text="'Regla ID ' + regla.id "></span> <br>
                                        <span x-text="'Desde ' + regla.desde_libras"></span> <br>
                                        <span x-text="'Hasta ' + regla.hasta_libras"></span>
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="corte in categoria.cortes">
                                <tr x-on:click="corteSelected = corte.id" :class="corteSelected == corte.id ? 'bg-primary' : ''">
                                    <td>
                                        <span x-text="corte.name"></span>
                                    </td>
                                    <template x-for="regla in precioReglas">
                                        <td>
                                            <input style="width:105px !important" type="text" 
                                                   class="form-control text-center" 
                                                   x-model="productos[corte.id][regla.id].precio" 
                                                   x-on:click.outside="actualizarDatos(productos[corte.id][regla.id].precio, productos[corte.id][regla.id].precio_actual)" 
                                                   :class="productos[corte.id][regla.id].precio != '' ? 'border-success' : ''">
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </template>

    @include("livewire.productos.precio-productos.precio-productos-alpine")
</div>
