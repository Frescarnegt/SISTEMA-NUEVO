<div class='col-sm-3'>
    {!! Form::label('productoPresentacione', 'ProductoPresentacione:') !!}
    <p>{{ $productoEmpaque->productoPresentacione->name }}</p>
</div>



<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $productoEmpaque->name }}</p>
</div>

<!-- Abreviatura Field -->
<div class="col-sm-3">
    {!! Form::label('abreviatura', 'Abreviatura:') !!}
    <p>{{ $productoEmpaque->abreviatura }}</p>
</div>

