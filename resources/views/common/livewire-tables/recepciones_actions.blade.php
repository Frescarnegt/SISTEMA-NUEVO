<span class='text-nowrap control' x-data="deleteMessage()" >
    @if(isset($recepcionUrl) && $fecha_recibido==null)
        <a href="{{ $recepcionUrl }}" class="btn btn-outline-info p-2 mx-1" data-bs-toggle="tooltip" data-bs-placement="top" title="RECIBIR" x-init="$nextTick(() => new bootstrap.Tooltip($el))">
            <i class="fa-solid fa-box-open"></i>
        </a>
    @endif
</span>

    