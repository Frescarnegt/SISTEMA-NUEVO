<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $facturaElectronica->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $facturaElectronica->sede->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $facturaElectronica->cotizacione->name }}</p>
</div>







<!-- Xml Field -->
<div class="col-sm-3">
    {!! Form::label('xml', 'Xml:') !!}
    <p>{{ $facturaElectronica->xml }}</p>
</div>

<!-- Numero Autorizacion Field -->
<div class="col-sm-3">
    {!! Form::label('numero_autorizacion', 'Numero Autorizacion:') !!}
    <p>{{ $facturaElectronica->numero_autorizacion }}</p>
</div>

<!-- Serie Field -->
<div class="col-sm-3">
    {!! Form::label('serie', 'Serie:') !!}
    <p>{{ $facturaElectronica->serie }}</p>
</div>

<!-- Numero Field -->
<div class="col-sm-3">
    {!! Form::label('numero', 'Numero:') !!}
    <p>{{ $facturaElectronica->numero }}</p>
</div>

<!-- Nit Receptor Field -->
<div class="col-sm-3">
    {!! Form::label('nit_receptor', 'Nit Receptor:') !!}
    <p>{{ $facturaElectronica->nit_receptor }}</p>
</div>

<!-- Nombre Receptor Field -->
<div class="col-sm-3">
    {!! Form::label('nombre_receptor', 'Nombre Receptor:') !!}
    <p>{{ $facturaElectronica->nombre_receptor }}</p>
</div>

<!-- Fecha Emision Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_emision', 'Fecha Emision:') !!}
    <p>{{ $facturaElectronica->fecha_emision }}</p>
</div>

<!-- Fecha Certificacion Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_certificacion', 'Fecha Certificacion:') !!}
    <p>{{ $facturaElectronica->fecha_certificacion }}</p>
</div>

<!-- Numero Acceso Field -->
<div class="col-sm-3">
    {!! Form::label('numero_acceso', 'Numero Acceso:') !!}
    <p>{{ $facturaElectronica->numero_acceso }}</p>
</div>



<!-- Uri Verificador Qr Field -->
<div class="col-sm-3">
    {!! Form::label('uri_verificador_qr', 'Uri Verificador Qr:') !!}
    <p>{{ $facturaElectronica->uri_verificador_qr }}</p>
</div>

<!-- Direccion Receptor Field -->
<div class="col-sm-3">
    {!! Form::label('direccion_receptor', 'Direccion Receptor:') !!}
    <p>{{ $facturaElectronica->direccion_receptor }}</p>
</div>

<!-- Url Fel Field -->
<div class="col-sm-3">
    {!! Form::label('url_fel', 'Url Fel:') !!}
    <p>{{ $facturaElectronica->url_fel }}</p>
</div>

<!-- Total Field -->
<div class="col-sm-3">
    {!! Form::label('total', 'Total:') !!}
    <p>{{ $facturaElectronica->total }}</p>
</div>

