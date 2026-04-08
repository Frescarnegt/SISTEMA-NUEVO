

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $facturaElectronica->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $facturaElectronica->sede->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cotizacione',
        'column' => 'name',
        'id_selected' => $facturaElectronica->cotizacione->id ?? null,
    ])
</div>





<!-- Xml Field -->
<div class="form-group col-sm-12 col-lg-12 py-2">
    {!! Form::label('xml', 'Xml:') !!}
    {!! Form::textarea('xml', null, ['x-model' => 'form.xml', 'class' => 'form-control']) !!}
</div>

<!-- Numero Autorizacion Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('numero_autorizacion', 'Numero Autorizacion:') !!}
    {!! Form::text('numero_autorizacion', null, ['x-model' => 'form.numero_autorizacion', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Serie Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('serie', 'Serie:') !!}
    {!! Form::text('serie', null, ['x-model' => 'form.serie', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Numero Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('numero', 'Numero:') !!}
    {!! Form::text('numero', null, ['x-model' => 'form.numero', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Nit Receptor Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('nit_receptor', 'Nit Receptor:') !!}
    {!! Form::text('nit_receptor', null, ['x-model' => 'form.nit_receptor', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Nombre Receptor Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('nombre_receptor', 'Nombre Receptor:') !!}
    {!! Form::text('nombre_receptor', null, ['x-model' => 'form.nombre_receptor', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Fecha Emision Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_emision', 'Fecha Emision:') !!}
    {!! Form::text('fecha_emision', null, ['x-model' => 'form.fecha_emision', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Fecha Certificacion Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_certificacion', 'Fecha Certificacion:') !!}
    {!! Form::text('fecha_certificacion', null, ['x-model' => 'form.fecha_certificacion', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Numero Acceso Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('numero_acceso', 'Numero Acceso:') !!}
    {!! Form::text('numero_acceso', null, ['x-model' => 'form.numero_acceso', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Fase Id Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fase_id', 'Fase Id:') !!}
    {!! Form::text('fase_id', null, ['x-model' => 'form.fase_id', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Uri Verificador Qr Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('uri_verificador_qr', 'Uri Verificador Qr:') !!}
    {!! Form::text('uri_verificador_qr', null, ['x-model' => 'form.uri_verificador_qr', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Direccion Receptor Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('direccion_receptor', 'Direccion Receptor:') !!}
    {!! Form::text('direccion_receptor', null, ['x-model' => 'form.direccion_receptor', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Url Fel Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('url_fel', 'Url Fel:') !!}
    {!! Form::text('url_fel', null, ['x-model' => 'form.url_fel', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Total Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('total', 'Total:') !!}
    {!! Form::number('total', null, ['x-model' => 'form.total',  'class' => 'form-control', 'step' => 'any']) !!}
</div>