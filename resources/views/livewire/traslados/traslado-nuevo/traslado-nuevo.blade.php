<div x-data="trasladoNuevo()" x-init="inicio()" class="row">

    {{-- información del traslado --}}
    <div class="col-12 mb-2">
        <div class="card">
            <div class="card-body p-2">
                <div class="row">
                    {{-- Sede que envía --}}
                    <div class="col-6 ">
                        <label class="form-label">Sede que envía</label>
                        <select class="form-control"  x-model="sede_envia">
                            <option value="">Seleccionar sede</option>
                            <template x-for="sede in sedes_envian">
                                <option :value="sede.id" x-text="sede.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Sede que recibe --}}
                    <div class="col-6 ">
                        <label class="form-label">Sede que recibe</label>
                        <select class="form-control" x-model="sede_recibe">
                            <option value="">Seleccionar sede</option>
                            <template x-for="sede in sedes_reciben_filtered">
                                <option :value="sede.id" x-text="sede.name"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador de productos --}}
    <div class="col-12 mb-2">
        <div class="card ">
            <div class="card-body p-2">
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
    </div>

    {{-- Detalle del traslado --}}
    <div class="col-12 mb-2"> 
        <div class="card">
            <div class="card-body p-2">
                <h5>
                    Productos para traslado - Libras totales
                    <span x-text="moneda(total)"></span>
                </h5>
                <table class="table table-xs table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Producto</th>
                            <th>Libras</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(producto, index) in productos_seleccionados">
                            <tr>
                                <td> <span x-text="index + 1"></span> </td>
                                <td> <span x-text="producto.name"></span> </td>
                                <td> <input type="number" class="form-control" x-model="producto.peso"> </td>
                                <td> 
                                    <span class="me-2" >
                                        <button class="btn btn-danger btn-sm" x-on:click="quitarProducto(producto.id)" x-init="$nextTick(() => new bootstrap.Tooltip($el))"  data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </span> 
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Comentarios --}}
    <div class="mb-2">
        <div class="card">
            <div class="card-body p-2">
                <label class="form-label">Comentarios</label>
                <textarea class="form-control" rows="2"  placeholder="Comentarios" x-model="comentario_envio"></textarea>
            </div>
        </div>
    </div>

    {{-- Botón guardar --}}
    <template x-if="sede_envia != null && sede_recibe != null && productos_seleccionados.length > 0">
        <div class="mb-2">
            <div class="card">
                <div class="card-body ">
                    <button class="btn btn-success float-end" x-on:click="guardarTraslado()">
                        <i class="fas fa-save"></i>
                        <span class="ms-2">
                            Guardar Traslado
                        </span>
                    </button>
                </div>
            </div>
        </div>    
    </template>

    @include('livewire.traslados.traslado-nuevo.traslado-nuevo-alpine')
</div>