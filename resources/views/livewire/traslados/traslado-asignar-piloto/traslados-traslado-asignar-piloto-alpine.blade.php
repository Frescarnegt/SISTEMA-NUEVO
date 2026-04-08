<script>
    function trasladosTrasladoAsignarPiloto(){
        return {
            pilotos:[],
            sedeTraslado:'',
            pilotoselected:'',
            detalles:[],
            total:0,

            inicio(){
                this.pilotos = @this.pilotos;
                this.sedeTraslado = @this.sedeTraslado;
                this.detalles = this.sedeTraslado.sede_traslado_detalles;

                this.detalles.forEach(item => {
                    this.total += parseFloat(item.peso_real);
                    item.name =  item.producto.id + ' - ' +  item.producto.corte.name + ' - ' + item.producto.producto_presentacione.name + ' - ' +item.producto.producto_empaque.name
                });

                
            },

            guardar(){
                loader(true);

                html = 'Seguro que desea asignar el piloto al traslado?';
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Asignar el Piloto al Traslado?',
                    html: html,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Crearlo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarAsignar();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarAsignar(){
                try{
                    loader(true)

                    await @this.confirmarAsignar(this.pilotoselected)

                }catch(e){
                    console.log(e)
                }finally{
                    loader(false)
                }
            },

        }
    }
</script>