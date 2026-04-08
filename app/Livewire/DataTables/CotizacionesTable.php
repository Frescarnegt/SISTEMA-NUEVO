<?php
 

namespace App\Livewire\DataTables;

use Carbon\Carbon;
use App\Models\User;
use App\Models\LogErrore;
use Laracasts\Flash\Flash;
use App\Fel\AgenciaVirtualApi;
use App\Models\Cotizacione;
use App\Models\AgenciaVirtuale;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;


class CotizacionesTable extends DataTableComponent
{
    //protected $model = Cotizacione::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('cotizaciones');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('cotizaciones',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $user = User::find(auth()->id());
        $sedes = $user->sedes->pluck('sede_id')->toArray();

        $query = Cotizacione::query();

        if(session()->get('cotizaciones')){
            $this->id = session()->get('cotizaciones')['id'];
            $this->relation_name = session()->get('cotizaciones')['relation_name'];
            $this->type = session()->get('cotizaciones')['type'];
        }

        if($this->id != null && $this->relation_name != null){
            if($this->type == 'BelongsToMany'){
                $id = $this->id;
                $query = $query->with($this->relation_name.'s')->whereHas($this->relation_name.'s', function (Builder $query) use ($id){
                    $query->where('id', $id);
                });
            }

            if($this->type == 'HasMany'){
                $query = $query->with($this->relation_name)->where($this->relation_name.'_id', $this->id);
            }
        }

        if(session()->get('cotizaciones')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        if($user->hasRole(['SUPERADMIN','CONTABILIDAD','ADMINISTRATIVO'])){
            return $query->withTrashed(); 
        }else{
            return $query->whereIn('sede_id', $sedes);
        }

    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){

        /** @var Cotizacione $cotizacione */
        $cotizacione = Cotizacione::find($id);

        if (empty($cotizacione)) {
            Flash::error('Cotizacione not found');
            return redirect(route('cotizaciones.index'));
        }

        // if($cotizacione->venta_statu_id > 8){
        //     Flash::error('No se puede editar una cotización que ya ha sido entregada');
        //     return redirect(route('cotizaciones.index'));
        // }

        // if($cotizacione->pagos()->count() > 0){
        //     Flash::error('No se puede eliminar una cotización que ya ha sido pagada');
        //     return redirect(route('cotizaciones.index'));
        // }

        try {
            DB::beginTransaction();

            $cotizacione->cotizacionDetalles()->delete();
            $cotizacione->pagos()->delete();
            $cotizacione->delete();

            if($cotizacione->facturar == "SI" AND $cotizacione->venta_statu_id >= 5 ){
                $factura = $cotizacione->facturaElectronicas()->first();

                if($factura != null){
                    $numeroAutorizacion = $factura->numero_autorizacion ?? null;
                    $nitReceptor = $factura->nit_receptor;
                    $observacion = 'Anulación desde cotización';

                    $fel_respuesta = $this->eliminarFel($numeroAutorizacion,$nitReceptor,$observacion);

                    if($fel_respuesta['success'] == true){
                        $cotizacione->comentarios = $cotizacione->comentarios . ' - ANULACIÓN FEL CORRECTA' ;
                    }else{
                        $cotizacione->comentarios = $cotizacione->comentarios . ' - ANULACIÓN FEL FALLIDA: ' . $fel_respuesta['message'];
                    }
                    
                    $cotizacione->save();
                    $factura->delete();
                }
            }
            
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();


        Flash::success('Cotizacione deleted successfully.');
        return redirect(route('cotizaciones.index'));
        
    }

    public function eliminarFel($numeroAutorizacion,$nitReceptor,$observacion){

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $respuesta = $agencia_virtual->anularDte($numeroAutorizacion, $nitReceptor, $observacion);

        return $respuesta;
    }

    public function configure(): void{
        $this->setPrimaryKey('id');

        $this->setTableAttributes([
            'class' => 'table-bordered table-sm table-hover table-striped',
        ]);

        $this->setTheadAttributes([
            'default' => true,
            'class' => 'bg-primary text-white'
        ]);

        $this->setThAttributes( function($column) {
            return [
                'class' => 'text-white p-1',
                'style' => 'font-size: 0.6rem; text-align: center'
            ];
        });

        $this->setTdAttributes( function($column) {
            return [
                'class' => 'p-1',
                'style' => 'font-size: 0.75rem'
            ];
        });
        
        $this->setSortDesc('id');

    }

    public function bulkActions(): array {
       return [
           'export' => 'Export',
       ];
    }

    //public function export()
    //{
    //    $selected = $this->getSelected();
    
    //    $this->clearSelected();
    //    return Excel::download(new CotizacioneExport($selected), 'cotizaciones.xlsx');
    //}

    public function filters(): array {
        return [
            SelectFilter::make('Estatus')
            ->options([
                '' => 'TODAS',
                '1' => 'CANCELADA',
                '2' => 'PROCESO',
                '3' => 'PRE CONFIRMADA',
                '4' => 'SELECCIONADA',
                '5' => 'CONFIRMADA',
                '6' => 'EN TRANSITO',
                '7' => 'FALTA DE PAGO',
                '8' => 'LISTA PARA ENTREGAR',
                '9' => 'ENTREGADA',
                '10' => 'FINALIZADA',
                'BORRADA' => 'BORRADA',
            ])
            ->filter(function(Builder $builder, string $value) {
                
                if($value == ''){
                    return $builder;
                }

                if($value == 'BORRADA'){
                    return $builder->onlyTrashed();
                }

                return $builder
                ->where('cotizaciones.venta_statu_id', $value)
                ->whereNull('cotizaciones.deleted_at');
            }),

            SelectFilter::make('Sede')
            ->options([
                '' => 'TODAS',
                '1' => 'SEDE CENTRAL',
                '2' => 'SEDE ANTIGUA',
                '3' => 'SEDE CHIQUIMULILLA',
            ])
            ->filter(function(Builder $builder, string $value) {
                
                if($value == ''){
                    return $builder;
                }

                $builder->where('sede_id', $value);
            }),

            // DateRangeFilter::make('Rango de Fecha')
            // // ->setPillsLocale('es')
            // ->setFilterPillValues([0 => 'minDate', 1 => 'maxDate']) // The values that will be displayed for the Min/Max Date Values
            // ->filter(function (Builder $builder, array $dateRange) { // Expects an array.
            //     $builder
            //     ->whereDate('cotizaciones.created_at', '>=', $dateRange['minDate']) // minDate is the start date selected
            //     ->whereDate('cotizaciones.created_at', '<=', $dateRange['maxDate']); // maxDate is the end date selected
            // })
            // ->config([
            //     'max' => today()->format('Y-m-d'),
            //     'locale' => 'es',
            // ]),
            // DateFilter::make('Fecha')
            // ->setFilterDefaultValue(today()->format('Y-m-d'))
            // ,
        ];
    }

    public function columns(): array {
        return [

            Column::make("Id", "id")
            ->sortable()
            ->searchable(),

            Column::make("Fecha", 'created_at')
            ->format( function($value, $column, $row) {
                $valor = Carbon::parse($column->created_at)->format('d/m/Y');
                $valor = $column->created_at == null ? 'Sin Fecha' : $valor;

                return $valor;
            })
            ->sortable()
            ->searchable(),

            Column::make("Entregar el", 'id')
            ->format( function($value, $column, $row) {
                $valor = $column->day_delivery_at == null ? 'Sin Fecha' : Carbon::parse($column->day_delivery_at)->format('d/m/Y');

                return $valor;
            }),

            Column::make("Cliente", "cliente.name")
            ->sortable()
            ->searchable(),

            Column::make("Estatus", "ventaStatu.name")
            ->sortable()
            ->searchable(),

            Column::make("Total", "total_solicitado")
            ->sortable()
            ->searchable(),

            Column::make("Total Real", "total_real")
            ->sortable()
            ->searchable(),

            Column::make("Descuento", "discount")
            ->sortable()
            ->searchable(),

            Column::make("Pagos", 'id')
            ->format( function($value, $column, $row) {
                $valor = number_format($column->pagos->sum('valor'),2);
                return $valor;
            }),

            Column::make("Pendiente", 'id')
            ->format( function($value, $column, $row) {
                $valor = number_format($column->total_real - $column->discount - $column->pagos->sum('valor'),2);
                return $valor;
            }),

            Column::make("Fecha Vencimiento", 'dias_credito')
            ->format( function($value, $column, $row) {


                $fecha = $column->completed_at ?? $column->created_at;
                $valor = Carbon::parse($fecha)->addDays($column->dias_credito)->format('d/m/Y');

                if($column->venta_tipo_id == 2){
                    $valor = "N/A";
                }

                return $valor;
            }),

            Column::make("Facturar", "facturar")
                ->sortable()
                ->searchable(),

            Column::make("DTE", 'id')
            ->format( function($value, $column, $row) {

                $valor = '-';
                if($column->facturar == "SI" AND $column->facturaElectronicas->first() != null){
                    $valor = $column->facturaElectronicas->first()->numero;
                }

                return $valor;
            }),

            Column::make("Fecha DTE", 'id')
            ->format( function($value, $column, $row) {

                $valor = '-';
                if($column->facturar == "SI" AND $column->facturaElectronicas->first() != null){
                    $valor = $column->facturaElectronicas->first()->created_at->format('d/m/Y');
                }

                return $valor;
            }),

            Column::make("Facturas", 'id')
            ->format( function($value, $column, $row) {

                $valor = '';
                if($column->facturar == "SI" ){
                    $valor = $column->facturaElectronicas->count();
                }

                return $valor;
            }),

            Column::make("Entregada el", 'delivered_at')
            ->sortable()
            ->searchable(),

            
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.cotizaciones_actions', [
                    'pdf_comanda' => route('cotizaciones.comanda.pdf', $row->id),
                    'pdf_cotizacion' => route('cotizaciones.cotizacion.pdf', $row->id),
                    'pdf_factura' => route('cotizaciones.factura.pdf', $row->id),
                    'completar' => route('cotizaciones.completar', $row->id),
                    'showUrl' => route('cotizaciones.show', $row->id),
                    'editUrl' => route('cotizaciones.edit', $row->id),
                    'completarPermission' => 'cotizaciones.completar',
                    'editPermission' => 'cotizaciones.edit',
                    'deletePermission' => 'cotizaciones.delete',
                    'recordId' => $row->id,
                    'cotizacion' => Cotizacione::find($row->id),
                ])
            ),


            
        ];
    }
}
