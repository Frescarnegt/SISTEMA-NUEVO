
<span class='text-nowrap control' x-data="deleteMessage()" >
    @if(isset($completarUrl) && $fecha_completado == null)
        <a href="{{ $completarUrl }}" class="btn btn-outline-danger p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="COMPLETAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-duotone fa-regular fa-steak"></i>
        </a>

        <a href="{{ $pdfUrl }}" target="_blank" class="btn btn-danger p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="COMANDA" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-duotone fa-regular fa-file-pdf"></i>
        </a>
    @endif

    @if(isset($completarUrl) && $fecha_completado != null && $fecha_enviado == null && $user_repartidor_id == null)
        <a href="{{ $repartidorUrl }}" class="btn btn-outline-success p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="ASIGNAR PILOTO" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-duotone fa-regular fa-truck-container"></i>
        </a>
    @endif

    @if(isset($pdfUrl) )
        <a href="{{ $pdfUrl }}" target="_blank" class="btn btn-danger p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="ENVIO" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-duotone fa-regular fa-file-pdf"></i>
        </a>
    @endif

    @if(isset($showUrl))
        <a href="{{ $showUrl }}" class="btn  btn-outline-info p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="VER" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-solid fa-eye"></i>
        </a>
    @endif
    
    @if(isset($editUrl) && $fecha_enviado == null && $user_repartidor_id == null)
        @can($editPermission)
            <a href="{{ $editUrl }}" class="btn btn-warning p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="EDITAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-thin fa-pen-to-square "></i>
            </a>
        @endcan
    @endif
    
    @if(isset($recordId ) && $fecha_enviado == null && $user_repartidor_id == null)
        @can($deletePermission)
            <div class="btn btn-danger p-2 " x-on:click="deleteRecord({{ $recordId }})" onclick="loader(true)" data-bs-toggle="tooltip" data-bs-placement="top" title="BORRAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-thin fa-trash-can"></i>
            </div>
        @endcan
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
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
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
