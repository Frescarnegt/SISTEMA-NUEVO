
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function deliveryEntrega(){
        return {
            isMobile: false,
            entregas: [],
            posicion_gps: {
                latitud: '',
                longitud: ''
            },
            error: null,
            watchId: null,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1;
                this.entregas = @this.entregas
                
                this.entregas.forEach(entrega => {
                    entrega.total_real = parseFloat(entrega.total_real)
                    entrega.total_pagado = entrega.pagos.reduce((acc, pago) => acc + parseFloat(pago.valor), 0)
                });

                console.log(this.entregas)

                // if(this.entregas.length > 0){
                    this.habilitarGeopozicionamiento()
                // }
            },

            verificarCobro(id){
                this.entregas = this.entregas.filter( entrega => entrega.id == id)
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Cotización No. ' + id +' <br><br>' + this.entregas[0].nombre_a_facturar + '<br><br> TOTAL Q. ' + (this.entregas[0].total_real - this.entregas[0].discount).toFixed(2),
                    text: "Recibio el total en efectivo de la cotización?",
                    // icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#28C76F',
                    cancelButtonColor: '#F8312F',
                    confirmButtonText: 'SI, Cobrar',
                    cancelButtonText: 'NO, Cancelar',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.cobrar(id)
                    }
                })
            },

            async cobrar(id){
                loader(true);
                try {
                    await @this.cobrar(id)
                    this.entregas = @this.entregas
                    toast({title: 'Cotización CONFIRMADA', icon: 'success'});
                } catch (error) {
                    toast({title: 'Error al confirmar cotización', icon: 'error'});
                } finally {
                    loader(false);
                }
            },

            verificarEntrega(id){
                this.entregas = this.entregas.filter( entrega => entrega.id == id)
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Cotización No. ' + id +' <br><br>' + this.entregas[0].nombre_a_facturar + '<br><br> Se le entregó todo el Pedido al cliente?',
                    // text: "El cliente recibio la cotización?",
                    showCancelButton: true,
                    confirmButtonColor: '#28C76F',
                    cancelButtonColor: '#F8312F',
                    confirmButtonText: 'SI, Terminar',
                    cancelButtonText: 'NO, Cancelar',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.finalizar(id)
                    }
                })
            },

            async finalizar(id){
                loader(true);
                try {
                    await @this.finalizar(id, this.posicion_gps)
                    this.entregas = @this.entregas
                    toast({title: 'Cotización Entregada!', icon: 'success'});
                } catch (error) {
                    toast({title: 'Error al confirmar cotización', icon: 'error'});
                } finally {
                    loader(false);
                }
            },

            habilitarGeopozicionamiento(){
                if (!('geolocation' in navigator)) {
                    this.error = 'La API de Geolocalización no está disponible en este navegador.';
                    return;
                }

                // Iniciar la observación de la posición
                this.watchId = navigator.geolocation.watchPosition(
                    (position) => {
                        this.posicion_gps = {
                            latitud: position.coords.latitude.toFixed(6),
                            longitud: position.coords.longitude.toFixed(6),
                            speed: (position.coords.speed.toFixed(2)) * 3.6, // Convertir de m/s a km/h
                        }
                        this.error = null; // Limpiar errores si los había
                    },
                    (err) => {
                        switch (err.code) {
                            case err.PERMISSION_DENIED:
                            this.error = 'PERMISSION_DENIED';
                            break;
                            case err.POSITION_UNAVAILABLE:
                            this.error = 'POSITION_UNAVAILABLE';
                            break;
                            case err.TIMEOUT:
                            this.error = 'TIMEOUT';
                            break;
                            default:
                            this.error = 'UNKNOWN_ERROR';
                        }
                    },
                    {
                        enableHighAccuracy: true, // Mayor precisión
                        maximumAge: 0,           // No usar datos en caché
                        timeout: 10000            // Tiempo máximo de espera: 10 segundos
                    }
                );
            },

            destroy() {
                // Detener la observación de la posición al salir
                if (this.watchId !== null) {
                    navigator.geolocation.clearWatch(this.watchId);
                }
            },

        }
    }
</script>