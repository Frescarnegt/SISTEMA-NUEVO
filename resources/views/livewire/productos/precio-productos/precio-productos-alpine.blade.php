<script>
    function precioProductos(){
        return {
            presentaciones: [],
            corteCategorias: [],
            corteCategoriaSelected: '',
            precioReglas: [],
            productoPrecios: [],
            productos: [],
            corteSelected :'',
            corteName: '',

            inicio(){
                this.getDatos();
            },

            getDatos(){
                this.corteCategorias = @this.corteCategorias;
                this.precioReglas = @this.precioReglas;
                this.productoPrecios = @this.productoPrecios;

                this.corteCategorias.forEach(categoria => {
                    categoria.cortes.forEach(corte => {
                        if (!this.productos[corte.id]) {
                            this.productos[corte.id] = {};
                        }

                        this.precioReglas.forEach(regla => {

                            precio = ""
                            producto_id = null

                            this.productoPrecios.forEach(productoPrecio => {
                                if(productoPrecio.precio_regla_id == regla.id ){
                                    corte.productos.forEach(p => {
                                        if(p.id == productoPrecio.producto_id){
                                            producto_id = productoPrecio.producto_id;
                                            precio = productoPrecio.precio;
                                        }
                                    });
                                }
                            });

                            this.productos[corte.id][regla.id] = {
                                corte_id: corte.id,
                                producto_id: producto_id, // Aquí asigna el producto si aplica
                                precio_regla_id: regla.id,
                                precio: precio,
                                precio_actual: precio,
                                producto_empaque_id: regla.producto_empaque_id,
                                producto_presentacione_id: regla.producto_presentacione_id,
                            };
                        });
                    });
                });
            },

            get categoriasFiltradas(){

                let cortesFiltrados = this.corteCategorias;

                if (this.corteName != '') {
                    cortesFiltrados = cortesFiltrados.map(categoria => {
                        return {
                            ...categoria,
                            cortes: categoria.cortes.filter(corte =>
                                corte.name.toLowerCase().includes(this.corteName.toLowerCase())
                            )
                        };
                    }).filter(categoria => categoria.cortes.length > 0); // Elimina categorías sin cortes coincidentes
                }

                if (this.corteCategoriaSelected != '') {
                    cortesFiltrados = cortesFiltrados.filter(categoria =>
                        categoria.id == this.corteCategoriaSelected
                    );
                }

                return cortesFiltrados;
            },

            actualizarDatos(precio,precio_actual){

                if(precio != precio_actual){
                    loader(true);
                    @this.actualizarDatos(this.productos).then(() => {
                        this.getDatos();
                        loader(false);
                        toast({'title': 'Precios Actualizados', 'icon':'success'})
                    });
                }
            },

            limpiarNombre(){
                this.corteName = '';
            },
        }
    }
</script>