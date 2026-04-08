<script>
    function agenciaVirtualTest(){
        return {
            emisor: "",

            inicio(){
                
            },

            prueba(){
                loader(true);
                @this.prueba().then(response => {
                    this.emisor = @this.emisor;
                    loader(false);

                    if(this.emisor != null){
                        toast('Puede Facturar sin problemas')
                    }
                    else{
                        toast({title: 'Problemas con conección a la SAT', icon: 'danger'})
                    }
                });
            }
        }
    }
</script>