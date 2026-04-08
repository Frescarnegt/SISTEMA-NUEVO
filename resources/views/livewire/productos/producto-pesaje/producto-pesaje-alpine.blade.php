{{-- <script src="jsQR.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/quagga/dist/quagga.min.js"></script>
<script>
    function productoPesaje(){
        return {
            camaraActiva: false,
            code:'',
            message: 'ESCANEAR CODIGO',
            producto: '',
            producto_completo: null,
            fecha: '',
            secuencial: '',
            peso: '',
            usuario: '',
            codeProcesed:'',
            productos: [],
            isMobile: false,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                // this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.isMobile = ua.indexOf("mobile") > -1;
                window.navigator.vibrate([50]);
                
                this.switchCamara()
                this.productos = @this.productos;
            },

            async switchCamara() {
                if (this.camaraActiva) {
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
                            this.beep();
                        }
                    });
                }
            },

            beep(){
                const audio = new Audio("{{ asset('assets/audio/beep.mp3') }}"); // Carga el archivo de audio
                audio.play().catch(err => console.error("Error al reproducir el audio:", err));
                window.navigator.vibrate([200]);
            },

            limpiar(){
                this.code = '';
                this.producto = '';
                this.producto_completo = null;
            },

            procesarCodigo(codigo) {
                // Validar que tenga exactamente 18 caracteres
                if (codigo.length !== 18) {
                    return { valido: false, mensaje: "El código debe tener 18 caracteres exactos." };
                }

                // Dividir el código en partes
                this.producto = codigo.substring(0, 3);  // Los primeros 3 caracteres
                this.fecha = codigo.substring(3, 9);    // Los siguientes 6 caracteres
                this.secuencial = codigo.substring(9, 13); // Los siguientes 4 caracteres
                this.peso = codigo.substring(13, 17);   // Los siguientes 4 caracteres
                this.usuario = codigo.substring(17);    // El último carácter

                // Validar que cada segmento cumpla con su longitud
                if (this.producto.length !== 3 || this.fecha.length !== 6 || this.secuencial.length !== 4 ||
                this.peso.length !== 4 || this.usuario.length !== 1) {
                    return { valido: false, mensaje: "El código no cumple con el formato esperado." };
                }

                this.producto_completo = null;

                // Formatear el código con guiones
                const codigoFormateado = `${this.producto}-${this.fecha}-${this.correlativo}-${this.peso}-${this.usuario}`;

                producto_id = parseInt(this.producto);

                this.producto_completo = this.productos.find(producto => producto.id == producto_id);
                
                return { valido: true, codigoFormateado };
            },

            guardarPesaje(){
                loader(true);
                if(this.producto_completo != null){
                    @this.guardarPesaje(this.producto_completo.id, this.code, this.producto, this.fecha, this.secuencial, this.peso, this.usuario).then( (respuesta) => {
                        this.limpiar();
                        loader(false);
                        toast({'title': respuesta.mensaje, 'icon':respuesta.color})
                    });
                }
            }
        }
    }

</script>