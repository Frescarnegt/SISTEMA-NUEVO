<script>
    function trasladosTrasladoRecibir(){
        return {
            sede_envia: '',
            sede_recibe: '',
            detalles: [],
            traslado: {},
            total: 0,
            total_real: 0,
            comentario_recibe: '',

            inicio(){
                this.traslado = @this.SedeTraslado;
                this.sede_envia = this.traslado.sede_envia.name;
                this.sede_recibe = this.traslado.sede_recibe.name;
                this.detalles = this.traslado.sede_traslado_detalles;
                this.detalles.forEach((item) => {
                    item.name =  item.producto.id + ' - ' +  item.producto.corte.name + ' - ' + item.producto.producto_presentacione.name + ' - ' +item.producto.producto_empaque.name
                    item.peso_recibido = item.peso_real;
                });
            },

            get items(){

                this.total = 0;
                this.total_real = 0;

                this.detalles.forEach(item => {
                    this.total_real += parseFloat(item.peso_real);
                    this.total += parseFloat(item.peso_recibido);
                });

                return this.detalles;
            },

            guardar(){
                loader(true);

                html = 'Seguro que desea completar la recepción?';
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Completar la Recepción?',
                    html: html,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Guardar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarRecepcion();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarRecepcion(){
                try{
                    loader(true)

                    await @this.confirmarRecepcion(this.detalles, this.comentario_recibe);

                }catch(e){
                    console.log(e)
                }finally{
                    loader(false)
                }
            },

        }
    }
</script>