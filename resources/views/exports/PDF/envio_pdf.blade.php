<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envío No. {{ $cotizacion->id }}</title>
    @include('exports.PDF.styles')
</head>
<body>
    
    {{-- logo y titulo --}}
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 20%;" >
                <div class="navbar-brand">
                    <img src="{{ asset('assets/img/logo_frescarne.png') }}" alt="Logo Frescarne" >
                </div>
            </td>
            <td style="width: 80%;">
                <h2 class="text-center" style="font-size: 20px; font-weight: bold;">
                    @if($cotizacion->facturar == 'SI')
                        @if($cotizacion->dias_credito > 0)
                            FACTURA CAMBIARIA No. {{ $cotizacion->id }}
                        @else
                            FACTURA No. {{ $cotizacion->id }}
                        @endif
                    @else
                        @if($cotizacion->despacho_en_local == 'SI')
                            RECIBO No. {{ $cotizacion->id }}
                        @else
                            ENVÍO No. {{ $cotizacion->id }}
                        @endif
                    @endif
                </h2>
                @if($cotizacion->facturar == 'SI' && $cotizacion->dias_credito > 0)
                    <p class="text-center" style="font-size: 12px;">(TITULO DE CREDITO)</p>
                @endif
            </td>
        </tr>
    </table>
    
    {{-- datos del cliente --}}
    <table style="width: 100%; margin-bottom: 20px; font-size: 12px;">
        <tr>
            <td style="width: 20%; font-weight: bold;">
                CLIENTE:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->cliente->name }}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                TELEFONO:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->cliente->clienteTelefonos()->where('principal', 1)->first()->numero  ?? 'SIN NUMERO'}}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                FECHA IMPRESION:
            </td>
            <td style="width: 80%">
                {{ Carbon\Carbon::now()->format('d/m/Y H:i')}}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                DIRECCIÓN ENTREGA:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->direccion_entrega }}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                FECHA ENTREGA:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->day_delivery }}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                HORA ENTREGA:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->hour_delivery }}
            </td>
        </tr>
        <tr>
            <td style="width: 20%; font-weight: bold;">
                FORMA DE PAGO:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->forma_pago }} @if($cotizacion->dias_credito > 0) ({{ $cotizacion->dias_credito }} Días) @endif
            </td>
        </tr>

        @if($cotizacion->facturar == 'SI')

            @if($cotizacion->facturaElectronicas()->first() != null)
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        FACTURAR A: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->cliente->nombre_a_facturar }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        NIT: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->cliente->nit }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        SERIE: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->facturaElectronicas()->first()->serie ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        NUMERO: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->facturaElectronicas()->first()->numero ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        AUTORIZACIÓN: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->facturaElectronicas()->first()->numero_autorizacion ?? '' }}
                    </td>
                </tr>

                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        Fecha Factura: 
                    </td>
                    <td style="width: 80%">
                        {{ $cotizacion->invoiced_at != null ? $cotizacion->invoiced_at->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @else
                <tr>
                    <td style="width: 20%; font-weight: bold;">
                        FACTURA:
                    </td>
                    <td style="width: 80%; color: red;">
                        <b>PENDIENTE DE EMISIÓN</b>
                    </td>
                </tr>
            @endif
        @endif

    </table>

    {{-- detalle de la comanda --}}
    <table class="table table-bordered" style="width: 100%; margin-bottom: 20px; font-size: 11px;">
        <thead>
            <tr style="background-color: rgb(132,183,3); color: white;">
                <th style="width: 3%" class="text-center">No.</th>
                <th style="width: 5%" class="text-center">COD</th>
                <th style="width: 30%" class="text-center">Descripción</th>
                <th style="width: 10%" class="text-center">Presentación</th>
                <th style="width: 10%" class="text-center">Lbs Estimadas</th>
                <th style="width: 10%" class="text-center">Lbs Reales</th>
                <th style="width: 10%" class="text-center">Precio / Lb.</th>
                <th style="width: 12%" class="text-center">TOTAL</th>
            </tr>
        </thead>
        <tbody>
        @php
            $total_real = 0;
            $total_estimado = 0;
        @endphp

        @foreach ($cotizacion->cotizacionDetalles as $item)
            @php
                 if(config('services.contizacion_manual') == 'NO'){
                    $peso_real = $item->cotizacionDetalleProducciones->sum('peso');
                 }else{
                    $peso_real = $item->peso_real;
                 }
                 
                 $subtotal = $item->precio * ($peso_real == 0 ? $item->peso_solicitado : $peso_real);
                 $total_real += $subtotal;
                 $total_estimado += $item->precio * $item->peso_solicitado;
            @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ str_pad($item->producto->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $item->producto->corte->name }}</td>
                <td class="text-center">{{ $item->producto->productoPresentacione->abreviatura }}-{{ $item->producto->productoEmpaque->abreviatura }}</td>
                <td class="text-right">{{ number_format($item->peso_solicitado, 2) }}</td>
                <td class="text-right">{{ number_format($peso_real, 2) }}</td>
                <td class="text-right">{{ number_format($item->precio, 2) }}</td>
                <td class="text-right"><b>{{ number_format($subtotal, 2) }}</b></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2;">
                <th colspan="7" class="text-right">TOTAL PRODUCTOS</th>
                <th class="text-right">Q. {{ number_format($total_real, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    {{-- detalle Adicionales --}}
    @php
        $total_adicionales = 0;
    @endphp

    @if($cotizacion->cotizacionAdicionalDetalles->count() > 0)
        <h5 style="margin-bottom: 5px;">Adicionales</h5>
        <table class="table table-bordered" style="width: 100%; margin-bottom: 20px; font-size: 11px;">
            <tr style="background-color: rgb(132,183,3); color: white;">
                <th style="width: 3%" class="text-center">No.</th>
                <th style="width: 5%" class="text-center">COD</th>
                <th style="width: 40%" class="text-center">Descripción</th>
                <th style="width: 10%" class="text-center">Cantidad</th>
                <th style="width: 10%" class="text-center">Precio</th>
                <th style="width: 12%" class="text-center">TOTAL</th>
            </tr>

            @foreach ($cotizacion->cotizacionAdicionalDetalles as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ str_pad($item->adicionalProducto->id, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $item->adicionalProducto->name }}</td>
                    <td class="text-center">{{ $item->cantidad }}</td>
                    <td class="text-right">{{ number_format($item->precio, 2) }}</td>
                    <td class="text-right"><b>{{ number_format($item->precio * $item->cantidad, 2) }}</b></td>
                </tr>

                @php
                    $total_adicionales += $item->precio * $item->cantidad;
                @endphp
            @endforeach
            
            <tr style="background-color: #f2f2f2;">
                <th colspan="5" class="text-right">TOTAL ADICIONALES</th>
                <th class="text-right">Q. {{ number_format($total_adicionales, 2) }}</th>
            </tr>
        </table>
    @endif

    <div style="background-color: #e9ecef; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
        <h2 class="text-right" style="margin: 0; color: #333;">
            TOTAL A PAGAR: Q. {{ number_format($total_real + $total_adicionales, 2) }}
        </h2>
    </div>

    @if($cotizacion->comentarios)
    <div class="comments" style="margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
        <label style="font-weight: bold;">COMENTARIOS:</label>
        <p style="margin: 0;">{{ $cotizacion->comentarios }}</p>
    </div>
    @endif

    {{-- Factura Cambiaria Legal Text --}}
    @if($cotizacion->facturar == 'SI' && $cotizacion->dias_credito > 0)
    @php
        $fecha_vencimiento = $cotizacion->invoiced_at != null ? $cotizacion->invoiced_at->addDays($cotizacion->dias_credito)->format('d/m/Y') : $cotizacion->created_at->addDays($cotizacion->dias_credito)->format('d/m/Y');
        $total_final = $total_real + $total_adicionales;
    @endphp
    <div style="margin-top: 10px; font-size: 8px; border: 1px solid #000; font-family: Arial, sans-serif;">
        <div style="background-color: #dbe4e6; text-align: center; font-weight: bold; border-bottom: 1px solid #000; padding: 2px;">
            COMPLEMENTO FACTURA CAMBIARIA
        </div>
        <table style="width: 100%; border-bottom: 1px solid #000; font-size: 9px;">
            <tr>
                <td style="width: 33%; text-align: center; border-right: 1px solid #000; padding: 2px;">NÚMERO DE ABONO: 1</td>
                <td style="width: 33%; text-align: center; border-right: 1px solid #000; padding: 2px;">FECHA DE VENCIMIENTO: {{ $fecha_vencimiento }}</td>
                <td style="width: 33%; text-align: center; padding: 2px;">MONTO DE ABONO: {{ number_format($total_final, 2) }}</td>
            </tr>
        </table>
        <table style="width: 100%; border-bottom: 1px solid #000; font-size: 9px;">
            <tr>
                <td style="width: 66.66%; padding: 5px; border-right: 1px solid #000; vertical-align: top; text-align: justify;">
                    <div style="margin-bottom: 2px;">a) AL CANCELAR ESTA FACTURA SÍRVASE EXIGIR SU RECIBO COMO ÚNICO COMPROBANTE DE PAGO.</div>
                    <div style="margin-bottom: 2px;">b) POR CADA CHEQUE RECHAZADO SE COBRARÁ Q. 125.00.</div>
                    <div style="margin-bottom: 2px;">c) ESTA FACTURA ES EXIGIBLE A SU VENCIMIENTO Y CAUSA INTERÉS DE MORA AL 3% MENSUAL.</div>
                    <div style="margin-bottom: 2px;">d) EL COMPRADOR DA COMO CORRECTO EL VALOR TOTAL DE ESTA FACTURA CAMBIARIA LIBRE DE PROTESTO Y SE COMPROMETE A CANCELAR AL VENCIMIENTO AL VENDEDOR O A TRAVÉS DE UNA ENTIDAD BANCARIA QUE ESTE NOMBRE, EN CASO DE INCUMPLIMIENTO EL COMPRADOR RENUNCIA AL FUERO DE SU DOMICILIO Y SE SOMETE A LOS TRIBUNALES DEL DEPARTAMENTO DE GUATEMALA, SEÑALANDO PARA RECIBIR NOTIFICACIONES, CITACIONES O EMPLAZAMIENTO LA DIRECCIÓN ACTUAL DE SU NEGOCIO, SALVO AVISO DE CAMBIO QUE DIERE POR ESCRITO.</div>
                    <div style="margin-bottom: 2px;">e) LA FIRMA DE CUALQUIER FIADOR O DEPENDIENTE DEL COMPRADOR AL ACEPTAR ESTA FACTURA CAMBIARIA OBLIGA A ESTE A CUMPLIR CON TODAS LAS CONDICIONES ESTIPULADAS EN LA MISMA.</div>
                    <div>f) FAVOR EMITIR CHEQUES A NOMBRE DE GRUPO DIET & GESU, SOCIEDAD ANONIMA, ESTA FACTURA NO PERCIBIRÁ INTERESES EN LOS PRIMEROS <u>&nbsp;&nbsp;{{ $cotizacion->dias_credito }}&nbsp;&nbsp;</u> DÍAS DE EMITIDA, DESPUÉS DEL VENCIMIENTO EL VALOR DE ESTA QUEDA SUJETO AL 3% DE RECARGO POR INTERESES MENSUALES EN EL PAGO TOTAL O PARCIAL QUE EXCEDA DEL TIEMPO ESTIPULADO EN ESTA FACTURA.</div>
                </td>
                <td style="width: 35%; padding: 5px; vertical-align: top; text-align: justify;">
                    <div style="font-weight: bold; margin-bottom: 5px;">A: {{ $cotizacion->created_at->format('d/m/Y') }}</div>
                    (EN LAS CONDICIONES ESTIPULADAS EN ESTE TÍTULO) SE SERVIRÁN USTEDES PAGAR POR ESTA ÚNICA FACTURA CAMBIARIA GIRADA LIBRE DE PROTESTO A LA ORDEN O ENDOSO DE GRUPO DIET & GESU, SOCIEDAD ANONIMA EN EL VALOR TOTAL POR EL QUE FUE EXTENDIDA O POR EL ÚLTIMO SALDO INSOLUTO QUE APAREZCA, VALOR RECIBIDO QUE ASENTARÁN USTEDES SEGÚN NUESTRO AVISO.
                </td>
            </tr>
        </table>
        <table style="width: 100%; font-size: 8px;">
            <tr>
                <td style="width: 33.33%; border-right: 1px solid #000; height: 40px; vertical-align: bottom; text-align: center;">
                    <b>LIBRADOR</b>
                </td>
                <td style="width: 33.33%; border-right: 1px solid #000; height: 40px; vertical-align: bottom; text-align: center;">
                    <b>LUGAR Y FECHA ACEPTACIÓN</b>
                </td>
                <td style="width: 34%; height: 40px; vertical-align: top; text-align: center;">
                    <div style="margin-bottom: 15px; margin-top: 2px;">ACEPTADA LIBRE DE PROTESTO</div>
                    <b>FIRMA Y SELLO DE ACEPTANTE Y/O REPRESENTANTE<br>RECIBÍ CONFORME LA MERCADERÍA ANTES DESCRITA</b>
                </td>
            </tr>
        </table>
    </div>
    @endif

    @if($cotizacion->asignarPilotoEnvios()->first() != null)
        <div style="margin-top: 20px; page-break-inside: avoid;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 50%;">
                        <strong>PILOTO:</strong> {{ $cotizacion->asignarPilotoEnvios()->first()->user->name  }}
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <strong>QUIEN RECIBE:</strong><br><br>
                        __________________________________________<br>
                        Firma y Nombre
                    </td>
                </tr>
            </table>
        </div>
    @endif

    @if($cotizacion->facturar == 'SI' && $cotizacion->facturaElectronicas()->first() != null && $cotizacion->facturaElectronicas()->first()->url_fel != null)
        <div style="height: 70px !important; margin-bottom: 20px; width: 70px !important;">
            <div style="margin-bottom: 20px;">
                <a href="{{ $cotizacion->url_fel }}">
                    {!! '<img src="data:image/png;base64,' . DNS2D::getBarcodePNG(
                        $cotizacion->url_fel,
                        'QRCODE',
                        4,
                        4
                    ) . '" alt="barcode" />' !!}
                </a>
            </div>
        </div>
        <br>
        <br>
        <p>Escanee para ver la Factura</p>
    @endif

    <div class="footer" style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 10px;">
        <p class="text-center" style="font-size: 10px; color: #777;">
            5ta. Avenida 14-48 zona 12, Colonia la Reformita, Guatemala, Guatemala <br>
            PBX: 2426 4792 | WhatsApp: 4643 2372
        </p>
    </div>
</body>
</html>
