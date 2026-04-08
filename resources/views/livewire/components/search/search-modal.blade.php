<!-- Modal -->
<div class="modal fade" id="modal-{{ $model_name }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">{{ __('Create') }} {{ $model_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    @include('admin.'.lcfirst($model_name_snake).'s.fields')
                </div>
            </div>
            <div class="modal-footer" x-data="{ button: true, loader: false }">
                        
                <div class="btn btn-primary float-end" :class="!button ? 'disabled' : '' "  x-on:click="store()" data-bs-dismiss="modal">
                    <span class="px-2">{{ __('Save') }}</span>
                    <i class="fal fa-save"></i>
                </div>
                
                <div class="btn btn-danger float-end me-2" data-bs-dismiss="modal">
                    <span class="px-2">{{ __('Cancel') }}</span>
                    <i class="fal fa-ban"></i>
                </div>
            </div>
        </div>
    </div>
</div>