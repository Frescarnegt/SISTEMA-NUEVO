<script>
    function ventaNueva(){
        return {
            isMobile: false,
            producto_empaques: [],
            productos: [],
            producto_selected: '',
            total: 0,
            optionsVisible: false,
            optionsVisible_cliente: false,
            cotizacion_detalle: [],
            search: '',
            search_cliente: '',
            sede_selected: 1,
            total : 0,
            clientes:[],
            cliente_selected: null,
            selected:'',
            direccion_selected:'',
            facturar:false,
            contado_credito:2,
            dias_credito:0,
            comentarios:'',
            contado_metodo:'',
            tipo_pagos:[],
            carniceros:[],
            carnicero_selected:'',  

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1; 
                this.producto_empaques = @this.producto_empaques;
                this.productos = @this.productos;
                this.clientes = @this.clientes;
                this.tipo_pagos = @this.tipo_pagos;
                this.carniceros = @this.carniceros;
                this.sede_selected = '{{ auth()->user()->sedes()->first()->sede_id }}'

                this.clientes.forEach((item) => {
                    item.fullname =  item.nit + ' - ' + item.name
                });

                this.productos.forEach((item) => {
                    item.name =  item.id + ' - ' +  item.corte.name + ' - ' + item.producto_presentacione.name + ' - ' +item.producto_empaque.name
                });
            },

            showOptions(){
                this.optionsVisible = true;
            },

            showOptions_cliente(){
                this.optionsVisible_cliente = true;
                this.cliente_selected = null;
                this.direccion_selected = '';
                this.dias_credito = 0;
                this.facturar = false;
            },

            get filteredData(){
                if(this.search === ''){
                    return this.productos;
                }

                return this.productos.filter((item) => {
                    return item.name.toLowerCase().includes(this.search.toLowerCase());
                });
            },

            get filteredData_cliente(){
                if(this.search_cliente === ''){
                    return this.clientes;
                }

                return this.clientes.filter((item) => {
                    return item.fullname.toLowerCase().includes(this.search_cliente.toLowerCase());
                });
            },

            selectItem(item){
                icon = 'success'
                title = 'Producto Agregado';

                this.cotizacion_detalle.find((element) => {
                    if(element.id == item.id){
                        icon = 'warning'
                        title = 'Producto ya existe'
                    }
                });

                if(icon == 'success'){
                    this.item.peso = 0;             
                    this.cotizacion_detalle.push(item);
                }

                toast({
                    title: title,
                    icon: icon
                });

                this.search = '';
            },

            selectItem_cliente(item){
                this.hideOptions_cliente()
                this.cliente_selected = item;
                this.dias_credito = item.dias_credito;

                if(item.cliente_direcciones.length == 1){
                    this.direccion_selected = item.cliente_direcciones[0].id;
                }

                this.search_cliente = '';
            },

            hideOptions(){
                this.optionsVisible = false;
            },

            hideOptions_cliente(){
                this.optionsVisible_cliente = false;
            },

            get empaques() {
                // Reiniciar peso y regla seleccionada para cada producto empaque
                this.producto_empaques.forEach(producto_empaque => {
                    producto_empaque.peso = 0;
                    producto_empaque.regla_selected = null;

                    // Calcular el peso total del producto empaque
                    const detalles = this.cotizacion_detalle.filter(item => item.producto_empaque_id === producto_empaque.id);
                    producto_empaque.peso = detalles.reduce((pesoTotal, item) => pesoTotal + parseFloat(item.peso || 0), 0).toFixed(2);

                    // Buscar y asignar la regla seleccionada basada en el peso
                    producto_empaque.precio_reglas.forEach(regla => {
                        regla.sede_precio_reglas.forEach(item => {
                            if (item.sede_id === this.sede_selected &&
                                producto_empaque.peso >= parseFloat(item.desde_libras) &&
                                producto_empaque.peso <= parseFloat(item.hasta_libras)) {
                                producto_empaque.regla_selected = regla.id;
                            }
                        });
                    });

                    // Actualizar el precio de cada detalle relacionado con el producto empaque
                    detalles.forEach(producto => {
                        const precioObj = producto.producto_precios.find(p => p.precio_regla_id === producto_empaque.regla_selected);
                        producto.precio = parseFloat(precioObj ? precioObj.precio : 0).toFixed(2);
                        producto.peso = Math.abs(producto.peso);
                    });
                });

                // Calcular el total de la cotización
                const total = this.cotizacion_detalle.reduce((sum, producto) => {
                    return sum + parseFloat(producto.precio || 0) * parseFloat(producto.peso || 0);
                }, 0);

                this.total = isNaN(total) ? 0 : total;
                return this.producto_empaques;
            },

            guardarVenta(){
                loader(true);
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Guardar la Venta?',
                    text: "Se enviara una notificación al carnicero!",
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Guardarla!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarVenta();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            confirmarVenta(){
                direcciones = this.cliente_selected.cliente_direcciones;
                this.direccion_selected = direcciones.filter(item => item.id == this.direccion_selected)[0];
                
                @this.confirmarVenta(this.cotizacion_detalle, this.cliente_selected, this.direccion_selected, this.facturar, this.sede_selected, this.contado_credito, this.comentarios, this.total, this.dias_credito, this.contado_metodo).then(id => {
                    loader(false);
                });
            },

            quitarProducto(id){
                this.cotizacion_detalle = this.cotizacion_detalle.filter((item) => {
                    return item.id != id;
                });
            },
        }
    }
</script>