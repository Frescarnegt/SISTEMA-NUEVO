<?php

namespace App\Fel;

use App\Models\AgenciaVirtuale;
use GuzzleHttp\Client;

class AgenciaVirtualApi
{

    protected $base_uri;

    const URL_CONSULTAR_RECEPTOR = '/api/agencia-virtual/nombre-receptor';
    const URL_CONSULTAR_RECEPTOR_CUI = '/api/agencia-virtual/nombre-receptor-cui';
    const URL_EMITIR_DTE = '/api/agencia-virtual/emitir-documento';
    const URL_PDF_DTE = '/api/agencia-virtual/descargar-pdf';
    const URL_XML_DTE = '/api/agencia-virtual/descargar-xml';
    const URL_ANULAR_DTE = '/api/agencia-virtual/anular-documento';
    const URL_CONSULTAR_DTES = '/api/agencia-virtual/consultar-documentos';

    protected $nit;
    protected $password;
    protected $password_fel;
    protected $clienteHttp;

    public function __construct($nit, $password, $password_fel)
    {
        $this->base_uri = AgenciaVirtuale::first()->endpoint ?? 'https://farmacia.srv-sa.com';
        $this->nit = $nit;
        $this->password = $password;
        $this->password_fel = $password_fel;
        $this->clienteHttp = $this->clienteHttp();
    }

    public function clienteHttp()
    {
        if ($this->clienteHttp) {
            return $this->clienteHttp;
        }

        $verify = !str_contains(env('APP_URL'), '.local');

        return new Client([
            'base_uri' => $this->base_uri,
            'verify' => $verify,
            'timeout' => 120,
            'connect_timeout' => 10,
            'http_errors' => false,
            'padding' => 10, // Para evitar memory leak en curl si se reutiliza mucho
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.7049.96 Safari/537.36',
                'Accept' => 'application/json'
            ],
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                CURLOPT_TCP_KEEPALIVE => 1, // Mantener conexiones vivas
            ],
        ]);
    }

    public function consultarReceptor($nit_receptor)
    {
        $cliente = $this->clienteHttp->get(self::URL_CONSULTAR_RECEPTOR . '/' . strtoupper($nit_receptor), [
            'query' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
            ],
            'headers' => [
                // Headers ya definidos en el cliente base, pero se pueden sobreescribir si necesario
            ]
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || !$body['success'] || empty($body['data']['nombre'])) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo obtener el nombre del receptor, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            return [
                'success' => true,
                'message' => 'Nombre del receptor obtenido correctamente',
                'nombre' => $body['data']['nombre'],
            ];
        }
    }

    public function consultarReceptorCui($cui_receptor)
    {
        $cliente = $this->clienteHttp->get(self::URL_CONSULTAR_RECEPTOR_CUI . '/' . strtoupper($cui_receptor), [
            'query' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
            ],
            'headers' => [
                // Headers ya definidos en el cliente base, pero se pueden sobreescribir si necesario
            ]
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || !$body['success'] || empty($body['data']['nombre'])) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo obtener el nombre del receptor, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            return [
                'success' => true,
                'message' => 'Nombre del receptor obtenido correctamente',
                'nombre' => $body['data']['nombre'],
            ];
        }
    }

    public function obtenerPdfDte($nit_receptor, $numero_autorizacion)
    {
        $cliente = $this->clienteHttp->get(self::URL_PDF_DTE . '/' . strtoupper($nit_receptor) . '/' . $numero_autorizacion, [
            'query' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
            ],
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || empty($body['success']) || empty($body['data']['base64'])) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo obtener el PDF del DTE, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            return [
                'success' => true,
                'message' => 'PDF del DTE obtenido correctamente',
                'data' => $body['data']['base64']
            ];
        }
    }

    public function obtenerXmlDte($nit_receptor, $numero_autorizacion)
    {
        $cliente = $this->clienteHttp->get(self::URL_XML_DTE . '/' . strtoupper($nit_receptor) . '/' . $numero_autorizacion, [
            'query' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
            ],
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || empty($body['success']) || empty($body['data']['base64'])) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo obtener el XML del DTE, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            return [
                'success' => true,
                'message' => 'XML del DTE obtenido correctamente',
                'xml' => $body['data']['xml']
            ];
        }
    }

    public function emitirDte($establecimiento, $nit_receptor, $nombre_receptor, $items, $direccion_receptor = "Ciudad", $municipio_receptor = "GUATEMALA", $departamento_receptor = "GUATEMALA", $periodos = 0, $abono = 0, $fecha_fin = null, $pais = "GT", $codigo_postal = 1)
    {

        $datosFactura = [
            'nit_receptor' => strtoupper($nit_receptor),
            'nombre_receptor' => $nombre_receptor,
            'direccion_receptor' => $direccion_receptor,
            'municipio_receptor' => $municipio_receptor,
            'departamento_receptor' => $departamento_receptor,
            'establecimiento' => $establecimiento,
            'pais' => $pais,
            'codigo_postal' => $codigo_postal,
            'items' => $items,
            'nit' => strtoupper($this->nit),
            'password' => $this->password,
            'password_fel' => $this->password_fel,
            'periodos' => $periodos,
            'abono' => $abono,
            'fecha_fin' => $fecha_fin,
        ];

        $cliente = $this->clienteHttp->post(self::URL_EMITIR_DTE, [
            'json' => $datosFactura,
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || !$body['success']) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo emitir el DTE, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            $documento = $body['data'];
            $pdf_64 = $this->obtenerPdfDte($nit_receptor, $documento['numero_autorizacion']);

            return [
                'success' => true,
                'message' => 'DTE creado correctamente',
                'documento' => $documento,
                'pdf' => $pdf_64,
            ];
        }
    }

    public function anularDte($numero_autorizacion, $nit_receptor, $observacion = 'Cancelación de la Operación')
    {
        $cliente = $this->clienteHttp->post(self::URL_ANULAR_DTE, [
            'json' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
                'numero_autorizacion' => $numero_autorizacion,
                'nit_receptor' => strtoupper($nit_receptor),
                'observacion' => strtoupper($observacion),
            ],
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || !$body['success']) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo anular el DTE, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            $pdf_64 = $this->obtenerPdfDte($nit_receptor, $numero_autorizacion);
            return [
                'success' => true,
                'message' => 'DTE eliminado correctamente',
                'documento' => $body['data'],
                'pdf' => $pdf_64,
            ];
        }
    }

    public function consultarDtes($fecha_inicio, $fecha_fin, $tipo_operacion, $nit_receptor, $estadoDte)
    {
        $cliente = $this->clienteHttp->post(self::URL_CONSULTAR_DTES, [
            'json' => [
                'nit' => strtoupper($this->nit),
                'password' => $this->password,
                'password_fel' => $this->password_fel,
                'fecha_inicio' => $fecha_inicio,
                'fecha_fin' => $fecha_fin,
                'tipo_operacion' => $tipo_operacion, // E: Emitidos, R: Recibidos
                'nit_receptor' => strtoupper($nit_receptor),
                'estadoDte' => $estadoDte, // V: Vigente, I: Anulado
            ],
        ]);

        $status = $cliente->getStatusCode();
        $body = json_decode((string) $cliente->getBody(), true);

        if ($status !== 200 || !$body['success']) {
            return [
                'success' => false,
                'message' => $body['message'] ?? 'No se pudo consultar los DTEs, intente nuevamente más tarde',
                'error' => $body['error'] ?? null,
            ];
        } else {
            return [
                'success' => true,
                'message' => 'DTEs consultados correctamente',
                'data' => $body['data'],
            ];
        }
    }
}