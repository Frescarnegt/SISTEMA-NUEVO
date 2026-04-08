@php $ending = '_id';
    $length = strlen($ending);
    $createField = !(substr($fieldName, -$length) === $ending); @endphp
@if($createField )<!-- {{ $fieldTitle }} Field -->
<div class="form-group col-sm-4 py-2">
@if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', __('models/{{ $config->modelNames->camelPlural }}.fields.{{ $fieldName }}').':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    @{!! Form::number('{{ $fieldName }}', null, ['x-model' => 'form.{{ $fieldName }}',  'class' => 'form-control', 'step' => 'any'@php if(isset($options)) { echo htmlspecialchars_decode($options); } @endphp]) !!}
</div>@endif