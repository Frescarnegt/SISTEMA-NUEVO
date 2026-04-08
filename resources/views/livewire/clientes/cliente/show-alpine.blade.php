<script>
    function show() {
        return {
            isMobile: false,
            activeTab: 'general',
            cliente: {},
            cotizaciones: [],
            total_deuda: 0,
            total_pagos: 0,
            total_saldo: 0,

            inicio() {
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1;
                this.cliente = @this.cliente;

                console.log(this.cliente)

                this.cotizaciones = this.cliente.cotizaciones;

                this.cotizaciones.forEach(cotizacion => {

                    cotizacion.selected = false;
                    pagos = cotizacion.pagos.reduce((a, b) => a + parseFloat(b.valor), 0)

                    this.total_deuda += parseFloat(cotizacion.total_real);
                    this.total_pagos += pagos;
                    this.total_saldo += parseFloat(cotizacion.total_real) - pagos;

                    cotizacion.fecha = moment(cotizacion.created_at).format("DD/MM/YYYY");
                    cotizacion.abonado = moneda(pagos);
                    cotizacion.saldo = moneda(parseFloat(cotizacion.total_real) - pagos);
                    cotizacion.total_real = moneda(parseFloat(cotizacion.total_real))

                    cotizacion.numero = cotizacion.factura_electronicas.length > 0 ? cotizacion.factura_electronicas[0].numero : 'NA';
                    cotizacion.serie = cotizacion.factura_electronicas.length > 0 ? cotizacion.factura_electronicas[0].serie : 'NA';
                });
            },

            get total_seleccionadas() {

                seleccionadas = this.cotizaciones.filter(cotizacion => cotizacion.selected)

                console.log(seleccionadas)

                return seleccionadas

            },

            crearPdf() {

                console.log(this.total_seleccionadas)

                // Asegurar que cliente_id sea tratado como string y tenga al menos 4 dígitos
                const numero = String(this.cliente.id).padStart(4, '0');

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
                    body: JSON.stringify({ cotizaciones: this.total_seleccionadas }),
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
                    .catch(error => console.error("Error al descargar PDF:", error));
            }



        }
    }
</script>