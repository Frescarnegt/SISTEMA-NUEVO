<div x-data="trasladosTrasladoCompletar()" x-init="inicio()" class="row">
    
    <div class="col-12 mb-2">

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

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Cantidad Real</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td x-text="index + 1"></td>
                                    <td x-text="item.name"></td>
                                    <td x-text="item.peso"></td>
                                    <td > <input type="number" x-model="item.peso_real" class="form-control form-control-sm" /></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-2">
        <div class="card">
            <div class="card-body">
                <button class="btn btn-primary float-end" x-on:click="guardar()">Completar Traslado</button>
            </div>
        </div>
    </div>

    @include("livewire.traslados.traslado-completar.traslados-traslado-completar-alpine")
</div>