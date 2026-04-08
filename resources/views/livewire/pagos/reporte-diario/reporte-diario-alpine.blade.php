<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script>
    function reporteDiario(){
        return {
            isMobile: false,
            pagos_credito: [],
            pago_tipos: [],
            fecha:'',
            fecha_old:'',
            sedeSelected:'',
            sedes:[], 
            pagos_filtered:[],
            pagos_credito_filtered:[],

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.fecha = moment().format('YYYY-MM-DD');
                this.fecha_old = this.fecha;
                this.pago_tipos = @this.pago_tipos
                this.sedes = @this.sedes
                
                this.pagos = @this.pagos
                this.pagos.forEach(pago => {
                    pago.sede_id = pago.cotizacion.sede_id
                    pago.sede_name = pago.cotizacion.sede.name
                    pago.confirmacion = pago.confirmacion_neolink != null ? pago.confirmacion_neolink : pago.confirmacion_transferencia != null ? pago.confirmacion_transferencia : pago.numero_cheque != null ? pago.numero_cheque : pago.numero_retencion != null ? pago.numero_retencion : '';
                });

                this.pagos_credito = @this.pagos_credito
                this.pagos_credito.forEach(pago => {
                    pago.sede_id = pago.cotizacion.sede_id
                    pago.sede_name = pago.cotizacion.sede.name
                    pago.confirmacion = pago.confirmacion_neolink != null ? pago.confirmacion_neolink : pago.confirmacion_transferencia != null ? pago.confirmacion_transferencia : pago.numero_cheque != null ? pago.numero_cheque : pago.numero_retencion != null ? pago.numero_retencion : '';
                });

                this.pagos_filtered =  this.pagos
                this.pagos_credito_filtered =  this.pagos_credito

                if(this.sedes.length == 1){
                    this.sedeSelected = this.sedes[0].id
                }
            },

            get pagosActualizados(){

                if(this.fecha_old != this.fecha){
                    this.fecha_old = this.fecha;
                    this.pagos = [];
                    this.pagos_credito = [];
                    this.pagos_filtered = [];
                    this.pagos_credito_filtered = [];
                    this.getDatos();
                }

                if(this.sedeSelected != ''){
                    this.pagos_filtered = this.pagos.filter(pago => {
                        return pago.cotizacion.sede_id == this.sedeSelected
                    });

                    this.pagos_credito_filtered = this.pagos_credito.filter(pago => {
                        return pago.cotizacion.sede_id == this.sedeSelected
                    });

                }else{
                    this.pagos_filtered = this.pagos
                    this.pagos_credito_filtered = this.pagos_credito
                }

                return ''
            },

            getDatos(){
                loader(true)
                @this.getDatos(this.fecha).then(()=>{
                    this.pagos = @this.pagos
                    this.pagos_credito = @this.pagos_credito
                    this.pagos.forEach(pago => {
                        pago.sede_id = pago.cotizacion.sede_id
                        pago.sede_name = pago.cotizacion.sede.name
                        pago.confirmacion = pago.confirmacion_neolink != null ? pago.confirmacion_neolink : pago.confirmacion_transferencia != null ? pago.confirmacion_transferencia : pago.numero_cheque != null ? pago.numero_cheque : pago.numero_retencion != null ? pago.numero_retencion : '';
                    });
                    this.pagos_credito_filtered.forEach(pago => {
                        pago.sede_id = pago.cotizacion.sede_id
                        pago.sede_name = pago.cotizacion.sede.name
                        pago.confirmacion = pago.confirmacion_neolink != null ? pago.confirmacion_neolink : pago.confirmacion_transferencia != null ? pago.confirmacion_transferencia : pago.numero_cheque != null ? pago.numero_cheque : pago.numero_retencion != null ? pago.numero_retencion : '';
                    });
                    this.pagos_filtered =  this.pagos
                    this.pagos_credito_filtered =  this.pagos_credito
                    loader(false)
                })
            },

            // generarExcel(){

            //     pagoFiltrado = {}
            //     cleanPagos = []
            //     pagos_filtered = []

            //     this.pagos_filtered.forEach(pago => {
            //         pagoFiltrado.sede = pago.cotizacion.sede.name
            //         pagoFiltrado.tipo_pago = pago.pago_tipo.name
            //         pagoFiltrado.cliente = pago.cotizacion.cliente.name
            //         pagoFiltrado.user = pago.user.name
            //         pagoFiltrado.cotizacion_id = pago.cotizacione_id
            //         pagoFiltrado.monto = pago.valor

            //         o = Object.fromEntries(
            //             Object.entries(pagoFiltrado)
            //             .filter(([key, value]) => value !== null)
            //             .map(([key, value]) => [key, /^\d+\.\d+$/.test(value) ? parseFloat(value) : value]) // Convierte decimales en texto a números
            //         );

            //         cleanPagos.push(o)
            //     });
                
            //     console.log(cleanPagos)

            //     const { aoa, merges } = this.generarAOAConTotales(cleanPagos);

            //     // Create a new workbook
            //     const worksheet = XLSX.utils.aoa_to_sheet(aoa);
            //     worksheet["!merges"] = merges;

            //     worksheet['!cols'] = this.calculateColumnWidths(pagos_filtered);

            //     const workbook = XLSX.utils.book_new();

            //     // Append the worksheet to the workbook
            //     XLSX.utils.book_append_sheet(workbook, worksheet, "pagos");

            //     // Export the workbook as an Excel file
            //     XLSX.writeFile(workbook, "pagos.xlsx");
                
            // },

            // calculateColumnWidths(data) {
            //     const columnWidths = [];
                
            //     // Iterar sobre las claves del primer objeto para calcular los anchos iniciales
            //     const keys = Object.keys(data[0] || {});
            //     keys.forEach((key) => {
            //         let maxLength = key.length; // Longitud del encabezado

            //         // Calcular la longitud máxima del contenido de la columna
            //         data.forEach((row) => {
            //             const value = row[key];
            //             const length = value ? value.toString().length : 0;
            //             maxLength = Math.max(maxLength, length);
            //         });

            //         columnWidths.push({ wch: maxLength + 2 }); // Añade un margen
            //     });

            //     return columnWidths;
            // },

            // generarAOAConTotales(data) {
            //     // 1. Extraer las sedes únicas
            //     const sedes = [...new Set(data.map(obj => obj.sede))];

            //     // Aquí almacenaremos nuestras filas
            //     const aoa = [];

            //     // Aquí almacenaremos los “merges” (combinaciones de celdas)
            //     const merges = [];

            //     // 0. Insertar la fila con la fecha actual (al principio)
            //     const hoy = new Date();
            //     // Aquí puedes formatear la fecha como gustes, por ejemplo:
            //     const fechaFormateada = hoy.toLocaleDateString("es-ES", {
            //         day: "2-digit",
            //         month: "2-digit",
            //         year: "numeric"
            //     });
            //     // Agregamos la fila de la fecha:
            //     aoa.push([`FECHA: ${fechaFormateada}`]);

            //     // Si quieres que la fecha abarque columnas A..D:
            //     merges.push({
            //         s: { r: 0, c: 0 },
            //         e: { r: 0, c: 3 }
            //     });

            //     // 2. Recorrer las sedes
            //     sedes.forEach(sede => {
            //         // Para saber en qué fila estamos añadiendo la sede
            //         const rowSede = aoa.length;
            //         // Agregamos la fila que contendrá sólo la sede
            //         aoa.push([sede]); 
                    
            //         // Merge de la fila (rowSede) desde columna 0 hasta 3 (A..D)
            //         merges.push({
            //         s: { r: rowSede, c: 0 }, // inicio (row, col)
            //         e: { r: rowSede, c: 3 }  // fin (row, col)
            //         });

            //         // Filtrar datos de esa sede
            //         const sedeData = data.filter(obj => obj.sede === sede);

            //         // 3. Sacar los tipos de pago únicos para esa sede
            //         const tiposPago = [...new Set(sedeData.map(obj => obj.tipo_pago))];

            //         // 4. Recorrer cada tipo de pago
            //         tiposPago.forEach(tipo => {
            //             const rowTipo = aoa.length;
            //             // Fila que muestra el tipo de pago
            //             aoa.push([tipo]);

            //             // Merge para que ocupe columnas A..D
            //             merges.push({
            //                 s: { r: rowTipo, c: 0 },
            //                 e: { r: rowTipo, c: 3 }
            //             });

            //             // Insertar la fila de cabeceras
            //             aoa.push(["CLIENTE", "USER", "NO. COT", "MONTO"]);

            //             // Filtrar el data de esa sede + tipo de pago
            //             const items = sedeData.filter(obj => obj.tipo_pago === tipo);

            //             let total = 0;
            //             items.forEach(item => {
            //                 aoa.push([
            //                 item.cliente,
            //                 item.user,
            //                 item.cotizacion_id,
            //                 item.monto
            //                 ]);
            //                 total += item.monto;
            //             });

            //             // Agregar la fila TOTAL
            //             aoa.push(["TOTAL", "", "", total]);

            //             // Dejar una fila en blanco si quieres separar visualmente
            //             aoa.push([]);
            //         });

            //          // **Aquí** añadimos la fila de FIRMA al terminar la sede
            //         const rowFirma = aoa.length;
            //         aoa.push([["FIRMA", "", "", ""],["", "", "", ""]]);
            //         // Si quieres que la palabra “FIRMA” abarque toda la fila: 
            //         merges.push({
            //             s: { r: rowFirma, c: 0 },
            //             e: { r: rowFirma, c: 3 }
            //         });
            //     });

            //     return { aoa, merges };
            // },

            crearPdf(){

                console.log(this.pagos_filtered, this.pagos_credito_filtered)

                if(this.sedeSelected == ''){
                    sedes = this.sedes
                }else{
                    sedes = this.sedes.filter(sede => sede.id == this.sedeSelected)
                }

                // Construir el nombre del archivo
                const filename = `REPORTE_COBROS_POR_DIA.pdf`;
                loader(true);
                fetch("{{ route('reporte.reporteDiario.pdf') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        pagos: this.pagos_filtered,
                        pagos_credito: this.pagos_credito_filtered,
                        sedes: sedes,
                        pago_tipos: this.pago_tipos,
                        fecha: this.fecha_old
                    }),
                }).then(response => response.blob())  // Convertir respuesta a Blob (PDF)
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    loader(false)
                })
                // .catch(error => console.error("Error al descargar PDF:", error), loader(false));
            },

        }
    }
</script>