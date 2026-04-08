@extends('layouts.admin') 

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detalles del Traslado #{{ $traslado->id }}</h4>
                    <div class="card-header-right">
                        <a href="{{ route('sedeTraslados.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Traslados
                        </a>
                        <a href="{{ route('traslados.nuevo') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nuevo Traslado
                        </a>
                    </div>
                </div>
                <div class="card-body">

                    {{-- Información general del traslado --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6><i class="fas fa-info-circle"></i> Información del Traslado</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>ID:</strong> {{ $traslado->id }}</p>
                                    <p><strong>Fecha:</strong> {{ $traslado->fecha }}</p>
                                    <p><strong>Estado:</strong>
                                        <span class="badge
                                            @if($traslado->status === 'En Sede Envia') badge-warning
                                            @elseif($traslado->status === 'En Transito') badge-info
                                            @elseif($traslado->status === 'Entregada') badge-success
                                            @else badge-secondary
                                            @endif">
                                            {{ $traslado->status }}
                                        </span>
                                    </p>
                                    <p><strong>Usuario que envía:</strong> {{ $traslado->userEnvia->name }}</p>
                                    @if($traslado->user_recibe_id)
                                        <p><strong>Usuario que recibe:</strong> {{ $traslado->userRecibe->name }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6><i class="fas fa-map-marker-alt"></i> Sedes</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Sede que envía:</strong> {{ $traslado->sedeEnvia->name }}</p>
                                    <p><strong>Sede que recibe:</strong> {{ $traslado->sedeRecibe->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Comentarios --}}
                    @if($traslado->comentario_envia)
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6><i class="fas fa-comments"></i> Comentarios del Envío</h6>
                                    </div>
                                    <div class="card-body">
                                        <p>{{ $traslado->comentario_envia }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Productos del traslado --}}
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6><i class="fas fa-box"></i> Productos del Traslado</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Tipo de Ingreso</th>
                                                    <th>Peso</th>
                                                    <th>Código de Barras</th>
                                                    <th>Comentario</th>
                                                    <th>Estado de Recepción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($traslado->sedeEnvioDetalles as $detalle)
                                                    <tr>
                                                        <td>{{ $detalle->producto->name ?? 'Producto ' . $detalle->producto_id }}</td>
                                                        <td>
                                                            <span class="badge
                                                                @if($detalle->tipo_ingreso === 'MANUAL') badge-primary
                                                                @else badge-success
                                                                @endif">
                                                                {{ $detalle->tipo_ingreso === 'MANUAL' ? 'Manual' : 'Código de Barras' }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $detalle->peso }} kg</td>
                                                        <td>{{ $detalle->codigo_barra ?? '-' }}</td>
                                                        <td>{{ $detalle->comentario ?? '-' }}</td>
                                                        <td>
                                                            @if($detalle->recibido)
                                                                <span class="badge badge-success">
                                                                    <i class="fas fa-check"></i> Recibido
                                                                </span>
                                                            @else
                                                                <span class="badge badge-warning">
                                                                    <i class="fas fa-clock"></i> Pendiente
                                                                </span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen --}}
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card border-secondary">
                                <div class="card-header bg-secondary text-white">
                                    <h6><i class="fas fa-chart-bar"></i> Resumen</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Total productos:</strong> {{ $traslado->sedeEnvioDetalles->count() }}</p>
                                    <p><strong>Peso total:</strong>
                                        {{ $traslado->sedeEnvioDetalles->sum('peso') }} kg
                                    </p>
                                    <p><strong>Productos recibidos:</strong>
                                        {{ $traslado->sedeEnvioDetalles->whereNotNull('recibido')->count() }} / {{ $traslado->sedeEnvioDetalles->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-white">
                                    <h6><i class="fas fa-tasks"></i> Acciones</h6>
                                </div>
                                <div class="card-body">
                                    @can('sedeTraslados.edit')
                                        @if($traslado->status !== 'Entregada')
                                            <a href="{{ route('sedeTraslados.edit', $traslado->id) }}" class="btn btn-primary btn-block">
                                                <i class="fas fa-edit"></i> Editar Traslado
                                            </a>
                                        @endif
                                    @endcan

                                    @if($traslado->status === 'En Sede Envia')
                                        <button class="btn btn-success btn-block" onclick="enviarTraslado()">
                                            <i class="fas fa-truck"></i> Marcar como Enviado
                                        </button>
                                    @endif

                                    @if($traslado->status === 'En Transito')
                                        <button class="btn btn-info btn-block" onclick="recibirTraslado()">
                                            <i class="fas fa-check"></i> Confirmar Recepción
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function enviarTraslado() {
    if (confirm('¿Está seguro de marcar este traslado como enviado?')) {
        // Aquí iría la lógica para cambiar el estado a "En Transito"
        alert('Funcionalidad pendiente de implementar');
    }
}

function recibirTraslado() {
    if (confirm('¿Está seguro de confirmar la recepción de todos los productos?')) {
        // Aquí iría la lógica para cambiar el estado a "Entregada"
        alert('Funcionalidad pendiente de implementar');
    }
}
</script>
@endsection