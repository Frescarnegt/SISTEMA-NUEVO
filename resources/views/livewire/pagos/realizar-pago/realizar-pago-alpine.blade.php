<script>
    function realizarPago(){
        return {
            cotizacion: '',
            metodos: [],
            pagado: 0,
            saldo: 0,
            metodo_id: '',
            valor:'',
            confirmacion_neolink : '',
            numero_cheque : '',
            confirmacion_transferencia : '',
            nombre_banco : '',
            numero_retencion : '',
            bancos_guatemala: [
                "BAC Credomatic",
                "Banco Agromercantil de Guatemala",
                "Banco Azteca de Guatemala",
                "Banco de Antigua",
                "Banco de Crédito Hipotecario Nacional (CHN)",
                "Banco de Desarrollo Rural (Banrural)",
                "Banco de Guatemala",
                "Banco de los Trabajadores (Bantrab)",
                "Banco Ficohsa Guatemala",
                "Banco G&T Continental",
                "Banco Industrial",
                "Banco Inmobiliario",
                "Banco Internacional (Interbanco)",
                "Banco Promerica",
                "Banco Reformador",
                "Vivibanco"
            ],
            
            inicio(){
                this.cotizacion = @this.cotizacion
                this.metodos = @this.metodos_pago

                this.cotizacion.pagos.forEach(pago => {
                    this.pagado += parseFloat(pago.valor)
                });

                this.saldo = parseFloat(this.cotizacion.total_real) - this.pagado

            },

            registrarPago(){
                loader(true);

                this.valor = this.valor.replace(/,/g, '')
                this.confirmacion_neolink = this.confirmacion_neolink == '' ? null : this.confirmacion_neolink
                this.confirmacion_transferencia = this.confirmacion_transferencia == '' ? null : this.confirmacion_transferencia
                this.numero_cheque = this.numero_cheque == '' ? null : this.numero_cheque
                this.nombre_banco = this.nombre_banco == '' ? null : this.nombre_banco
                this.numero_retencion = this.numero_retencion == '' ? null : this.numero_retencion

                @this.registrarPago(this.cotizacion.id, this.valor, this.metodo_id, this.confirmacion_neolink, this.confirmacion_transferencia, this.numero_cheque, this.nombre_banco, this.numero_retencion)
            },
        }
    }
</script>