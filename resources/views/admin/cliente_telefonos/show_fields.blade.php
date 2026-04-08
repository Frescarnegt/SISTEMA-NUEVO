<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $clienteTelefono->cliente->name }}</p>
</div>



<!-- Numero Field -->
<div class="col-sm-3">
    {!! Form::label('numero', 'Numero:') !!}
    <p>{{ $clienteTelefono->numero }}</p>
</div>

<!-- Principal Field -->
<div class="col-sm-3">
    {!! Form::label('principal', 'Principal:') !!}
    <p>{{ $clienteTelefono->principal }}</p>
</div>

<!-- Whatsapp Field -->
<div class="col-sm-3">
    {!! Form::label('whatsapp', 'Whatsapp:') !!}
    <p>{{ $clienteTelefono->whatsapp }}</p>
</div>

