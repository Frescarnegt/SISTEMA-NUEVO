@php $ending = '_id';
    $length = strlen($ending);
    $createField = !(substr($fieldName, -$length) === $ending); @endphp
@if($createField)<!-- {{ $fieldTitle }} Field -->
<div class="col-sm-3">
@if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', __('models/{{ $config->modelNames->camelPlural }}.fields.{{ $fieldName }}').':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    <p>@{{ ${!! $config->modelNames->camel !!}->{!! $fieldName !!} }}</p>
</div>@endif