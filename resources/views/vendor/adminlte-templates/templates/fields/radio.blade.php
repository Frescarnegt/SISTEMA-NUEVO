    <label class="form-check">
        @{!! Form::radio('{{ $fieldName }}', "{{ $value }}", null, ['x-model' => 'form.{{ $fieldName }}', 'class' => 'form-check-input']) !!} {{ $label }}
    </label>