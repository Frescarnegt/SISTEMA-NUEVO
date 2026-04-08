<script>
    function cotizacionShow(){
        return {
            isMobile: false,
            producto_empaques: [],
            cotizacion: '',
            total: 0,
            total_real: 0,
            telefonos:[],
            repartidores: [],
            repartidor_selected: '',
            confirmacion_neolink: '',
            confirmacion_transferencia: '',
            contizacion_manual: '',
            show_pago_efectivo: true,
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
            editar_detalle : false,
            agregar_producto : false,
            pagado: 0,
            imagen_tipo_pago: '',
            photo:'',
            preview: '',
            progress: 0,
            uploading: false,
            descuento:0,
            type_file: null,
            total_adicional: 0,

            actualizarTooltip() {
                this.$nextTick(() => {
                    // Seleccionar todos los elementos con el atributo `data-bs-toggle="tooltip"`
                    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                    
                    // Inicializar cada tooltip
                    tooltips.forEach(el => {
                        new bootstrap.Tooltip(el);
                    });
                });
            },

            inicio(){
                this.contizacion_manual = "{{ config('services.contizacion_manual')  }}"
                this.actualizarTooltip()
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1; 
                this.producto_empaques = @this.producto_empaques;
                this.cotizacion = @this.cotizacion;
                this.repartidores = @this.repartidores;
                this.pagado = this.cotizacion.pagos.reduce((a, b) => a + parseFloat(b.valor), 0) || 0;

                this.telefonos = this.cotizacion.cliente.cliente_telefonos.filter(item => item.whatsapp === 'SI');

                if(this.contizacion_manual == 'NO'){
                    this.cotizacion.cotizacion_detalles.forEach(item => {
                        console.log(item.discount)
                        item.real = item.cotizacion_detalle_producciones.reduce((a, b) => a + parseFloat(b.peso), 0) || 0;
                        this.total += item.precio * item.peso_solicitado;
                        this.descuento += item.discount
                        this.total_real += item.precio * item.real;
                        item.porcentaje = (item.real * 100) / item.peso_solicitado;
                    });
                }else{
                    this.cotizacion.cotizacion_detalles.forEach(item => {
                        item.real = item.peso_real || 0;
                        this.total += item.precio * item.peso_solicitado;
                        this.total_real += item.precio * item.real;
                        this.descuento += parseFloat(item.discount)
                        item.porcentaje = (item.real * 100) / item.peso_solicitado; 
                    });
                    total_otros = 0;
                    this.cotizacion.cotizacion_adicional_detalles.forEach(item => {
                        total_otros = ( item.precio * item.cantidad) + total_otros;
                    });
                    console.log('total_otros', total_otros)
                    this.total_real = this.total_real + total_otros;
                }

                if(Number.isNaN(this.descuento) ){
                    this.descuento = 0
                }

                if(this.total_real > 0){
                    this.total_real = this.total_real - this.descuento
                }

                this.total_real = this.total_real + this.total_adicional

                this.total = this.total;
                this.total_real = this.total_real ;

                console.log(this.cotizacion);
            },

            async imprimirComanda() {
                try {
                    loader(true); // Muestra el cargador
                    // Obtener el archivo desde la URL
                    const response = await fetch("{{ route('cotizaciones.comanda.pdf', $cotizacion['id']) }}");
                    const blob = await response.blob();

                    // Crear una URL de objeto desde el blob
                    const pdfUrl = URL.createObjectURL(blob);

                    // Crear un iframe para cargar el PDF
                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none'; // Ocultarlo
                    iframe.src = pdfUrl;

                    // Agregar el iframe al documento
                    document.body.appendChild(iframe);

                    // Esperar a que el iframe esté cargado antes de imprimir
                    iframe.onload = () => {
                        iframe.contentWindow.print(); // Iniciar la impresión
                        // Limpiar después de imprimir
                        iframe.onload = null; // Evitar que `print` se ejecute dos veces
                        setTimeout(() => {
                            URL.revokeObjectURL(pdfUrl); // Liberar memoria
                            document.body.removeChild(iframe); // Quitar el iframe
                            loader(false); // Oculta el cargador
                            toast({title: 'Comanda impresa', icon: 'success'}); // Muestra un mensaje de éxito
                        }, 8000); // Pequeño retraso para asegurar que la impresión termine
                    };
                } catch (error) {
                    console.error('Error al imprimir:', error);
                }
            },

            async seleccioneNumeroTelefono(){

                telefonos = this.telefonos.reduce((obj, item) => {
                    obj[item.numero] = item.numero;
                    return obj;
                }, {})

                numero = await Swal.fire({
                    title: "Seleciones un telefono para enviar la cotización",
                    input: "select",
                    color: '#E46B34',
                    background: '#1A1C2B',
                    confirmButtonText: 'Enviar!',
                    customClass: {
                        container: "my-swal-container ",
                    },
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    inputOptions: telefonos,
                    inputPlaceholder: "Seleccione un telefono",
                    showCancelButton: true,
                    inputValidator: (value) => {
                        return new Promise((resolve) => {
                            if (value != "") {
                                resolve();
                            } else {
                                resolve("Seleccione un telefono");
                            }
                        });
                    }
                })

                if (numero.value.length > 0) {
                    this.confirmarEnvio(numero.value);
                }
            },

            confirmarEnvio(numero){
                loader(true);
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Quieres enviar la cotización por Whatsapp?',
                    text: "Se enviará al número " + numero,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Enviar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.enviarCotizacion(numero);
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            enviarCotizacion(numero){

                let numeroStr = numero.toString();
    
                // Validamos que tenga exactamente 8 dígitos
                if (numeroStr.length === 8 && /^\d{8}$/.test(numeroStr)) {
                    numero = '502' + numeroStr; // Agregamos el prefijo 502

                    total = this.total_real > 0 ? this.total_real : this.total;

                    @this.enviarCotizacion(numero, this.cotizacion.id, total).then(() => {
                        loader(false);
                        toast({title: 'Cotización enviada', icon: 'success'});
                    });
                } else {
                    toast({title: 'Número de teléfono inválido', icon: 'error'});
                }
            },

            async asignarRepartidor(){
                loader(true);
                try {
                    await @this.asignarRepartidor(this.repartidor_selected, this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Repartidor asignado', icon: 'success'});
                } catch (error) {
                    console.error('Error al asignar repartidor:', error);
                    toast({title: 'Error al asignar repartidor', icon: 'error'});
                } finally {
                    loader(false);
                }
            },

            async preAprobarCotizacion(){
                loader(true);
                if(this.confirmacion_neolink == ''){
                    this.confirmacion_neolink = null;
                }

                if(this.confirmacion_transferencia == ''){
                    this.confirmacion_transferencia = null;
                }

                try {
                    await @this.preAprobarCotizacion(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Cotización PRE CONFIRMADA', icon: 'success'});
                } catch (error) {
                    toast({title: 'Error al confirmar cotización', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            async aprobarCotizacion(){
                loader(true);
                try {
                    respuesta = await @this.aprobarCotizacion(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: respuesta.message, icon: respuesta.icon});
                } catch (error) {
                    toast({title: 'Error al confirmar cotización', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                } 
            },

            async pagoNeolink(){
                loader(true);
                try {
                    await @this.pagoNeolink(this.cotizacion.id, this.confirmacion_neolink);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Pago Neolink confirmado', icon: 'success'});
                } catch (error) {
                    console.error('Error al confirmar pago Neolink:', error);
                    toast({title: 'Error al confirmar pago Neolink', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            async pagoTransferencia(){
                loader(true);
                try {
                    await @this.pagoTransferencia(this.cotizacion.id, this.confirmacion_transferencia);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Pago Transferencia confirmado', icon: 'success'});
                } catch (error) {
                    console.error('Error al confirmar pago Transferencia:', error);
                    toast({title: 'Error al confirmar pago Transferencia', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            async cancelarCotizacion(){
                loader(true);
                try {
                    await @this.cancelarCotizacion(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Cotización cancelada', icon: 'success'});
                } catch (error) {
                    console.error('Error al cancelar cotización:', error);
                    toast({title: 'Error al cancelar cotización', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    // refresh
                    window.location.reload();
                    loader(false);

                }
            },

            async crearFactura(){
                loader(true);
                try {
                    respuesta = await @this.crearFactura(this.cotizacion.id);
                    console.log(respuesta);

                    if(respuesta){
                        this.cotizacion = @this.cotizacion;
                        toast({title: 'Factura creada', icon: 'success'});
                    }else{
                        toast({title: 'Error al crear factura', icon: 'error'});
                    }

                } catch (error) {
                    toast({title: 'Error al crear factura', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    
                    // refresh
                    window.location.reload();
                }
            },

            pagoEfectivo(){
                loader(true);
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Confirmar pago en efectivo?',
                    text: "Se confirmará el pago en efectivo",
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Confirmar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.show_pago_efectivo = false;
                        this.confirmarPagoEfectivo();
                    }else{
                        loader(false);
                    }
                })
            },

            async confirmarPagoEfectivo(){
                try {
                    await @this.confirmarPagoEfectivo(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    
                    toast({title: 'Pago confirmado', icon: 'success'});
                    //refresh
                    window.location.reload();
                } catch (error) {
                    console.error('Error al confirmar pago:', error);
                    toast({title: 'Error al confirmar pago', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            entregada(){
                loader(true);
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'El Producto se entrego al Cliente?',
                    text: "Se confirmará la entrega del producto",
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Confirmar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarEntregada();
                    }else{
                        loader(false);
                    }
                })
            },

            async confirmarEntregada(){

                try {
                    await @this.confirmarEntregada(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Cotizacion Entregada', icon: 'success'});
                } catch (error) {
                    console.error('Error: ', error);
                    toast({title: 'Error al Entregar', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            async modificarFacturacion(){
                loader(true);
                try {
                    await @this.modificarFacturacion(this.cotizacion.id);
                    this.cotizacion = @this.cotizacion;
                    toast({title: 'Facturación modificada', icon: 'success'});
                } catch (error) {
                    console.error('Error al modificar facturación:', error);
                    toast({title: 'Error al modificar facturación', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            editarDetalle(){
                this.editar_detalle = true;
                loader(true);
                @this.modificarDetalle().then(() => {
                    this.productos = @this.productos;
                    this.productos.forEach((item) => {
                        item.name =  item.id + ' - ' +  item.corte.name + ' - ' + item.producto_presentacione.name + ' - ' +item.producto_empaque.name
                    });
                    loader(false);
                });
            },

            showOptions(){
                this.optionsVisible = true;
            },

            hideOptions(){
                this.optionsVisible = false;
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

            fileChosen(event) {
                const file = event.target.files[0];
                this.type_file = file.type
                this.preview = URL.createObjectURL(file);
                console.log(this.preview, file)
            },

            async gurdarImagen(){
                loader(true);
                try {
                    await @this.gurdarImagen(this.cotizacion.id, this.imagen_tipo_pago, this.preview);
                    this.cotizacion = @this.cotizacion;
                    this.preview = '';
                    this.imagen_tipo_pago = '';
                    toast({title: 'Imagen guardada', icon: 'success'});
                } catch (error) {
                    console.error('Error al guardar imagen:', error);
                    toast({title: 'Error al guardar imagen', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

            async borrarImagen(id){
                loader(true);
                try {
                    await @this.borrarImagen(id);
                    this.cotizacion = @this.cotizacion;
                    this.preview = '';
                    this.imagen_tipo_pago = '';
                    toast({title: 'Imagen Borrada', icon: 'success'});
                } catch (error) {
                    console.error('Error al guardar imagen:', error);
                    toast({title: 'Error al guardar imagen', icon: 'error'});
                } finally {
                    this.actualizarTooltip()
                    loader(false);
                }
            },

        }
    }
</script>