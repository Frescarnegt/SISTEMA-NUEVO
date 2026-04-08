<script>
    function reporteProductoClientes() {
        return {
            productos: [],
            dias: 90,
            buscarProducto: '',
            productoSeleccionado: null,
            clientes_resultado: null,

            // Filtros locales
            filtroCliente: '',
            filtroFechaInicio: '',
            filtroFechaFin: '',

            // Ordenamiento
            sortCol: 'fecha', // 'id' | 'fecha'
            sortAsc: false,

            inicio() {
                this.productos = @this.productos;
            },

            get productosFiltrados() {
                if (this.buscarProducto.length == 0) {
                    return this.productos;
                } else {
                    return this.productos.filter(producto =>
                        producto.corte.name.toLowerCase().includes(this.buscarProducto.toLowerCase()) ||
                        producto.producto_empaque.abreviatura.toLowerCase().includes(this.buscarProducto.toLowerCase())
                    );
                }
            },

            get clientesFiltrados() {
                if (!this.clientes_resultado) return [];

                let res = this.clientes_resultado;

                // Filtrar por texto (Cliente ID o Nombre)
                if (this.filtroCliente.length > 0) {
                    const search = this.filtroCliente.toLowerCase();
                    res = res.filter(c =>
                        c.cotizacione.cliente.name.toLowerCase().includes(search) ||
                        c.cotizacione.cliente.id.toString().includes(search)
                    );
                }

                // Filtrar por Fecha Inicio
                if (this.filtroFechaInicio) {
                    res = res.filter(c => moment(c.created_at).isSameOrAfter(this.filtroFechaInicio, 'day'));
                }

                // Filtrar por Fecha Fin
                if (this.filtroFechaFin) {
                    res = res.filter(c => moment(c.created_at).isSameOrBefore(this.filtroFechaFin, 'day'));
                }

                // Ordenar
                return res.sort((a, b) => {
                    let valA, valB;

                    if (this.sortCol === 'id') {
                        valA = a.cotizacione.cliente.id;
                        valB = b.cotizacione.cliente.id;
                    } else { // fecha
                        valA = new Date(a.created_at).getTime();
                        valB = new Date(b.created_at).getTime();
                    }

                    if (valA < valB) return this.sortAsc ? -1 : 1;
                    if (valA > valB) return this.sortAsc ? 1 : -1;
                    return 0;
                });
            },

            sortBy(col) {
                if (this.sortCol === col) {
                    this.sortAsc = !this.sortAsc;
                } else {
                    this.sortCol = col;
                    this.sortAsc = true;
                }
            },

            buscarClientes(producto_id) {
                this.productoSeleccionado = producto_id;
                loader(true);
                @this.buscarClientes(this.dias, producto_id).then(() => {
                    loader(false);
                    this.clientes_resultado = @this.clientes_resultado;
                });
            },
        }
    }
</script>