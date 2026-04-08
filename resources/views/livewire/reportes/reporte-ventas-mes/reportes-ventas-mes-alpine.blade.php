<script>
    function reportesVentasMes(){
        return {
            isMobile: false,
            cotizaciones: [],
            cobros: [],
            facturado: [],
            fecha_inicio: '',
            fecha_fin: '',
            fecha_inicio_old: '',
            fecha_fin_old: '',
            dias: 0,
            sedes:[],
            sede_selected: null,
            sede_selected_old: null,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1; 

                this.fecha_inicio = moment().format('YYYY-MM-01')
                this.fecha_fin = moment().format('YYYY-MM-DD')

                this.fecha_inicio_old = this.fecha_inicio
                this.fecha_fin_old = this.fecha_fin
                
                this.sedes = @this.sedes

                this.dias = moment(this.fecha_fin).diff(this.fecha_inicio, 'days') + 1

                this.getDatos()
            },

            getDatos(){
                this.cotizaciones = @this.sin_factura
                this.cobros = @this.cobros
                this.facturado = @this.facturado
            },

            get change(){
                if(this.fecha_inicio != this.fecha_inicio_old || this.fecha_fin != this.fecha_fin_old || this.sede_selected != this.sede_selected_old){
                    loader(true)
                    this.fecha_inicio_old = this.fecha_inicio
                    this.fecha_fin_old = this.fecha_fin
                    this.sede_selected_old = this.sede_selected
                    this.dias = moment(this.fecha_fin).diff(this.fecha_inicio, 'days') + 1

                    fecha_fin = moment(this.fecha_fin).add(1, 'days').format('YYYY-MM-DD')

                    @this.getDatos(this.fecha_inicio, fecha_fin, this.sede_selected).then(() => {
                        this.getDatos()
                        loader(false)
                    })
                }
                return ''
            }
        }
    }
</script>