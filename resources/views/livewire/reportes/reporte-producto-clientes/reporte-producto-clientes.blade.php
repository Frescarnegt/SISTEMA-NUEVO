<div x-data="reporteProductoClientes()" x-init="inicio()" class="">

    <h4 class="card-title">Reporte Clientes que consumen el producto</h4>

    <div class="card mt-2">
        <div class="card-body">
            <div class="form-group">
                Dias a Buscar:
                <input type="text" class="form-control" placeholder="Dias" x-model="dias    ">
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-5">
            <div class="card">
                <div class="card-body pb-0">
                    PRODUCTOS
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Buscar producto..." x-model="buscarProducto">
                    </div>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="producto in productosFiltrados" :key="producto.id">
                                <tr x-on:click="buscarClientes(producto.id)" class="cursor-pointer">
                                    <td x-text="producto.id"
                                        :class="productoSeleccionado == producto.id ? 'bg-primary' : ''"></td>
                                    <td x-text="producto.corte.name + ' - ' + producto.producto_empaque.abreviatura"
                                        :class="productoSeleccionado == producto.id ? 'bg-primary' : ''"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-7">
            <template x-if="clientes_resultado != null">
                <div class="card">
                    <div class="card-body pb-0">                        
                        CLIENTES DEL PRODUCTO
                    </div>
                    <div class="card-body pb-0">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Buscar Cliente..." x-model="filtroCliente">
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th @click="sortBy('id')" class="cursor-pointer">
                                        ID <i class="fas fa-sort"></i>
                                    </th>
                                    <th>Nombre</th>
                                    <th>Lbs</th>
                                    <th @click="sortBy('fecha')" class="cursor-pointer">
                                        Fecha <i class="fas fa-sort"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="cliente in clientesFiltrados" :key="cliente.id">
                                    <tr>
                                        <td x-text="cliente.cotizacione.cliente.id"></td>
                                        <td x-text="cliente.cotizacione.cliente.name"></td>
                                        <td x-text="cliente.peso_real"></td>
                                        <td x-text="moment(cliente.created_at).format('DD/MM/YYYY')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </div>
    </div>


    @include("livewire.reportes.reporte-producto-clientes.reporte-producto-clientes-alpine")
</div>