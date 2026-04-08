<script>
    function notificacionEnVivo(){
        return {
            isMobile: false,
            user_id: null,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1;
                this.user_id = '{{ auth()->user()->id }}';

                Echo.channel('channel-cotizacion')
                .listen('CotizacionEvent', (event) => {

                    cotizacion = event.cotizacion;
                    object ={
                        title: "Mensaje de Cotizacion No. " + cotizacion.id + " " + event.message,
                        icon: 'success',
                        time: 6000,
                    }

                    if(event.cotizacion.user_id == this.user_id){
                        toast(object);
                    }

                    toast(object);
                })
            },
        }
    }
</script>