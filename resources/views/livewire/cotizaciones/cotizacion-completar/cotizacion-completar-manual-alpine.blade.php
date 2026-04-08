<script>
    function cotizacionCompletar(){
        return {
            isMobile: false,
            cotizacion: [],
            porcentaje: 0,
            peso_real: 0,
            peso_solicitado: 0,
            liberar: false,

            async inicio(){
                ua = navigator.userAgent.toLowerCase();
                window.navigator.vibrate([50]);
                this.isMobile = ua.indexOf("mobile") > -1; 
                await this.getDatos();
            },

            getDatos(){
                this.cotizacion = @this.cotizacion;
                this.cotizacion.cotizacion_detalles.forEach(item => {
                    item.peso_real = item.peso_real == null ? 0 : item.peso_real

                    this.peso_solicitado += parseFloat(item.peso_solicitado)
                });
            },

            get detalles(){

                this.peso_real = 0;
                this.liberar = false;
                this.cotizacion.cotizacion_detalles.forEach(item => {
                    this.peso_real += isNaN(item.peso_real) ? 0 : parseFloat(item.peso_real)
                });

                this.porcentaje = (this.peso_real / this.peso_solicitado) * 100;

                if(this.porcentaje >= 100){
                    this.liberar = true;
                }

                return this.cotizacion.cotizacion_detalles
            },

            completarManual(){
                loader(true);

                if(this.cotizacion.venta_statu_id == 3){
                    @this.completarManual(this.cotizacion.id, this.cotizacion.cotizacion_detalles).then((respuesta) => {
                        loader(false);
                        this.getDatos()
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