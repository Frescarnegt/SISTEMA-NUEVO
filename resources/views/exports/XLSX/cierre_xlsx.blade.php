{{-- detalle del cierre --}}
<table class="table table-bordered" style="width: 100%; margin-bottom: 5px; font-size: {{ $font_size }}rem;">
    <tr style="background-color: orangered; color: white;">
        <td style="width: 3%" class="text-center">No.</td>
        <td style="width: 57%" class="text-center">PRODUCTO</td>
        <td style="width: 20%" class="text-center">PESO SOLICITADO</td>
        <td style="width: 20%" class="text-center">PESO REAL</td>
    </tr>
    
    @foreach ($cotizacion->cotizacionDetalles as $item)
        <tr style=" @if($loop->iteration % 2 == 0) background-color: #f2f2f2; @endif ">
            <td  class="text-center">{{ $loop->iteration }}</td>
            <td> <b>{{ $item->producto->corte->name }}</b> - {{ $item->producto->productoPresentacione->name }} - {{ $item->producto->productoEmpaque->name }}</td>
            <td  class="text-center">{{ $item->peso_solicitado }}</td>
            <td  class="text-center"></td>
        </tr>
    @endforeach
</table>