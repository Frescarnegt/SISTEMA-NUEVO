<script >
    function test() {
        return {
            resultado: 0,

            GenerarFacturaAPI() {
                loader(true)
                @this.GenerarFacturaAPI().then(() => {
                    loader(false)
                })
            },

            ConsultarFacturasAPI() {
                loader(true)
                @this.ConsultarFacturasAPI().then(() => {
                    loader(false)
                })
            },
            
            inicio() {
                Echo.channel('channel-test')
                .listen('TestEvent', (event) => {
                    console.log(event);
                    this.resultado = this.resultado + 1
                }).error((error) => {
                    console.error(error);
                });

                Echo.join('users')
                .here((event) => {
                    console.log(event);
                    this.resultado = this.resultado + 1
                })
                .error((error) => {
                    console.error(error);
                });
                
            },

            sumar() {
                this.resultado = this.resultado + 1
            },

            toast() {
                @this.$dispatch('showToast', {'title': 'PRUEBA TIPO', 'icon':'info'})
            },

            toast2() {
                toast({'title': 'PRUEBA TIPO', 'icon':'success'})
            },
        }
    }
</script>
