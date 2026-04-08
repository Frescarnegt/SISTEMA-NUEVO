<script>
    function clientesClientePrecio() {
        return {
            isMobile: false,
            isAndroid: false,
            productos: [],
            categorias: [],
            cortes: [],
            empaques: [],
            presentaciones: [],
            find: '',
            precios: [],
            cliente_precios: [],
            specialPriceMap: {},

            inicio() {
                ua = navigator.userAgent.toLowerCase();
                this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.isMobile = ua.indexOf("mobile") > -1;

                this.productos = @this.productos
                this.cliente_precios = @this.cliente_precios

                this.updateLocalState();
            },

            updateLocalState() {
                this.precios = [];
                this.specialPriceMap = {};
                this.cliente_precios.forEach(item => {
                    this.precios[item.producto_id] = item.price
                    this.specialPriceMap[item.producto_id] = true;
                });
            },

            get productosFiltrados() {
                let result = this.productos;

                // Filter
                if (this.find != '') {
                    result = result.filter((item) => {
                        let search = this.find.toLowerCase();
                        let nameMatch = item.corte.name.toLowerCase().includes(search);
                        let idMatch = item.id.toString().includes(search);
                        return nameMatch || idMatch;
                    });
                } else {
                    // Create a copy to avoid mutating the original array when sorting
                    result = [...this.productos];
                }

                // Sort: Products with special price first
                result.sort((a, b) => {
                    let hasPriceA = this.specialPriceMap[a.id] ? 1 : 0;
                    let hasPriceB = this.specialPriceMap[b.id] ? 1 : 0;
                    return hasPriceB - hasPriceA;
                });

                return result;
            },

            guardar() {
                loader(true)
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Esta Seguro?',
                    text: "Estos precios se aplicaran al cliente Seleccionado!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Guardar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.storage()
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            storage() {
                @this.storage(this.precios).then(response => {
                    loader(false)
                    this.cliente_precios = @this.cliente_precios
                    this.updateLocalState();
                    toast({
                        title: 'Precios Actualizados',
                        icon: 'success'
                    });
                })
            },

            borrar(producto) {
                loader(true)
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Esta Seguro?',
                    text: "Estos precios se aplicaran al cliente Seleccionado!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Guardar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.delete(producto)
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            delete(producto_id) {
                @this.delete(producto_id).then(response => {
                    loader(false)
                    this.cliente_precios = @this.cliente_precios
                    this.updateLocalState();
                    toast({
                        title: 'Precios Actualizados',
                        icon: 'success'
                    });
                })
            },
        }
    }
</script>