<div x-data="realizarPago()" x-init="inicio()" class="">
    
    <div class="card mb-2">
        <div class="card-body">
            <div class="text-center mb-4">
                <h2 class="mb-3">
                    <span x-text="cotizacion.cliente.name"></span><br>
                    Cotización No. <span x-text="cotizacion.id"></span>
                </h2>

                <h5 class="mb-1">
                    TOTAL: <span class="text-primary" x-text="'Q.'+ moneda(cotizacion.total_real)"></span> <br>
                    PAGADO: <span class="text-success" x-text="'Q.'+ moneda(pagado)"></span> <br>
                    PENDIENTE: <span class="text-danger" x-text="'Q.'+ moneda(saldo)"></span>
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
                <div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">NOMBRE BANCO</span>
                        <select class="form-control" x-model="nombre_banco">
                            <option value="">Seleccione un banco</option>
                            <template x-for="banco in bancos_guatemala" :key="banco">
                                <option x-text="banco" :value="banco"></option>
                            </template>
                        </select>
                    </div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">NUMERO CHEQUE</span>
                        <input type="text" class="form-control" x-model="numero_cheque" >
                    </div>
                </div>
            </template>
                
            {{-- Transferencia --}}
            <template x-if="metodo_id == 4">
                <div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">NOMBRE BANCO</span>
                        <select class="form-control" x-model="nombre_banco">
                            <option value="">Seleccione un banco</option>
                            <template x-for="banco in bancos_guatemala" :key="banco">
                                <option x-text="banco" :value="banco"></option>
                            </template>
                        </select>
                    </div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">CONFIRMACION TRANSFERENCIA</span>
                        <input type="text" class="form-control" x-model="confirmacion_transferencia" >
                    </div>
                </div>
            </template>

            {{-- Depositos --}}
            <template x-if="metodo_id == 5">
                <div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">Nombre Banco</span>
                        <select class="form-control" x-model="nombre_banco">
                            <option value="">Seleccione un banco</option>
                            <template x-for="banco in bancos_guatemala" :key="banco">
                                <option x-text="banco" :value="banco"></option>
                            </template>
                        </select>
                    </div>
                    <div class="input-group mb-1">
                        <span class="input-group-text">No. de Deposito</span>
                        <input type="text" class="form-control" x-model="confirmacion_transferencia" >
                    </div>
                </div>
            </template>

            {{-- Retencion --}}
            <template x-if="metodo_id == 6">
                <div class="input-group mb-1">
                    <span class="input-group-text">No. de Retencion</span>
                    <input type="text" class="form-control" x-model="numero_retencion" >
                </div>
            </template>

            
            {{--  efectivo  --}}
            <template x-if="metodo_id != ''">
                <div class="input-group mb-1">
                    <span class="input-group-text">VALOR</span>
                    <input type="text" class="form-control" :class="parseFloat(valor.replace(/,/g, '')) != saldo ? 'border-danger ' : '' " id="valor" x-model="valor" x-mask:dynamic="$money($input, '.', ',', 2)">
                </div>
            </template>

            <template x-if="valor.length > 0 && metodo_id != '' && parseFloat(valor.replace(/,/g, '')) <= parseFloat(saldo + 100) && (metodo_id != 2 || confirmacion_neolink.length > 0) && (metodo_id != 3 || numero_cheque.length > 0) && (metodo_id != 4 || confirmacion_transferencia.length > 0)">
                <div class="d-flex gap-2 align-items-center form-group mb-2">
                    <button class="btn btn-primary" x-on:click="registrarPago()">Registrar Pago</button>
                </div>
            </template>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            {{-- boton de cancelar a la derecha   --}}
            <div class="d-flex justify-content-end">
                <a href="{{ session('ruta_retorno') }}" class="btn btn-danger" >Cancelar</a>
            </div>
        </div>
    </div>

    @include("livewire.pagos.realizar-pago.realizar-pago-alpine")
</div>