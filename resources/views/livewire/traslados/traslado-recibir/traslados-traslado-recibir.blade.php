<div x-data="trasladosTrasladoRecibir()" x-init="inicio()" class="row">
    <div class="col-12">

        {{-- Información del traslado --}}
        <div class="card mb-2">
            <div class="card-body p-2">
                <div class="row ">
                    <div class="col-6">
                        <label class="form-label">Sede que envía:</label>
                        <input type="text" class="form-control" :value="sede_envia" disabled>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Sede que recibe:</label>
                        <input type="text" class="form-control" :value="sede_recibe" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-2">
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Producto</th>
                                <th>Cantidad Enviada</th>
                                <th>Cantidad Recibida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="text-center">
                                        <span x-text="index + 1"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.name"></span>
                                    </td>
                                    <td class="text-center">
                                        <span x-text="item.peso_real"></span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number" class="form-control text-center" x-model.number="item.peso_recibido" step="any">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total Libras:</th>
                                <th class="text-center">
                                    <span x-text="moneda(total_real)"></span>
                                </th>
                                <th class="text-center">
                                    <span x-text="moneda(total)"></span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- comentario --}}
        <div class="card mb-2">
            <div class="card-body p-2">
                <div class="row">
                    <div class="col-12 mb-2">
                        <label class="form-label">Comentarios:</label>
                        <textarea class="form-control" rows="2" x-model="comentario_recibe"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Botones --}}
        <div class="card mb-2">
            <div class="card-body p-2">
                <div class="row">
                    <div class="col-12 ">
                        <button class="btn btn-success float-end" x-on:click="guardar()">
                            <span class="me-2">
                                <i class="fa-light fa-box-check"></i>
                            </span>
                            <span>Guardar Recepción</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include("livewire.traslados.traslado-recibir.traslados-traslado-recibir-alpine")
</div>