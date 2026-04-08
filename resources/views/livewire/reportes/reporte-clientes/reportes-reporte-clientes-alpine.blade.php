<script>
    function reportesReporteClientes(){
        return {
            sedes:[],
            sede_selected: null,
            sede_selected_old: null,
            fecha_inicio: '',
            fecha_fin: '',
            fecha_inicio_old: '',
            fecha_fin_old: '',
            clientes:[],
            n_clientes:10,
            n_clientes_old:10,

            inicio(){
                this.sedes = @this.sedes
                this.getDatos()
                this.fecha_inicio = moment().format('YYYY-MM-01')
                this.fecha_fin = moment().format('YYYY-MM-DD')

                this.fecha_inicio_old = this.fecha_inicio
                this.fecha_fin_old = this.fecha_fin
                this.sede_selected_old = this.sede_selected
                this.n_clientes_old = this.n_clientes
            },

            getDatos(){
                this.clientes = @this.clientes
            },

            get change(){
                if(this.fecha_inicio != this.fecha_inicio_old || this.fecha_fin != this.fecha_fin_old || this.sede_selected != this.sede_selected_old || this.n_clientes != this.n_clientes_old){
                    loader(true)
                    this.fecha_inicio_old = this.fecha_inicio
                    this.fecha_fin_old = this.fecha_fin
                    this.sede_selected_old = this.sede_selected
                    this.n_clientes_old = this.n_clientes
                    this.dias = moment(this.fecha_fin).diff(this.fecha_inicio, 'days') + 1

                    fecha_fin = moment(this.fecha_fin).add(1, 'days').format('YYYY-MM-DD')

                    @this.getDatos(this.fecha_inicio, fecha_fin, this.sede_selected, this.n_clientes).then(() => {
                        this.getDatos()
                        loader(false)
                    })
                }
                return ''
            }
        }
    }
</script>