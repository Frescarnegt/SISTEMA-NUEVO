<div x-data="trasladosTrasladoAsignarPiloto()" x-init="inicio()" class="row">
    <div class="col-12 ">
        <div class="card mb-2">
            <div class="card-body row p-2">
                <div class="col-6 form-group">
                    <label>Sede Envia</label>   
                    <input type='text' class="form-control" x-model="sedeTraslado.sede_envia.name" readonly>
                </div>
                <div class="col-6 form-group">
                    <label>Sede Recibe</label>
                    <input type='text' class="form-control" x-model="sedeTraslado.sede_recibe.name" readonly>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-2">
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Producto</th>
                                <th>Cantidad a Enviar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in detalles" :key="index">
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
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total Libras:</th>
                                <th class="text-center">
                                    <span x-text="moneda(total)"></span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card mb-2">
            <div class="card-body row p-2">
                <div class="col-12 form-group">
                    <label>Seleccione Piloto</label>
                    <select class="form-control" x-model="pilotoselected">
                        <option value="" selected disabled>-- Seleccione Piloto --</option>
                        <template x-for="piloto in pilotos" :key="piloto.id">
                            <option :value="piloto.id" x-text="piloto.name"></option>
                        </template>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <template x-if="pilotoselected != ''">
        <div class="col-12">
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="btn btn-success float-end" x-on:click="guardar()">
                        Asignar Piloto
                    </div>
                </div>
            </div>
        </div>
    </template>
    @include("livewire.traslados.traslado-asignar-piloto.traslados-traslado-asignar-piloto-alpine")
</div>