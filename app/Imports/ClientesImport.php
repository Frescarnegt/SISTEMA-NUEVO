<?php

namespace App\Imports;
use App\Models\Cliente;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ClientesImport implements ToCollection, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function collection(Collection $rows){

        $items = 0;

        foreach($rows as $row){
            if(isset($row['nit']) ){
                if($row['nit'] == 'CF'){
                    $nit_receptor = 'CF';
                    $nombre_receptor = "CONSUMIDOR FINAL";
                }else{
                    $nit_receptor = $row['nit'];
                    $nombre_receptor = null;
                }

                $cliente = Cliente::where('nit', $nit_receptor)->where('name', $row['nombre'] )->first();

                if($cliente == null){
                    try{
                        $cliente = Cliente::create([
                            'nit' => $nit_receptor,
                            'name' => $row['nombre'],
                            'cliente_tipo_id' => null,
                            'name' => $row['nombre'],
                            'email' => $row['email'] ?? null,
                            'nit' => $nit_receptor,
                            'dpi' => $row['dpi'] ?? null,
                            'nombre_a_facturar' => $row['nombre a facturar'] ?? $row['nombre'],
                            'nombre_receptor' => $nombre_receptor ,
                            'limite_credito' => 0,
                            'dias_credito' => 0,
                            'facturas_permitidas' => 0
                        ]);
                
                        $cliente->clienteDirecciones()->create([
                            'nombre' => $row['nombre establecimiento'] ?? $row['nombre'],
                            'departamento' => $row['departamento'],
                            'municipio' => $row['municipio'],
                            'direccion' => $row['direccion'],
                            'principal' => $row['principal'],
                            'lat' => $row['lat'] ?? null,
                            'long' => $row['long'] ?? null,
                            'horarios' => $row['horarios'] ?? null,
                        ]);
                
                        if($row['telefono'] != 'NO'){
                            $cliente->clienteTelefonos()->create([
                                'numero' => $row['telefono'],
                                'principal' => $row['telefono_principal'],
                                'whatsapp' => $row['whatsapp'],
                            ]);
                        }
                    }catch(\Exception $e){
                        info($e->getMessage());
                    }
                }

                $items++;
            }
        }
    }
}
