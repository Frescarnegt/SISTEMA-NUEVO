<!-- {{ $fieldTitle }} Field -->
<div class="form-group col-sm-4 py-2">
@if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', __('models/{{ $config->modelNames->camelPlural }}.fields.{{ $fieldName }}').':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    @{!! Form::select('{{ $fieldName }}', @php echo htmlspecialchars_decode($selectValues) @endphp, null, ['x-model' => 'form.{{ $fieldName }}', 'class' => 'form-control custom-select']) !!}
</div>