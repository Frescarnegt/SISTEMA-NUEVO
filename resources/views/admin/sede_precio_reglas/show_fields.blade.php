<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $sedePrecioRegla->sede->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('precioRegla', 'PrecioRegla:') !!}
    <p>{{ $sedePrecioRegla->precioRegla->name }}</p>
</div>





<!-- Desde Libras Field -->
<div class="col-sm-3">
    {!! Form::label('desde_libras', 'Desde Libras:') !!}
    <p>{{ $sedePrecioRegla->desde_libras }}</p>
</div>

<!-- Hasta Libras Field -->
<div class="col-sm-3">
    {!! Form::label('hasta_libras', 'Hasta Libras:') !!}
    <p>{{ $sedePrecioRegla->hasta_libras }}</p>
</div>

