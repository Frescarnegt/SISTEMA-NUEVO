<div x-data="clienteCreate()" x-init="inicio()" >
    <div class="card" >
        <div class="card-body">
            <div class="row">
                <div class='form-group col-sm-3 py-2'>
                    {!! Form::label('clienteTipo', 'ClienteTipo:') !!}
                    @livewire('components.search.search',[
                        'model_name' => 'clienteTipo',
                        'column' => 'name',
                        'id_selected' => $cliente['cliente_tipo_id'] ?? null,
                    ])
                </div>
    
                <!-- Name Field -->
                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('name', 'Name:') !!}
                    {!! Form::text('name', null, ['x-model' => 'form.name', 'class' => 'form-control',  'maxlength' => 200]) !!}
                </div>

                <!-- DPI Field -->
                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('dpi', 'DPI:') !!}
                    {!! Form::text('dpi', null, ['x-model' => 'form.dpi',  'class' => 'form-control', 'maxlength' => 15, 'x-mask' => '9999 99999 9999']) !!}
                </div>

                <!-- email Field -->
                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('email', 'email:') !!}
                    {!! Form::text('email', null, ['x-model' => 'form.email', 'class' => 'form-control',  'maxlength' => 200, 'maxlength' => 200]) !!}
                </div>

                <!-- Nit Field -->
                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('nit', 'Nit:') !!}
                    <div class="input-group" >
                        <input type="text" x-model="form.nit" class="form-control"  maxlength="13" maxlength="13" :class="form.nombre_receptor != '' ? 'border-success' : 'border-danger' " name="nit" >
                        <span class="input-group-text cursor-pointer" x-init="$nextTick(() => new bootstrap.Tooltip($el))"  data-bs-toggle="tooltip" data-bs-placement="top" title="VERIFICAR NIT" x-on:click="consultarNombre()" :class="form.nombre_receptor != '' ? 'border-success' : 'border-danger' " >
                            <i class="fa-light fa-user-magnifying-glass"></i>
                        </span>
                    </div>
                </div>

                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('nombre_receptor', 'Nombre NIT:') !!}
                    <input type="text" x-model="form.nombre_receptor" name="nombre_receptor" class="form-control" readonly>
                </div>

                <!-- nombre_a_factuar Field -->
                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('nombre_a_facturar', 'Nombre a Factuar:') !!}
                    {!! Form::text('nombre_a_facturar', null, ['x-model' => 'form.nombre_a_facturar',  'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
                </div>

                <div class="form-group col-sm-3 py-2">
                    {!! Form::label('cargo_adicional', 'Cargo Adicional (%):') !!}
                    {!! Form::number('cargo_adicional', 0, ['x-model' => 'form.cargo_adicional', 'class' => 'form-control', 'step' => '0.01', 'min' => '0']) !!}
                </div>

                <!-- limite de credido Field -->
                @hasanyrole('DEV|SUPERADMIN')
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('limite_credito', 'Limite Credito:') !!}
                        {!! Form::number('limite_credito', 0, ['x-model' => 'form.limite_credito', 'class' => 'form-control',  'maxlength' => 200, 'maxlength' => 200]) !!}
                    </div>

                    <!-- Dias de credido Field -->
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('dias_credito', 'Dias Credito:') !!}
                        {!! Form::number('dias_credito', 0, ['x-model' => 'form.dias_credito', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
                    </div>

                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('Usuario', 'Usuario:') !!}
                        <select class="form-control" x-model="form.user_id" name="user_id">
                            <option value="">Seleccione un Usuario si es empleado sin usuario</option>
                            @foreach (\App\Models\User::get() as $user)
                                <option value="{{ $user->id }}" >{{ $user->name }} {{   $user->id }}</option>
                            @endforeach
                        </select>
                    </div>

                @else

                    @if(isset($cliente))
                        <input type="hidden" x-model="form.limite_credito" name="limite_credito" value="{{ $cliente['limite_credito'] == null ?  0 : $cliente['limite_credito']  }}">
                        <input type="hidden" x-model="form.dias_credito" name="dias_credito" value=" {{ $cliente['dias_credito'] == null ? 0 : $cliente['dias_credito'] }}">
                    @else
                        <input type="hidden" x-model="form.limite_credito" name="limite_credito" value="0">
                        <input type="hidden" x-model="form.dias_credito" name="dias_credito" value="0">
                    @endif
                    
                    <input type="hidden" x-model="form.user.id" name="user_id" value="{{ $cliente['user_id'] ?? auth()->user()->id }}">
                @endhasanyrole

                <!-- Facturas Permitidas Field -->
                {{-- <div class="form-group col-sm-3 py-2">
                    {!! Form::label('facturas_permitidas', 'Facturas Permitidas:') !!}
                    {!! Form::number('facturas_permitidas', null, ['x-model' => 'form.facturas_permitidas', 'class' => 'form-control', 'required', 'maxlength' => 200, 'maxlength' => 200]) !!}
                </div> --}}
            </div>
        </div>
    </div>
    
    <div class="card my-2" >
        <template x-for="(direccion, index) in items">
            <div class="card-body border rounded">
                <div class="row">
                    <!-- Departamento Field -->
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('nombre', 'Nombre:') !!}
                        <input type="text" x-model="direccion.nombre" :name="'direccion['+index+'][nombre]'" class="form-control"  maxlength="100" maxlength="100" >
                        
                    </div>
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('departamento', 'Departamento:') !!}
                        <select class="form-control" x-model="direccion.departamento" :name="'direccion['+index+'][departamento]'">
                            <option value="">SELECCIONE UN DEPARATAMENTO</option>
                            <template x-for="d in departamentos">
                                <option x-text="d.name" :selected="direccion.departamento == d.name" ></option>
                            </template>
                        </select>
                    </div>
                    
                    <!-- Municipio Field -->
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('municipios', 'Municipios:') !!}
                        <select class="form-control" x-model="direccion.municipio" :name="'direccion['+index+'][municipio]'">
                            <template x-if="direccion.departamento == ''">
                                <option value="">SELECCIONE UN DEPARTAMENTO</option>
                            </template>
                            <template x-if="direccion.departamento != ''">
                                <option value="">SELECCIONE UN MUNICIPIO</option>
                            </template>
                            <template x-for="m in direccion.municipios">
                                <option x-text="m" :selected="direccion.municipio == m" ></option>
                            </template>
                        </select>
                    </div>
                    
                    <!-- Direccion Field -->
                    <div class="form-group col-sm-3 py-2">
                        {!! Form::label('direccion', 'Direccion:') !!}

                        <input type="text" x-model="direccion.direccion" :name="'direccion['+index+'][direccion]'" class="form-control"  maxlength="100" maxlength="100" >
                        <input type="hidden" :value="direccion.id" :name="'direccion['+index+'][id]'">
                    </div>
                    
                    <!-- Principal Field -->
                    <div class="form-group col-sm-2 py-2">
                        <div class="form-check mt-3">
                            <input name="direccion-principal" class="form-check-input" type="radio" :id="'direccion-'+index" name="principal"  :checked="direccion.principal" :value="index"  />
                            <label class="form-check-label" for="direccion-1">
                                Principal
                            </label>
                        </div>
                    </div>
                    
                    <!-- Lat Field -->
                    <div class="form-group col-sm-2 py-2">
                        {!! Form::label('lat', 'Lat:') !!}
                        <input type="number" x-model="direccion.lat" :name="'direccion['+index+'][lat]'" class="form-control"  step="any" >
                    </div>
                    
                    <!-- Long Field -->
                    <div class="form-group col-sm-2 py-2">
                        {!! Form::label('long', 'Long:') !!}
                        <input type="number" x-model="direccion.long" :name="'direccion['+index+'][long]'" class="form-control"  step="any" >
                    </div>

                    <!-- Long Field -->
                    <div class="form-group col-sm-3 py-2 ">
                        <template x-if="cliente == null">
                            <div class="btn btn-danger mt-3" x-on:click="eliminarDireccion(index)">
                                Quitar
                            </div>
                        </template>
                        <template x-if="cliente != null ">
                            <div class="btn btn-danger mt-3" x-on:click="eliminarDireccion(index)">
                                Eliminar
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="btn btn-info float-end" x-on:click="nuevaDireccion">
                        Nueva dirección
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card my-2" >
        <template x-for="(telefono, index) in telefonos">
            <div class="card-body border rounded">
                <div class="row">
                    <!-- Nombre Field -->
                    <div class="form-group col-sm-4 py-2">
                        {!! Form::label('numero', 'Numero:') !!}
                        <input type="text" x-model="telefono.numero" :name="'telefono['+index+'][numero]'" class="form-control"  maxlength="12" maxlength="12" >
                        <input type="hidden" :value="telefono.id" :name="'telefono['+index+'][id]'">
                    </div>
        
                    <!-- Principal Field -->
                    <div class="form-group col-sm-3 py-2">
                        <div class="form-check mt-3">
                            <input name="telefono-principal" class="form-check-input" type="radio"  :checked="telefono.principal" :value="index"  :id="'telefono-'+index" />
                            <label class="form-check-label" for="telefono-1">
                                Principal
                            </label>
                        </div>
                    </div>

                    <!-- whatsapp Field -->
                    <div class="form-group col-sm-3 py-2">
                        <div class="form-check form-check-success mt-3">
                                <input :name="'telefono['+index+'][whatsapp]'" class="form-check-input" type="checkbox" :checked="telefono.whatsapp" value="SI" />
                                <label class="form-check-label">Whatsapp</label>
                              </div>
                        </div>
                    </div>

                    <div class="form-group col-sm-3 py-2">
                        <template x-if="cliente == null">
                            <div class="btn btn-danger" x-on:click="eliminarTelefono(index)">
                                Quitar
                            </div>
                        </template>
                        <template x-if="cliente != null ">
                            <div class="btn btn-danger" x-on:click="eliminarTelefono(index)">
                                Eliminar
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>

        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="btn btn-info float-end" x-on:click="nuevoTelefono">
                        Nuevo Telefono
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @include("livewire.clientes.cliente-create.cliente-create-alpine")
</div>
