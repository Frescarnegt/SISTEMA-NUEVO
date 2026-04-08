<script>
    function trasladoNuevo(){
        return {
            productos:[],
            sedes_envian:[],
            sedes_reciben:[],
            sedes_reciben_filtered:[],
            sede_envia:'',
            sede_envia_old:'',
            sede_recibe:'',
            detalles:[],
            mostrar_sedes_envian: true,
            optionsVisible: false,
            search: '',
            total: 0,
            comentario_envio:'',

            inicio(){
                this.productos = @this.productos;
                this.sedes_envian = @this.sedes_envian;
                this.sedes_reciben = @this.sedes_reciben;
                this.sede_envia = @this.sede_envia;
                this.sede_envia_old = this.sede_envia;
                this.sedes_reciben_filtered = this.sedes_reciben

                if(this.sede_envia != null){
                    this.mostrar_sedes_envian = false
                    
                    this.sedes_reciben_filtered = this.sedes_reciben.filter((sede) =>{
                        return sede.id !== parseInt(this.sede_envia)
                    })
                }

                this.productos = this.productos.filter((item) => {
                    return item.corte.deleted_at == null    
                });

                this.productos.forEach((item) => {
                    item.name =  item.id + ' - ' +  item.corte.name + ' - ' + item.producto_presentacione.name + ' - ' +item.producto_empaque.name
                });
            },

            showOptions(){
                this.optionsVisible = true;
            },

            get filteredData(){
                if(this.search === ''){
                    return this.productos;
                }

                return this.productos.filter((item) => {
                    return item.name.toLowerCase().includes(this.search.toLowerCase());
                });
            },
            
            selectItem(item){
                icon = 'success'
                title = 'Producto Agregado';

                this.detalles.find((element) => {
                    if(element.id == item.id){
                        icon = 'warning'
                        title = 'Producto ya esta en la lista'
                    }
                });

                if(icon == 'success'){
                    this.item.peso = 0;             
                    this.detalles.push(item);
                }

                toast({
                    title: title,
                    icon: icon
                });

                this.search = '';
            },

            hideOptions(){
                this.optionsVisible = false;
            },
            
            get productos_seleccionados() {

                this.total = 0

                this.detalles.forEach((item) => {
                    this.total = this.total + parseFloat(item.peso)
                })

                if(this.sede_envia_old != this.sede_envia){
                    this.sede_recibe = null
                    if(this.sede_envia != null){
                        this.mostrar_sedes_reciben = true
                        
                        this.sedes_reciben_filtered = this.sedes_reciben.filter((sede) =>{
                            return sede.id !== parseInt(this.sede_envia)
                        })
                    }else{
                        this.mostrar_sedes_reciben = false
                    }

                    this.sede_envia_old = this.sede_envia
                }

                

                return this.detalles;
            },

            guardarTraslado(){
                loader(true);

                sede_envia_name = this.sedes_envian.find((sede) => {
                    return sede.id == this.sede_envia
                }).name;

                sede_recibe_name = this.sedes_reciben.find((sede) => {
                    return sede.id == this.sede_recibe
                }).name;

                texto = 'Se enviará desde: ' + sede_envia_name + '<br>' +
                        'Se recibirá en: ' + sede_recibe_name + '<br>' +
                        'Con un total de: ' + this.total + ' Lb(s)';
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Crear el Traslado?',
                    html: texto,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Crearlo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarTraslado();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarTraslado(){
                try{
                    loader(true)

                    await @this.confirmarTaslado(this.sede_envia, this.sede_recibe, this.comentario_envio, this.detalles)

                }catch(e){
                    console.log(e)
                }finally{
                    loader(false)
                }
            },

            quitarProducto(id){
                this.detalles = this.detalles.filter((item) => {
                    return item.id != id;
                });
            },

        }
    }
</script>