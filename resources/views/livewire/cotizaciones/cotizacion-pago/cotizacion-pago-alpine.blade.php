<script>
    function cotizacionPago(){
        return {
            isMobile: false,
            cotizaciones: [],
            metodos: [],
            showModal: false,
            myModal: '',
            valor: '',
            metodo_id: '',
            cotizacion_selected: {},
            confirmacion_neolink: '' ,
            confirmacion_transferencia: '',
            numero_cheque: '',
            crear_pdf: false,
            crear_pdf_todos: false,
            clientesUnicos: null,
            cliente_id: null,
            search: '',
            total:0,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.cotizaciones = @this.cotizaciones
                this.metodos = @this.metodos

                this.myModal = new bootstrap.Modal(document.getElementById('myModal'), {
                    keyboard: false
                })

                this.ordenarCotizaciones()

            },

            ordenarCotizaciones(){
                this.cotizaciones.forEach(cotizacion => {
                    fecha_cotizacion = cotizacion.completed_at ? cotizacion.completed_at : cotizacion.updated_at;
                    cotizacion.selected = false
                    cotizacion.pagado = cotizacion.pagos.reduce((acc, pago) => acc + parseFloat(pago.valor), 0)
                    cotizacion.saldo1 = parseFloat(cotizacion.total_real) - cotizacion.pagado
                    cotizacion.dias_cotizacion = moment().diff(fecha_cotizacion, 'days')
                    cotizacion.orden = cotizacion.dias_cotizacion / cotizacion.dias_credito >= 1 ? 1 : cotizacion.dias_cotizacion / cotizacion.dias_credito >= 0.5 ? 2 : 3
                    cotizacion.bg_color = cotizacion.orden == 1 ? 'bg-danger' : cotizacion.orden == 2 ? 'bg-warning' : 'bg-success'
                    cotizacion.bg_color = cotizacion.bg_color + ' text-black',

                    cotizacion.numero = cotizacion.factura_electronicas.length > 0 ? cotizacion.factura_electronicas[0].numero : 'NA';
                    cotizacion.serie = cotizacion.factura_electronicas.length > 0 ? cotizacion.factura_electronicas[0].serie : 'NA';

                    pagos = cotizacion.pagos.reduce((a, b) => a + parseFloat(b.valor), 0)
                    
                    cotizacion.fecha = moment(cotizacion.created_at).format("DD/MM/YYYY");
                    cotizacion.abonado = moneda(pagos);
                    cotizacion.saldo = moneda(parseFloat(cotizacion.total_real) - pagos);
                    cotizacion.total_real = moneda(parseFloat(cotizacion.total_real) )
                });

                // ordenar por orden
                this.cotizaciones = this.cotizaciones
                .filter(cotizacion => cotizacion.saldo1 > 0) // primero el filtro
                .sort((a, b) => {
                    // Primero ordenar por el campo "orden" (1: rojo, 2: amarillo, 3: verde)
                    if (a.orden !== b.orden) {
                    return a.orden - b.orden;
                    }
                    // Si tienen el mismo orden, ordenar por "dias_cotizacion" de mayor a menor
                    return b.dias_cotizacion - a.dias_cotizacion;
                });



                // ver solo las que tienen saldo mayor que 0
                this.cotizaciones = this.cotizaciones.filter(cotizacion => {
                    return cotizacion.saldo1 > 0
                })

                // sumar saldo1
                this.total =  this.cotizaciones.reduce((acc, cotizacion) => acc + cotizacion.saldo1, 0)

                // Orden final por dias_cotizacion (de mayor a menor)
                

            },

            tipos_pagos(){
                
                if(this.metodo_id != 2){
                    this.confirmacion_neolink = ''
                }

                if(this.metodo_id != 3){
                    this.numero_cheque = ''
                }

                if(this.metodo_id != 4){
                    this.confirmacion_transferencia = ''
                }

                return this.metodos
            },

            registrarPago(){
                loader(true);

                this.valor = this.valor.replace(/,/g, '')
                this.confirmacion_neolink = this.confirmacion_neolink == '' ? null : this.confirmacion_neolink
                this.confirmacion_transferencia = this.confirmacion_transferencia == '' ? null : this.confirmacion_transferencia
                this.numero_cheque = this.numero_cheque == '' ? null : this.numero_cheque
                this.myModal.hide()

                @this.registrarPago(this.cotizacion_selected.id, this.valor, this.metodo_id, this.confirmacion_neolink, this.confirmacion_transferencia, this.numero_cheque).then(() => {
                    loader(false);
                    this.cotizaciones = @this.cotizaciones

                    this.ordenarCotizaciones()
                })
            },

            showModal(cotizacion_id){
                this.cotizacion_selected =  this.cotizaciones.find(cotizacion => cotizacion.id == cotizacion_id)
                this.myModal.show()
            },

            hydeModal(){
                this.myModal.hide()
            },

            get cotizacionesFiltradas(){

                // por nombre o cotizacion.id
                return this.cotizaciones.filter(cotizacion => {
                    return cotizacion.cliente.name.toLowerCase().includes(this.search.toLowerCase()) || cotizacion.id.toString().includes(this.search)
                })
            },

            get total_seleccionadas(){

                seleccionadas = this.cotizaciones.filter(cotizacion => cotizacion.selected)

                this.clientesUnicos = new Set(seleccionadas.map(cotizacion => cotizacion.cliente_id));

                this.cliente_id = [... this.clientesUnicos][0]

                if (this.clientesUnicos.size == 1) {
                    this.crear_pdf = true;
                    this.crear_pdf_todos = false;
                } else {
                    this.crear_pdf = false;
                    this.crear_pdf_todos = true;
                }

                return seleccionadas
            },

            crearPdf(){
                loader(true);

                // Asegurar que cliente_id sea tratado como string y tenga al menos 4 dígitos
                const numero = String(this.cliente_id).padStart(4, '0');

                // Obtener la marca de tiempo actual
                const timestamp = Date.now(); // Equivalente a now()->timestamp en PHP

                // Construir el nombre del archivo
                const filename = `COT_PENDIENTES_CLIENTE_${numero}_${timestamp}.pdf`;

                fetch("{{ route('cotizaciones.pendientes.pdf') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({cotizaciones: this.total_seleccionadas}),
                }).then(response => response.blob())  // Convertir respuesta a Blob (PDF)
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                })
                .catch(error => console.error("Error al descargar PDF:", error))
                .finally(() => loader(false));
            },

            crearPdftodos(){
                loader(true)
                // Asegurar que cliente_id sea tratado como string y tenga al menos 4 dígitos
                const numero = String(this.cliente_id).padStart(4, '0');

                // Obtener la marca de tiempo actual
                const timestamp = Date.now(); // Equivalente a now()->timestamp en PHP

                // Construir el nombre del archivo
                const filename = `CUENTAS_POR_COBRAR_${timestamp}.pdf`;

                fetch("{{ route('todas.cotizaciones.pendientes.pdf') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({cotizaciones: this.cotizacionesFiltradas}),
                }).then(response => response.blob())  // Convertir respuesta a Blob (PDF)
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                })
                .catch(error => console.error("Error al descargar PDF:", error))
                .finally(() => loader(false));
            },
        }
    }
</script>