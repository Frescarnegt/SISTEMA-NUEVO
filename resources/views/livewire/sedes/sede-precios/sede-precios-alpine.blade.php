<script>
    function sedePrecios(){
        return {
            isMobile: false,
            sedes: [],
            precio_reglas: [],
            sede_precio_reglas: [],
            sede_reglas: [],

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1;
                this.getDatos();
            },

            getDatos(){
                this.sedes = @this.sedes;
                this.precio_reglas = @this.precio_reglas;
                this.sede_precio_reglas = @this.sede_precio_reglas;

                this.sedes.forEach(sede => {
                    if (!this.sede_reglas[sede.id]) {
                        this.sede_reglas[sede.id] = {};
                    }

                    this.precio_reglas.forEach(regla => {
                        desde = null;
                        hasta = null;
                        seleccionado = false;
                        desde_general = regla.desde_libras;
                        hasta_general = regla.hasta_libras;

                        this.sede_precio_reglas.forEach(sede_precio_regla => {
                            if(sede_precio_regla.precio_regla_id == regla.id && sede_precio_regla.sede_id == sede.id){
                                desde = sede_precio_regla.desde_libras;
                                hasta = sede_precio_regla.hasta_libras;
                                seleccionado = true;
                            }
                        })

                        this.sede_reglas[sede.id][regla.id] = {
                            seleccionado: seleccionado,
                            sede_id: sede.id,
                            precio_regla_id: regla.id,
                            desde: desde,
                            hasta: hasta,
                            desde_general: desde_general,
                            hasta_general: hasta_general
                        };
                    });
                });
            },

            get sedeReglas(){
                this.sede_reglas.forEach(sede_regla => {
                    Object.entries(sede_regla).forEach(([key, item]) => {
                        if(item.seleccionado){
                            item.desde = item.desde != null ? item.desde : item.desde_general;
                            item.hasta = item.hasta != null ? item.hasta : item.hasta_general;
                        }else{
                            item.desde = null;
                            item.hasta = null;
                        }
                    });
                });

                return this.sede_reglas;
            },

            actualizarSedePrecioReglas(){
                loader(true);
                @this.actualizarSedePrecioReglas(this.sede_reglas).then(() => {
                    toast({ title: 'Sede Precio Reglas', icon: 'success' });
                    this.getDatos();
                    loader(false);
                });
            }
        }
    }
</script>