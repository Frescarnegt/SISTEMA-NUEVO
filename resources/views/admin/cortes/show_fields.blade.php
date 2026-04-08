<div class='col-sm-3'>
    {!! Form::label('corteCategoria', 'CorteCategoria:') !!}
    <p>{{ $corte->corteCategoria->name }}</p>
</div>



<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $corte->name }}</p>
</div>

<!-- Description Field -->
<div class="col-sm-3">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $corte->description }}</p>
</div>

