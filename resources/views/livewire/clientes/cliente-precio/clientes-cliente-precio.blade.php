<div x-data="clientesClientePrecio()" x-init="inicio()" class="mb-4 pb-4">
    
    <div class="card">
        <div class="card-body row">
            <div class="col-6">
                <input type="text" id="find" class="form-control" x-model="find" placeholder="Buscar Producto">
            </div>
            <div class="col-6">
                <label for="find"> </label>
                <div class="btn btn-primary float-end" x-on:click="guardar">
                    Guardar
                </div>
            </div>
            <div class="col-12 table-responsive">
                <table class="table table-hover table-bordered mt-3 ">
                    <thead>
                        <tr class="bg-primary text-center">
                            <td>Código Producto</td>
                            <td>Nombre Producto</td>
                            <td>Min</td>
                            <td>Max</td>
                            <td>Precio</td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="producto in productosFiltrados">
                            <tr :class="cliente_precios.filter(item => item.producto_id == producto.id ).length > 0 ? 'bg-label-success' : '' ">
                                <td class="text-center" :class="cliente_precios.filter(item => item.producto_id == producto.id ).length > 0 ? ' font-weight-bold' : '' ">
                                    <span x-text="producto.id"></span>
                                </td>
                                <td>
                                    <span x-text="producto.corte.name"></span> - 
                                    <span x-text="producto.producto_presentacione.name"></span> - 
                                    <span x-text="producto.producto_empaque.name"></span>
                                </td>
                                <td>
                                    <span x-text="producto.producto_precios_min_precio"></span>
                                </td>
                                <td>
                                    <span x-text="producto.producto_precios_max_precio"></span>
                                </td>
                                
                                <td>
                                    <input type="number" step="any" class="form-control text-center" x-model="precios[producto.id]" placeholder="Precio Especial" :class="cliente_precios.filter(item => item.producto_id == producto.id ).length > 0 ? 'border-success' : '' ">
                                </td>
                                <td>
                                    <template x-if="cliente_precios.filter(item => item.producto_id == producto.id ).length > 0">
                                        <div class="btn btn-danger" x-on:click="borrar(producto.id)">
                                            <i class="fa-duotone fa-light fa-trash-can"></i>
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

    @include("livewire.clientes.cliente-precio.clientes-cliente-precio-alpine")
</div>