<div class="card">
    <div class="card-header pb-0">
        <h5 class="modal-title" id="modalCenterTitle">Cliente Nuevo</h5>
    </div>
    <div class="card-body">
    
        <div class="row">
            <div class="form-group col-12 py-2">
                <div class="form-check form-check-success mt-3">
                    <input x-model="form.cliente.cf" class="form-check-input" type="checkbox" value="SI" />
                    <label class="form-check-label">CF</label>
                    </div>
            </div>

            <template x-if="!form.cliente.nit_valido && !form.cliente.cf ">
                <div class="col-sm-8 col-12 py-2 row">
                    <div class="form-group col-6 py-2">
                        <input class="form-control" x-model="form.cliente.nit" placeholder="NIT" :readonly="!form.show_nit_button">
                    </div>

                    <template x-if="form.cliente.nit.length > 4">
                        <div class="col-6 py-2">
                            <template x-if="form.show_nit_button">
                                <div class="btn btn-success w-100" x-on:click="validarNuevoNIT()">
                                    Validar NIT
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    
        <template x-if="form.cliente.nit_valido || form.cliente.cf ">
            <div class="row">

                {{-- NIT --}}
                <template x-if="!form.cliente.cf">
                    <div class="form-group col-6">
                        {!! Form::label('NIT', 'NIT:') !!}
                        <input class="form-control" x-model="form.cliente.nit" placeholder="NIT" :readonly="!form.show_nit_button">
                    </div>
                </template>

                {{-- Nombre --}}
                <div class="form-group col-6" :class="form.cliente.cf ? 'col-12' : 'col-6' ">
                    {!! Form::label('Nombre', 'Nombre:') !!}
                    <input class="form-control" x-model="form.cliente.name" placeholder="NIT" :readonly="!form.cliente.cf" >
                </div>
                
                {{-- Departmento --}}
                <div class="form-group col-sm-4 col-12 py-2">
                    {!! Form::label('departamento', 'Departamento:') !!}
                    <select class="form-control" x-model="form.direccion.departamento">
                        <option value="">SELECCIONE UN DEPARATAMENTO</option>
                        <template x-for="d in departamentos">
                            <option x-text="d.name" :selected="form.direccion.departamento == d.name"></option>
                        </template>
                    </select>
                </div>
    
                <!-- Municipio Field -->
                <div class="form-group col-sm-4 col-12 py-2">
                    {!! Form::label('municipios', 'Municipios:') !!}
                    <select class="form-control" x-model="form.direccion.municipio" >
                        <template x-if="form.departamento == ''">
                            <option value="">SELECCIONE UN DEPARTAMENTO</option>
                        </template>
                        <template x-if="form.departamento != ''">
                            <option value="">SELECCIONE UN MUNICIPIO</option>
                        </template>
                        <template x-for="m in items">
                            <option x-text="m" :selected="form.direccion.municipio == m" ></option>
                        </template>
                    </select>
                </div>
    
                <div class="form-group col-sm-4 col-12 py-2">
                    {!! Form::label('Direccion', 'Dirección:') !!}
                    <input class="form-control" x-model="form.direccion.direccion" >
                </div>

                <div class="form-group col-sm-4 col-12 py-2">
                    {!! Form::label('Telefono', 'Telefono:') !!}
                    <input class="form-control" x-model="form.telefono.numero" >
                </div>

                <div class="form-group col-sm-3 py-2">
                    <div class="form-check form-check-success mt-3">
                            <input x-model="form.telefono.whatsapp" class="form-check-input" type="checkbox" value="SI" />
                            <label class="form-check-label">Whatsapp</label>
                          </div>
                    </div>
                </div>

                <div class="form-group col-sm-4 col-12 py-2">
                    {!! Form::label('Correo', 'Correo:') !!}
                    <input class="form-control" x-model="form.cliente.email" >  
                </div>
            </div>
        </template>
    </div>
    
    <div class="card-body">
        <div class="btn btn-primary float-end" :class="!validacion_cliente ? 'disabled' : '' "  x-on:click="crearCliente()" >
            <span class="px-2">Crear Cliente</span>
            <i class="fal fa-save"></i>
        </div>
        
        <div class="btn btn-danger float-end me-2" x-on:click="newClienteCancel()">
            <span class="px-2">Cancelar</span>
            <i class="fal fa-ban"></i>
        </div>
    </div>
    
</div>