<?php
 

namespace App\Livewire\DataTables;

use App\Models\LogErrore;
use Laracasts\Flash\Flash;
use App\Models\AgenciaVirtuale;
use App\Models\FacturaElectronica;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Fel\AgenciaVirtualApi;
use App\Models\Cotizacione;
use Rappasoft\LaravelLivewireTables\DataTableComponent;


class FacturaElectronicasTable extends DataTableComponent
{
    //protected $model = FacturaElectronica::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('facturaElectronicas');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('facturaElectronicas',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = FacturaElectronica::query();

        if(session()->get('facturaElectronicas')){
            $this->id = session()->get('facturaElectronicas')['id'];
            $this->relation_name = session()->get('facturaElectronicas')['relation_name'];
            $this->type = session()->get('facturaElectronicas')['type'];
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

        if(session()->get('facturaElectronicas')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query->withTrashed(); 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        try {
            DB::beginTransaction();
            /** @var FacturaElectronica $facturaElectronica */
            $facturaElectronica = FacturaElectronica::find($id);

            if (empty($facturaElectronica)) {
                Flash::error('Factura Electronica not found');

                return redirect(route('facturaElectronicas.index'));
            }

            $eliminarFel = $this->eliminarFel(
                $facturaElectronica->numero_autorizacion,
                $facturaElectronica->nit_receptor,
                'Anulacion de factura electronica por parte del usuario ' . auth()->user()->name
            );

            if($eliminarFel['success']){
                $facturaElectronica->delete();
            }else{
                new \Exception('Error al eliminar la factura electronica: ' . $eliminarFel['message']);
            }
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => FacturaElectronica::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        
        $facturaElectronica->delete();
        
        DB::commit();
        
        Flash::success('Factura Electronica deleted successfully.');
        return redirect(route('facturaElectronicas.index'));
        $this->dispatch('refreshDatatable');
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
                'class' => 'text-white px-1',
                'style' => 'font-size: 0.6rem; text-align: center'
            ];
        });

        $this->setTdAttributes( function($column) {
            return [
                'class' => 'px-1',
                'style' => 'font-size: 0.75rem'
            ];
        });

        $this->setSortDesc('id');
    }

    public function bulkActions(): array
    {
       return [
           'export' => 'Export',
       ];
    }

    //public function export()
    //{
    //    $selected = $this->getSelected();
    
    //    $this->clearSelected();
    //    return Excel::download(new FacturaElectronicaExport($selected), 'facturaElectronicas.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),

            Column::make("Total", "total")
                ->sortable()
                ->searchable(),
                
            Column::make("Nombre Receptor", "nombre_receptor")
                ->sortable()
                ->searchable(),
            Column::make("Nit Receptor", "nit_receptor")
                ->sortable()
                ->searchable(),

            Column::make("Cotizacione", "cotizacione.id")
                ->sortable()
                ->searchable(),
            Column::make("Sede", "sede.name")
                ->sortable()
                ->searchable(),
            // Column::make("User", "user.name")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Xml", "xml")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Numero Autorizacion", "numero_autorizacion")
                ->sortable()
                ->searchable(),
            Column::make("Serie", "serie")
                ->sortable()
                ->searchable(),
            Column::make("Numero", "numero")
                ->sortable()
                ->searchable(),

           
            
            
            // Column::make("Fecha Emision", "fecha_emision")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Fecha Certificacion", "fecha_certificacion")
                ->sortable()
                ->searchable(), 
                
            Column::make("Fecha_anulación", "deleted_at")
                ->format(
                    fn($value, $row, Column $column) => $row->deleted_at ? $row->deleted_at->format('d/m/Y H:i:s') : ''
                )
                ->sortable()
                ->searchable(),


            // Column::make("Numero Acceso", "numero_acceso")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Fase Id", "fase_id")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Uri Verificador Qr", "uri_verificador_qr")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Direccion Receptor", "direccion_receptor")
            //     ->sortable()
            //     ->searchable(),
            // Column::make('VER FEL', 'url_fel')
            //     ->format(
            //         fn($value, $row, Column $column) => '<a href="'.$row->url_fel.'" target="_blank">Ver</a>')
            //     ->html(),
            
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.factura_electronicas_actions', [
                    'url_fel' => 
                    FacturaElectronica::find($row->id) != null ? 
                    FacturaElectronica::find($row->id)->url_fel : 
                    '',
                    'showUrl' => route('facturaElectronicas.show', $row->id),
                    'editUrl' => route('facturaElectronicas.edit', $row->id),
                    'editPermission' => 'facturaElectronicas.edit',
                    'deletePermission' => 'facturaElectronicas.delete',
                    'recordId' => $row->id,
                    'deleted_at' => $row->deleted_at,
                ])
            )
        ];
    }
}
