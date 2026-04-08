<span class='text-nowrap control d-flex justify-content-center align-items-center' x-data="deleteMessage()" >

    @if($deleted_at == null)

        <a href="{{ $url_fel }}" class="btn btn-info p-2 me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="FEL" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-solid fa-eye"></i>
        </a>
    @endif
    {{-- @if(isset($showUrl))
        <a href="{{ $showUrl }}" class="btn  btn-outline-info p-2 me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="VER" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-solid fa-eye"></i>
        </a>
    @endif

    @if(isset($editUrl))
        @can($editPermission)
            <a href="{{ $editUrl }}" class="btn btn-warning p-2 me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="EDITAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-thin fa-pen-to-square "></i>
            </a>
        @endcan
    @endif --}}

        @if($deleted_at == null)
            @if(isset($recordId))
                @can($deletePermission)
                    <div class="btn btn-danger p-2 " x-on:click="deleteRecord({{ $recordId }})" onclick="loader(true)" data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                        <i class="fa-thin fa-trash-can"></i>
                    </div>
                @endcan
            @endif
        @endif
</span>

<script>
    function deleteMessage(){
        return {
            deleteRecord(id){
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Esta seguro?',
                    text: "¡Esta acción no es reversible!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Si, Borrar!',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Cancelar',
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.deleteRecord(id);
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },
        }
    }
</script>