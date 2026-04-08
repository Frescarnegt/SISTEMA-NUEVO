<script>
    function cotizacionPuntoVenta(){
        return {
            isMobile: false,
            productos: [],
            producto_selected: '',
            total: 0,
            optionsVisible: false,
            cotizacion_detalle: [],
            search: '',
            sede_selected: 1,
            selected:'',
            facturar:false,
            contado_credito:2, // 2 es contado
            contado_metodo:1, // 1 es efectivo
            tipo_pagos:[],
            nit_receptor:'CF',
            nombre_receptor:'CONSUMIDOR FINAL',
            selector_facturacion: false,
            selector_cliente_final: true,
            facturacion_obligatoria: false,
            nit_obligatorio: false,
            nit_valido: true,
            nit_verificado: true,
            nombre_a_facturar: 'CONSUMIDOR FINAL',
            despacho_en_local: true,
            modal: true,
            confirmacion_neolink: '',
            confirmacion_transferencia: '',
            venta_realizada: false,
            cotizacion_id: null,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1; 
                this.productos = @this.productos;
                this.clientes = @this.clientes;
                this.tipo_pagos = @this.tipo_pagos;
                this.sede_selected = parseInt('{{ auth()->user()->sedes()->first()->sede_id }}')

                this.productos = this.productos.filter((item) => {
                    return item.corte.deleted_at == null    
                });

                this.clientes.forEach((item) => {

                    if(item.nit != null){
                        item.fullname =  item.nit + ' - ' + item.name
                    }else{
                        item.fullname =  item.name
                    }
                });

                this.productos.forEach((item) => {
                    item.name =  item.id + ' - ' +  item.corte.name + ' - ' + item.producto_presentacione.name + ' - ' +item.producto_empaque.name
                });

            },

            async validarNuevoNIT(){
                loader(true);
                cliente_existe = null

                // quitar espacios, guiones y cualquier letra que no sea una k al final
                this.form.cliente.nit = this.form.cliente.nit.replace(/[\s-]+/g, '').replace(/[^kK]$/, '');

                this.clientes.forEach((item) => {
                    if(item.nit == this.form.cliente.nit){
                        console.log(item.nit, this.form.cliente.nit)
                        cliente_existe = item;
                    }
                })

                if(cliente_existe != null){
                    this.selectItem_cliente(cliente_existe);
                    loader(false);
                    this.modal= false
                    this.form.cliente.nit = '';
                    toast({
                        title: 'Cliente ya existe',
                        icon: 'warning'
                    });
                }else{
                    try{
                        await @this.validarNuevoNIT(this.form.cliente.nit);
                        nombre_receptor = @this.nuevoNombre;

                        if(nombre_receptor == 'El receptor no existe en el RTU'){
                            throw new Error('El receptor no existe en el RTU');
                        }

                        message = {
                            title: 'NIT VALIDO, nombre ' + nombre_receptor,
                            icon: 'success',
                        }
                        this.form.cliente.nit_valido = true;
                        this.form.cliente.name = nombre_receptor;
                        this.form.show_nit_button = false;
                    }
                    catch(e){
                        message = {
                            title: 'NIT INVALIDO, ' + e,
                            icon: 'error',
                        }
                        
                    }
                    finally{
                        loader(false);
                        toast(message);
                    }
                }
            },

            showOptions(){
                this.optionsVisible = true;
            },

            get filteredData(){
                if(this.search === ''){
                    return this.productos;
                }

                return this.productos.filter((item) => {
                    return item.name.toLowerCase().includes(this.search.toLowerCase());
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

            hideOptions(){
                this.optionsVisible = false;
            },

            get productos_seleccionados() {
                this.total = 0
                this.cotizacion_detalle.forEach(producto => {
                    producto.peso = Math.abs(producto.peso);
                    peso = producto.peso;

                    // Descuento empleado. esto es para que no se aplique las reglas de precios
                    // si el cliente es un empleado
                    // ver al final el valor del descuento por empleado 0.9 
                    if(this.cliente_selected != null){
                        if(this.cliente_selected.user_id != null){
                            peso = 1;
                        }
                    }

                    producto.regla_selected = null; // Inicializar antes del bucle
                    producto.producto_empaque.precio_reglas.forEach(item => {
                        item.sede_precio_reglas.forEach(regla => {
                            if (regla.sede_id === this.sede_selected ) {
                                if(peso < parseFloat(regla.desde_libras)){
                                    producto.regla_selected2 = regla.precio_regla_id;
                                }

                                if(peso >= parseFloat(regla.hasta_libras)){
                                    producto.regla_selected2 = regla.precio_regla_id;
                                }

                                if( peso >= parseFloat(regla.desde_libras) && peso <= parseFloat(regla.hasta_libras) ){
                                    producto.regla_selected = regla.precio_regla_id;
                                }
                            }
                        });
                    });

                    if (producto.regla_selected == null) {
                        producto.precio = producto.producto_precios.reduce((a, b) => {
                            return a.precio > b.precio ? a : b; // Retorna el objeto completo, no solo el precio
                        }).precio;
                    } else {
                        const precioObj = producto.producto_precios.find(p => p.precio_regla_id === producto.regla_selected);
                        const precioObj2 = producto.producto_precios.find(p => p.precio_regla_id === producto.regla_selected2);
                        
                        if(precioObj == undefined && precioObj2 == undefined){
                            producto.precio = producto.producto_precios.reduce((a, b) => {
                                return a.precio < b.precio ? a : b; // Retorna el objeto completo, no solo el precio
                            }).precio;
                        }else{
                            producto.precio = precioObj ? precioObj.precio : precioObj2.precio; // Manejar el caso si no se encuentra el precio
                        }
                    }

                    // Descuento empleado. esto es para que el precio no se aplique las reglas de precios
                    // si el cliente es un empleado
                    //Descuento por empleado 0.9 
                    if(this.cliente_selected != null){
                        if(this.cliente_selected.user_id != null){
                            producto.precio = producto.precio * 0.9;
                        }

                        if(this.cliente_selected.producto_precios.filter(item => item.producto_id == producto.id).length > 0){
                            producto.precio = this.cliente_selected.producto_precios.filter(item => item.producto_id == producto.id)[0].price
                        }
                    }

                    this.total += parseFloat(producto.precio) * parseFloat(producto.peso);
                });

                return this.cotizacion_detalle;
            },

            guardarCotizacion(){
                loader(true);
                html = 'Total de la Venta: <strong>Q ' + (this.total ).toFixed(2) + '</strong>';
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea realizar la Venta?',
                    html: html,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Realizar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarVenta();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarVenta(){
                this.facturar = this.selector_facturacion || this.facturacion_obligatoria
                this.confirmacion_neolink = this.confirmacion_neolink == '' ? null : this.confirmacion_neolink
                this.confirmacion_transferencia = this.confirmacion_transferencia == '' ? null : this.confirmacion_transferencia

                form = {
                    cotizacion_detalle: this.cotizacion_detalle,
                    facturar: this.facturar,
                    sede_selected: this.sede_selected,
                    contado_credito: this.contado_credito,
                    total: this.total,
                    contado_metodo: this.contado_metodo,
                    nit_receptor: this.nit_receptor,
                    nombre_receptor: this.nombre_receptor,
                    nombre_a_facturar: this.nombre_a_facturar,
                    despacho_en_local: this.despacho_en_local,
                    confirmacion_neolink: this.confirmacion_neolink,
                    confirmacion_transferencia: this.confirmacion_transferencia,
                }

                try{
                    await @this.confirmarVenta(form);
                    this.venta_realizada = @this.venta_realizada;
                    this.cotizacion_id = @this.cotizacion_id;
                }catch(e){
                    loader(false);
                    toast({
                        title: 'Error al realizar la cotización: ' + e,
                        icon: 'error'
                    });
                    return;
                }finally{
                    loader(false);
                }
            },

            quitarProducto(id){
                this.cotizacion_detalle = this.cotizacion_detalle.filter((item) => {
                    return item.id != id;
                });
            },

            async consultarNombre(){
                
                loader(true);
                this.nit_valido = false;

                // quitar espacios, guiones y cualquier 
                this.nit_receptor = this.nit_receptor.replace(/[\s-]+/g, '')

                this.clientes.forEach((item) => {
                    if(item.nit == this.nit_receptor){
                        this.nombre_receptor = item.nombre_receptor;
                        this.nombre_a_facturar = item.nombre_a_facturar;
                        this.nit_valido = true;
                    }
                });

                if(!this.nit_valido){
                    try{
                        var nombre = await @this.consultarNombre(this.nit_receptor)

                        if(nombre['nombre'] == 'CONSUMIDOR FINAL'){
                            this.seleccionarConsumidorFinal()
                            this.selector_cliente_final = true;
                            toast({
                                title: 'NIT no encontrado en el RTU, se selecciono CONSUMIDOR FINAL',
                                icon: 'warning'
                            });
                            loader(false);
                            return;
                        }


                        this.nombre_receptor = nombre['nombre'];
                        this.nombre_a_facturar = nombre['nombre'];
                        this.nit_valido = true;
                    }catch(e){ 
                        toast({
                            title: 'NIT no encontrado o numero invalido' + e,
                            icon: 'error'
                        });
                        this.nombre_receptor = '';
                        this.nombre_a_facturar = '';
                        this.nit_valido = false;
                    }finally {
                        loader(false);
                    }
                }

                loader(false);
            },

            get filtroFacturar(){

                this.facturacion_obligatoria = false;
                this.nit_obligatorio = false;

                // mayusculas 
                this.nit_receptor = this.nit_receptor.toUpperCase();

                // si es neolink se factura obligatoriamente
                if(this.contado_metodo == 2 ){
                    this.facturacion_obligatoria = true;
                    this.confirmacion_transferencia = '';
                }else{
                    this.confirmacion_neolink = '';
                }

                if(this.contado_metodo == 1){
                    this.confirmacion_neolink = '';
                    this.confirmacion_transferencia = '';
                }

                // si es es neolink y es mayor a 2500 se obliga nit no se puede consumidor final
                if(this.contado_metodo == 2 && this.total > 2500){
                    this.nit_obligatorio = true;
                    this.selector_cliente_final = false;
                    if(this.nit_receptor == 'CF'){
                        this.nit_receptor = '';
                        this.nombre_receptor = '';
                        this.nombre_a_facturar = '';
                        this.nit_valido = false;
                    }
                }

                if(this.selector_facturacion && this.total > 2500){
                    this.nit_obligatorio = true;
                    this.selector_cliente_final = false;
                    if(this.nit_receptor == 'CF'){
                        this.nit_receptor = '';
                        this.nombre_receptor = '';
                        this.nombre_a_facturar = '';
                        this.nit_valido = false;
                    }
                }

                if(this.nit_receptor <= 4 && this.nit_receptor != 'CF'){
                    this.nombre_receptor = '';
                    this.nombre_a_facturar = '';
                    this.nit_valido = false;
                }

                return this.facturacion_obligatoria;
            },

            seleccionarConsumidorFinal(){
                
                if(!this.selector_cliente_final){
                    this.nit_valido = true;
                    this.nit_receptor = 'CF';
                    this.nombre_receptor = 'CONSUMIDOR FINAL';
                    this.nombre_a_facturar = 'CONSUMIDOR FINAL';
                }else{
                    this.nit_valido = false;
                    this.nit_receptor = '';
                    this.nombre_receptor = '';
                    this.nombre_a_facturar = '';
                }
            },
        }
    }
</script>