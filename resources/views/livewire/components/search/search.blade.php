<div x-data="search_{{ $unique }}()" x-init="inicio()" class="row">
    <div>
        @if($title != null)
            {{ ucfirst($model_name) }}:
        @endif
        <input type="search" class="form-control" placeholder="Select 1 Item" x-on:click="showOptions" x-model="selected_name" id="{{ $model_name }}_selected_name"  readonly >
        <input type="hidden" x-model="selected.id" readonly name="{{ $name }}" id="{{ $model_name }}_selected.id">
        <div class="position-relative " style="z-index: 1001;" >
            <div class="card px-1 border overflow-auto position-absolute zindex-dropdown w-100" x-show="optionsVisible" style="height:30vh;">
                <div class="card-header p-2 ">
                    <input type="search" name="search" id="search" x-ref="search" class="form-control" placeholder="Click to search" x-on:click.away="hideOptions" x-model="search" autofocus  >
                </div>
                <template x-if="optionsVisible">
                    <div class="card-body p-2">
                        <template x-for="item in filteredData">
                            <div>
                                <div class="my-1 px-2 btn border-none w-100 text-white fw-lighter" style="justify-content: left !important;" x-on:click="selectItem(item); hideOptions()" :class="item.id == selected.id ? 'btn-primary' : 'btn-outline-primary'" >
                                    <span x-text="item.name" ></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="filteredData.length == 0">
                            <div class="my-1 px-2" >
                                <div class="w-100 text-danger">No results found</div>
                                @can($permission.'.create')
                                    <div class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modal-{{ $model_name }}">{{ __('Create') }}</div>
                                @endif                                    
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @include("livewire.components.search.search-alpine")
    <template x-if="optionsVisible">
        @include("livewire.components.search.search-modal")
    </template>
</div>