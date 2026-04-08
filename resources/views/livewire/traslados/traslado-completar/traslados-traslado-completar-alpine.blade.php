<script>
    function trasladosTrasladoCompletar(){
        return {
            sede_envia: '',
            sede_recibe: '',
            detalles: [],
            traslado: {},
            total: 0,
            total_real: 0,
            comentario_recibe: '',

            inicio(){
                this.traslado = @this.traslado                
                this.sede_envia = this.traslado.sede_envia.name;
                this.sede_recibe = this.traslado.sede_recibe.name;
                this.detalles = this.traslado.sede_traslado_detalles

                this.detalles.forEach(item => {
                    item.peso_real = item.peso;
                    item.name =  item.producto.id + ' - ' +  item.producto.corte.name + ' - ' + item.producto.producto_presentacione.name + ' - ' +item.producto.producto_empaque.name
                });
                
            },

            get items(){
                return this.detalles;
            },

            guardar(){
                loader(true);

                html = 'Seguro que desea completar el traslado?';
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Completar el Traslado?',
                    html: html,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Crearlo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarCompletar();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarCompletar(){
                try{
                    loader(true)

                    await @this.confirmarCompletar(this.detalles)

                }catch(e){
                    console.log(e)
                }finally{
                    loader(false)
                }
            },
        }
    }
</script>