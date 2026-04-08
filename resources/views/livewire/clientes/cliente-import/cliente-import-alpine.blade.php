<script>
    function clienteImport(){
        return {
            isMobile: false,
            isAndroid: false,
            file: null,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.isMobile = ua.indexOf("mobile") > -1; 
            },

            importClientes(){
                @this.upload('file', this.file, () => {
                    @this.importClientes().then(response => {
                        if (response) {
                            toast({'title': response.title, 'icon': 'success'});
                        }
                    });
                }, error => {
                   toast( {'title':message, 'icon': 'error'})
                });
            }
        }
    }
</script>