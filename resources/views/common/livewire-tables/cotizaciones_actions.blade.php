@if($cotizacion != null)
    <span class='text-nowrap control' x-data="deleteMessage()" >

        @livewire('cotizaciones.cotizacion-duplicar.coticacion-duplicar', ['cotizacion_id' => $cotizacion->id], key($cotizacion->id))

        @can($completarPermission)
            @if($cotizacion->venta_statu_id == 3)
                <a href="{{ $completar }}" target="_blank" class="btn btn-outline-danger p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="COMPLETAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                    <i class="fa-duotone fa-thin fa-steak"></i>
                </a>
            @endif
        @endcan

        @if ($cotizacion->venta_statu_id <= 6)
            <a href="{{ $pdf_comanda }}" target="_blank" class="btn btn-outline-danger p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF COMANDA" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-light fa-file-pdf"></i>
            </a>

            <a href="{{ $pdf_cotizacion }}" target="_blank" class="btn btn-outline-success p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="PDF COTIZACIÓN" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-light fa-file-pdf"></i>
            </a>
        @endif

        @if(isset($showUrl))
            <a href="{{ $showUrl }}" class="btn  btn-outline-info p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="VER" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                <i class="fa-solid fa-eye"></i>
            </a>
        @endif

        @if ($cotizacion->venta_statu_id <= 8)
            @if(isset($editUrl))
                @can($editPermission)
                    <a href="{{ $editUrl }}" class="btn btn-warning p-2 me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="EDITAR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
                        <i class="fa-thin fa-pen-to-square "></i>
                    </a>
                @endcan
            @endif
        @endif


        @if(isset($recordId))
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

@else
    <span class="alert alert-danger ">
        <span class="text-white">
            BORRADA
        </span>
    </span>
@endif