<div class="modal fade mx-0 px-0" id="myModal" >
    <div class="modal-dialog modal-lg modal-simple modal-enable-otp modal-dialog-centered">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h2 class="mb-3">
                        Cotización No. <span x-text="cotizacion_selected.id"></span>
                    </h2>

                    <h5 class="mb-1">
                        TOTAL: <span class="text-primary" x-text="cotizacion_selected.total_real"></span> <br>
                        PAGADO: <span class="text-success" x-text="moneda(cotizacion_selected.pagado)"></span> <br>
                        PENDIENTE: <span class="text-danger" x-text="cotizacion_selected.saldo"></span>
                    </h5>

                    <h4 class="mb-1">
                        Seleccione el valor y el metodo de Pago 
                    </h4>
                </div>

                <div class="d-flex gap-2 align-items-center form-group mb-2">
                    <select name="" id="" x-model="metodo_id" class="form-control">
                        <option value="">Seleccione un metodo de pago</option>
                        <template x-for="metodo in metodos" :key="metodo.id">
                            <option x-text="metodo.name" :value="metodo.id"></option>
                        </template>
                    </select>
                </div>

                {{-- Neolink --}}
                <template x-if="metodo_id == 2">
                    <div class="d-flex gap-2 align-items-center form-group mb-2">

                        <div class="input-group mb-1">
                            <span class="input-group-text">CONFIRMACION NEOLINK</span>
                            <input type="text" class="form-control" x-model="confirmacion_neolink" >
                        </div>

                        
                    </div>
                </template>

                {{-- Cheque --}}
                <template x-if="metodo_id == 3">
                    <div class="input-group mb-1">
                        <span class="input-group-text">NUMERO CHEQUE</span>
                        <input type="text" class="form-control" x-model="numero_cheque" >
                    </div>
                </template>
                    
                {{-- Transferencia --}}
                <template x-if="metodo_id == 4">
                    <div class="input-group mb-1">
                        <span class="input-group-text">CONFIRMACION TRANSFERENCIA</span>
                        <input type="text" class="form-control" x-model="confirmacion_transferencia" >
                    </div>
                </template>
                
                {{--  efectivo  --}}
                <div class="input-group mb-1">
                    <span class="input-group-text">VALOR</span>
                    <input type="text" class="form-control" :class="parseFloat(valor.replace(/,/g, '')) != cotizacion_selected.saldo ? 'border-danger ' : '' " id="valor" x-model="valor" x-mask:dynamic="$money($input, '.', ',', 2)">
                </div>

                <template x-if="valor.length > 0 && metodo_id != '' && parseFloat(valor.replace(/,/g, '')) <= parseFloat(cotizacion_selected.saldo1) && (metodo_id != 2 || confirmacion_neolink.length > 0) && (metodo_id != 3 || numero_cheque.length > 0) && (metodo_id != 4 || confirmacion_transferencia.length > 0)">
                    <div class="d-flex gap-2 align-items-center form-group mb-2">
                        <button class="btn btn-primary" x-on:click="registrarPago()">Registrar Pago</button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
