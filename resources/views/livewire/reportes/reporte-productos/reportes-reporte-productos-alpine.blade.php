<script>
    function reportesReporteProductos() {
        return {
            sedes: [],
            sede_selected: null,
            sede_selected_old: null,
            fecha_inicio: '',
            fecha_fin: '',
            fecha_inicio_old: '',
            fecha_fin_old: '',
            productos: [],
            resumen_proteinas: [],
            n_productos: 10,
            n_productos_old: 10,
            order_by: 'peso_total',
            order_by_old: 'peso_total',

            inicio() {
                this.sedes = @this.sedes
                this.getDatos()
                this.fecha_inicio = moment().format('YYYY-MM-01')
                this.fecha_fin = moment().format('YYYY-MM-DD')

                this.fecha_inicio_old = this.fecha_inicio
                this.fecha_fin_old = this.fecha_fin
                this.sede_selected_old = this.sede_selected
                this.n_productos_old = this.n_productos
            },

            getDatos() {
                this.productos = @this.productos
                this.resumen_proteinas = @this.resumen_proteinas
            },

            get change() {
                if (this.fecha_inicio != this.fecha_inicio_old || this.fecha_fin != this.fecha_fin_old || this.sede_selected != this.sede_selected_old || this.n_productos != this.n_productos_old || this.order_by != this.order_by_old) {
                    loader(true)
                    this.fecha_inicio_old = this.fecha_inicio
                    this.fecha_fin_old = this.fecha_fin
                    this.sede_selected_old = this.sede_selected
                    this.n_productos_old = this.n_productos
                    this.order_by_old = this.order_by
                    this.dias = moment(this.fecha_fin).diff(this.fecha_inicio, 'days') + 1

                    fecha_fin = moment(this.fecha_fin).add(1, 'days').format('YYYY-MM-DD')

                    @this.getDatos(this.fecha_inicio, fecha_fin, this.sede_selected, this.n_productos, this.order_by).then(() => {
                        this.getDatos()
                        loader(false)
                    })
                }
                return ''
            }
        }
    }
</script>