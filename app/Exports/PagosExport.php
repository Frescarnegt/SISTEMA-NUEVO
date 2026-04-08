<?php

namespace App\Exports;

use App\Models\Pago;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Database\Eloquent\Builder;

class PagosExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function map($pago): array
    {
        return [
            $pago->id,
            $pago->cotizacion->id ?? '',
            $pago->created_at->format('d/m/Y H:i'),
            $pago->cliente->name ?? '',
            $pago->valor,
            $pago->pagoTipo->name ?? '',
            $pago->confirmacion_neolink,
            $pago->confirmacion_transferencia,
            $pago->numero_cheque,
            $pago->nombre_banco,
            $pago->numero_retencion,
            $pago->user->name ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Id',
            'Cotizacion',
            'Fecha',
            'Cliente',
            'Valor',
            'Tipo Pago',
            'Neolink',
            'Transferencia',
            'Cheque',
            'Banco',
            'Numero Retencion',
            'Usuario',
        ];
    }
}
