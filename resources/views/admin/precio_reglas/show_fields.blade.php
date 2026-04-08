<div class='col-sm-3'>
    {!! Form::label('productoPresentacione', 'ProductoPresentacione:') !!}
    <p>{{ $precioRegla->productoPresentacione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('productoEmpaque', 'ProductoEmpaque:') !!}
    <p>{{ $precioRegla->productoEmpaque->name }}</p>
</div>





<!-- Desde Libras Field -->
<div class="col-sm-3">
    {!! Form::label('desde_libras', 'Desde Libras:') !!}
    <p>{{ $precioRegla->desde_libras }}</p>
</div>

<!-- Hasta Libras Field -->
<div class="col-sm-3">
    {!! Form::label('hasta_libras', 'Hasta Libras:') !!}
    <p>{{ $precioRegla->hasta_libras }}</p>
</div>

<!-- Comentarios Field -->
<div class="col-sm-3">
    {!! Form::label('comentarios', 'Comentarios:') !!}
    <p>{{ $precioRegla->comentarios }}</p>
</div>

