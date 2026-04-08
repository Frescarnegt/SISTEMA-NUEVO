<div x-data="sedePrecios()" x-init="inicio()" >
    <div class="card">
        <div class="table-responsive border rounded">
            <table class="table table-hover table-striped table-bordered ">
                <thead class="bg-primary">
                    <tr>
                        <th class="text-center my-auto text-black ">
                            <div class="my-3 text-center">
                                SEDES
                            </div>
                        </th>
                        <template x-for="precio_regla in precio_reglas" :key="precio_regla.id">
                            <th class="text-center text-black p-0" style="font-size: 0.95em;" >
                                <span class="text-white">
                                    REGLA ID: <span x-text="precio_regla.id"></span> 
                                </span><br>
                                <span x-text="precio_regla.producto_empaque.abreviatura"></span> <br>
                                DESDE: <span x-text="precio_regla.desde_libras"></span>
                                HASTA: <span x-text="precio_regla.hasta_libras"></span>
                            </th>
                        </template>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="sede in sedes" :key="sede.id">
                        <tr>
                            <td class="text-white" x-text="sede.name"></td>
                            <template x-for="regla in precio_reglas" :key="regla.id">
                                <td>
                                    <label class="form-check ps-4 mx-auto ">
                                        <input type="checkbox"  class="form-check-input ms-3 " x-model="sedeReglas[sede.id][regla.id].seleccionado" :checked="sedeReglas[sede.id][regla.id].seleccionado" > 
                                    </label>
                                    <input type="number" step="any" class="form-control" placeholder="Desde" x-model="sedeReglas[sede.id][regla.id].desde"  style="width:105px !important">
                                    <input type="number" step="any" class="form-control" placeholder="Hasta" x-model="sedeReglas[sede.id][regla.id].hasta"  style="width:105px !important">
                                </td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <button class="btn btn-success float-end" x-on:click="actualizarSedePrecioReglas()">Actualizar</button>
                </div>
            </div>
        </div>
    </div>
    @include("livewire.sedes.sede-precios.sede-precios-alpine")
</div>