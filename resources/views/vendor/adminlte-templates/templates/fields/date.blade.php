<!-- {{ $fieldTitle }} Field -->
<div class="form-group col-sm-4 py-2">
@if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', __('models/{{ $config->modelNames->camelPlural }}.fields.{{ $fieldName }}').':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    @{!! Form::date('{{ $fieldName }}', ${{ $config->modelNames->camel }}->{{ $fieldName }} ?? today(), ['x-model' => 'form.{{ $fieldName }}', 'class' => 'form-control','id'=>'{{ $fieldName }}']) !!}
</div>