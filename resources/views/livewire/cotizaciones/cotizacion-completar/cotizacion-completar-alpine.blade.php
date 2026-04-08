<script src="https://cdn.jsdelivr.net/npm/quagga/dist/quagga.min.js"></script>
<script>
    function cotizacionCompletar(){
        return {
            isMobile: false,
            cotizacion: [],
            camaraActiva: false,
            code:'',
            message: 'ESCANEAR CODIGO',
            peso_solocitado: 0,
            peso_real: 0,
            porcentaje: 0,
            pistola: false,

            async inicio(){
                ua = navigator.userAgent.toLowerCase();
                window.navigator.vibrate([50]);
                this.isMobile = ua.indexOf("mobile") > -1; 
                await this.getDatos();

                if(this.cotizacion.venta_statu_id == 3){
                    this.switchCamara()
                }
            },

            getDatos(){
                this.cotizacion = @this.cotizacion;

                this.cotizacion.cotizacion_detalles.forEach(item => {
                    item.peso_real = item.cotizacion_detalle_producciones.reduce((acc, item) => {
                        return acc + parseFloat(item.peso);
                    }, 0);
                    item.porcentaje = (item.peso_real / item.peso_solicitado) * 100;
                });

                this.peso_real = this.cotizacion.cotizacion_detalles.reduce((acc, item) => {
                    return acc + parseFloat(item.peso_real);
                }, 0);

                this.peso_solicitado = this.cotizacion.cotizacion_detalles.reduce((acc, item) => {
                    return acc + parseFloat(item.peso_solicitado);
                }, 0);

                this.porcentaje = (this.peso_real / this.peso_solicitado) * 100;

            },

            async switchCamara() {
                if (this.camaraActiva && !this.pistola) {
                    // Detiene el escáner si está activo
                    Quagga.stop();
                    this.camaraActiva = false;
                    this.limpiar();
                } else {
                    this.camaraActiva = true;
                    Quagga.init(
                        {
                            inputStream: {
                                name: "Live",
                                type: "LiveStream",
                                target: document.querySelector("#scanner-container"), // Div donde se mostrará la cámara
                                constraints: {
                                    facingMode: "environment", // Usa la cámara trasera
                                },
                            },
                            decoder: {
                                readers: ["code_128_reader"], // Tipos de códigos a escanear
                            },
                        },
                        (err) => {
                            if (err) {
                                console.error(err);
                                alert("No se pudo iniciar el escáner.");
                                this.camaraActiva = false;
                                return;
                            }
                            Quagga.start();
                        }
                    );

                    // Detecta un código de barras
                    Quagga.onDetected((data) => {
                        if(this.code == ''){
                            code = data.codeResult.code;
                            this.code = code
                            this.codeProcesed = this.procesarCodigo(code);
                        }
                    });
                }
            },

            beep(){
                const audio = new Audio("{{ asset('assets/audio/beep.mp3') }}"); // Carga el archivo de audio
                audio.play().catch(err => console.error("Error al reproducir el audio:", err));
                window.navigator.vibrate([200]);
            },

            procesarCodigo(codigo) {
                // Validar que tenga exactamente 18 caracteres
                if (codigo.length !== 18) {
                    return { valido: false, mensaje: "El código debe tener 18 caracteres exactos." };
                }

                this.reservarProduccion(codigo);
            },

            limpiar(){
                this.code = '';
            },

            reservarProduccion(codigo){
                loader(true);
                @this.reservarProduccion(codigo).then((respuesta) => {
                    this.limpiar();
                    this.getDatos()
                    loader(false);
                    toast({'title': respuesta.mensaje, 'icon':respuesta.icon})
                    if(respuesta.icon == 'success'){
                        this.beep();
                    }
                });
            },

            get detalles(){
                return this.cotizacion.cotizacion_detalles
            },

            completarCotizacion(){
                loader(true);

                if(this.cotizacion.venta_statu_id == 3){
                    @this.completarCotizacion(this.cotizacion.id).then((respuesta) => {
                        loader(false);
    
                        if(respuesta.mensaje != ''){
                            toast({'title': respuesta.mensaje, 'icon':respuesta.color})
                        }
    
                    });
                }else{
                    toast({'title': 'La cotización no está lista para completar', 'icon':'warning'})
                } 
            },

            eliminarCodigo(codigo_barras){
                loader(true);
                @this.eliminarCodigo(codigo_barras).then((respuesta) => {
                    loader(false);
                    this.getDatos()
                    toast({'title': respuesta.mensaje, 'icon':respuesta.color})
                });
            },
        }
    }
</script>