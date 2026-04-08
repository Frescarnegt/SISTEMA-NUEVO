<div class='col-sm-3'>
    {!! Form::label('menuGroup', 'MenuGroup:') !!}
    <p>{{ $menuItem->menuGroup->name }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $menuItem->name }}</p>
</div>

<!-- Order Field -->
<div class="col-sm-3">
    {!! Form::label('order', 'Order:') !!}
    <p>{{ $menuItem->order }}</p>
</div>

<!-- Description Field -->
<div class="col-sm-3">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $menuItem->description }}</p>
</div>

<!-- Route Field -->
<div class="col-sm-3">
    {!! Form::label('route', 'Route:') !!}
    <p>{{ $menuItem->route }}</p>
</div>

<!-- Icon Field -->
<div class="col-sm-3">
    {!! Form::label('icon', 'Icon:') !!}
    <p>{{ $menuItem->icon }}</p>
</div>

<!-- Url Field -->
<div class="col-sm-3">
    {!! Form::label('url', 'Url:') !!}
    <p>{{ $menuItem->url }}</p>
</div>

