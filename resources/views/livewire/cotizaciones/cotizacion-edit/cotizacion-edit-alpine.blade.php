<script>
    function cotizacionEdit() {
        return {
            cotizacion: '',
            isMobile: false,
            producto_empaques: [],
            productos: [],
            otros_productos: [],
            producto_selected: '',
            total: 0,
            total_otros: 0,
            optionsVisible: false,
            optionsVisibleOtros: false,
            optionsVisible_cliente: false,
            cotizacion_detalle: [],
            cotizacion_otros_detalle: [],
            search: '',
            search_otros: '',
            search_cliente: '',
            sede_selected: 1,
            clientes: [],
            cliente_selected: null,
            selected: '',
            direccion_selected: '',
            facturar: false,
            contado_credito: 2,
            dias_credito: 0,
            comentarios: '',
            contado_metodo: '',
            tipo_pagos: [],
            nit_cliente: '',
            nombre_cliente: '',
            nit_receptor: 'CF',
            nombre_receptor: 'CONSUMIDOR FINAL',
            selector_facturacion: false,
            selector_cliente_final: false,
            facturacion_obligatoria: false,
            nit_obligatorio: false,
            nit_valido: true,
            nit_verificado: true,
            nombre_a_facturar: '',
            despacho_en_local: false,
            modal: false,
            validacion_cliente: false,
            nuevo_cliente: '',
            sub_total: 0,
            descuento: 0,
            form: {
                cliente: {
                    cf: false,
                    nit_cf: 'CF',
                    name_cf: 'CONSUMIDOR FINAL',
                    nit: '',
                    nit_valido: false,
                    name: '',
                    email: '',
                    dpi: '',
                },
                direccion: {
                    nombre: '',
                    departamento: 'Guatemala',
                    municipio: 'Guatemala City',
                    direccion: '',
                },
                telefono: {
                    numero: '',
                    whatsapp: '',
                },
                show_nit_button: true,
            },

            departamentos: [
                {
                    "name": "Alta Verapaz",
                    "municipios": [
                        "Chahal",
                        "Chisec",
                        "Cobán",
                        "Fray Bartolomé de las Casas",
                        "Lanquín",
                        "Panzós",
                        "Raxruha",
                        "San Cristóbal Verapaz",
                        "San Juan Chamelco",
                        "San Pedro Carchá",
                        "Santa Cruz Verapaz",
                        "Senahú",
                        "Tactic",
                        "Tamahú",
                        "Tucurú",
                        "Santa María Cahabón",
                        "Santa Catarina La Tinta"
                    ],
                },
                {
                    "name": "Baja Verapaz",
                    "municipios": [
                        "Cubulco",
                        "Granados",
                        "Purulhá",
                        "Rabinal",
                        "Salamá",
                        "San Jerónimo",
                        "San Miguel Chicaj",
                        "Santa Cruz El Chol"
                    ],
                },
                {
                    "name": "Chimaltenango",
                    "municipios": [
                        "Acatenango",
                        "Chimaltenango",
                        "El Tejar",
                        "Parramos",
                        "Patzicía",
                        "Patzún",
                        "Pochuta",
                        "San Andrés Itzapa",
                        "San José Poaquil",
                        "San Juan Comalapa",
                        "San Martín Jilotepeque",
                        "Santa Apolonia",
                        "Santa Cruz Balanyá",
                        "Tecpán Guatemala",
                        "Yepocapa",
                        "Zaragoza"
                    ],
                },
                {
                    "name": "Chiquimula",
                    "municipios": [
                        "Camotán",
                        "Chiquimula",
                        "Concepción Las Minas",
                        "Esquipulas",
                        "Ipala",
                        "Jocotán",
                        "Olopa",
                        "Quezaltepeque",
                        "San Jacinto",
                        "San José La Arada",
                        "San Juan Ermita"
                    ],
                },
                {
                    "name": "El Progreso",
                    "municipios": [
                        "El Jícaro",
                        "Guastatoya",
                        "Morazán",
                        "San Agustín Acasaguastlán",
                        "San Antonio La Paz",
                        "San Cristóbal Acasaguastlán",
                        "Sanarate"
                    ],
                },
                {
                    "name": "Escuintla",
                    "municipios": [
                        "Escuintla",
                        "Guanagazapa",
                        "Iztapa",
                        "La Democracia",
                        "La Gomera",
                        "Masagua",
                        "Nueva Concepción",
                        "Palín",
                        "San José",
                        "San Vicente Pacaya",
                        "Santa Lucía Cotzumalguapa",
                        "Siquinalá",
                        "Tiquisate"
                    ],
                },
                {
                    "name": "Guatemala",
                    "municipios": [
                        "Amatitlán",
                        "Chinautla",
                        "Chuarrancho",
                        "Fraijanes",
                        "Guatemala City",
                        "Mixco",
                        "Palencia",
                        "Petapa",
                        "San José del Golfo",
                        "San José Pinula",
                        "San Juan Sacatepéquez",
                        "San Pedro Ayampuc",
                        "San Pedro Sacatepéquez",
                        "San Raymundo",
                        "Santa Catarina Pinula",
                        "Villa Canales"
                    ],
                },
                {
                    "name": "Huehuetenango",
                    "municipios": [
                        "Aguacatán",
                        "Chiantla",
                        "Colotenango",
                        "Concepción Huista",
                        "Cuilco",
                        "Huehuetenango",
                        "Ixtahuacán",
                        "Jacaltenango",
                        "La Democracia",
                        "La Libertad",
                        "Malacatancito",
                        "Nentón",
                        "San Antonio Huista",
                        "San Gaspar Ixchil",
                        "San Juan Atitán",
                        "San Juan Ixcoy",
                        "San Mateo Ixtatán",
                        "San Miguel Acatán",
                        "San Pedro Necta",
                        "San Rafael La Independencia",
                        "San Rafael Petzal",
                        "San Sebastián Coatán",
                        "San Sebastián Huehuetenango",
                        "Santa Ana Huista",
                        "Santa Bárbara",
                        "Santa Cruz Barillas",
                        "Santa Eulalia",
                        "Santiago Chimaltenango",
                        "Soloma",
                        "Tectitán",
                        "Todos Santos Cuchumatan"
                    ],
                },
                {
                    "name": "Izabal",
                    "municipios": [
                        "El Estor",
                        "Livingston",
                        "Los Amates",
                        "Morales",
                        "Puerto Barrios"
                    ],
                },
                {
                    "name": "Jalapa",
                    "municipios": [
                        "Jalapa",
                        "Mataquescuintla",
                        "Monjas",
                        "San Carlos Alzatate",
                        "San Luis Jilotepeque",
                        "San Manuel Chaparrón",
                        "San Pedro Pinula"
                    ],
                },
                {
                    "name": "Jutiapa",
                    "municipios": [
                        "Agua Blanca",
                        "Asunción Mita",
                        "Atescatempa",
                        "Comapa",
                        "Conguaco",
                        "El Adelanto",
                        "El Progreso",
                        "Jalpatagua",
                        "Jerez",
                        "Jutiapa",
                        "Moyuta",
                        "Pasaco",
                        "Quezada",
                        "San José Acatempa",
                        "Santa Catarina Mita",
                        "Yupiltepeque",
                        "Zapotitlán"
                    ],
                },
                {
                    "name": "Petén",
                    "municipios": [
                        "Dolores",
                        "Flores",
                        "La Libertad",
                        "Melchor de Mencos",
                        "Poptún",
                        "San Andrés",
                        "San Benito",
                        "San Francisco",
                        "San José",
                        "San Luis",
                        "Santa Ana",
                        "Sayaxché",
                        "Las Cruces"
                    ],
                },
                {
                    "name": "Quetzaltenango",
                    "municipios": [
                        "Almolonga",
                        "Cabricán",
                        "Cajolá",
                        "Cantel",
                        "Coatepeque",
                        "Colomba",
                        "Concepción Chiquirichapa",
                        "El Palmar",
                        "Flores Costa Cuca",
                        "Génova",
                        "Huitán",
                        "La Esperanza",
                        "Olintepeque",
                        "Ostuncalco",
                        "Palestina de Los Altos",
                        "Quetzaltenango",
                        "Salcajá",
                        "San Carlos Sija",
                        "San Francisco La Unión",
                        "San Martín Sacatepéquez",
                        "San Mateo",
                        "San Miguel Sigüilá",
                        "Sibilia",
                        "Zunil"
                    ],
                },
                {
                    "name": "Quiché",
                    "municipios": [
                        "Canillá",
                        "Chajul",
                        "Chicamán",
                        "Chiché",
                        "Chichicastenango",
                        "Chinique",
                        "Cunén",
                        "Ixcán",
                        "Joyabaj",
                        "Nebaj",
                        "Pachalum",
                        "Patzité",
                        "Sacapulas",
                        "San Andrés Sajcabajá",
                        "San Antonio Ilotenango",
                        "San Bartolomé Jocotenango",
                        "San Juan Cotzal",
                        "San Pedro Jocopilas",
                        "Santa Cruz del Quiché",
                        "Uspantán",
                        "Zacualpa"
                    ],
                },
                {
                    "name": "Retalhuleu",
                    "municipios": [
                        "Champerico",
                        "El Asintal",
                        "Nuevo San Carlos",
                        "Retalhuleu",
                        "San Andrés Villa Seca",
                        "San Felipe",
                        "San Martín Zapotitlán",
                        "San Sebastián",
                        "Santa Cruz Muluá"
                    ],
                },
                {
                    "name": "Sacatepéquez",
                    "municipios": [
                        "Alotenango",
                        "Antigua",
                        "Ciudad Vieja",
                        "Jocotenango",
                        "Magdalena Milpas Altas",
                        "Pastores",
                        "San Antonio Aguas Calientes",
                        "San Bartolomé Milpas Altas",
                        "San Lucas Sacatepéquez",
                        "San Miguel Dueñas",
                        "Santa Catarina Barahona",
                        "Santa Lucía Milpas Altas",
                        "Santa María de Jesús",
                        "Santiago Sacatepéquez",
                        "Santo Domingo Xenacoj",
                        "Sumpango"
                    ],
                },
                {
                    "name": "San Marcos",
                    "municipios": [
                        "Ayutla",
                        "Catarina",
                        "Comitancillo",
                        "Concepción Tutuapa",
                        "El Quetzal",
                        "El Rodeo",
                        "El Tumbador",
                        "Esquipulas Palo Gordo",
                        "Ixchiguan",
                        "La Reforma",
                        "Malacatán",
                        "Nuevo Progreso",
                        "Ocos",
                        "Pajapita",
                        "Río Blanco",
                        "San Antonio Sacatepéquez",
                        "San Cristóbal Cucho",
                        "San José Ojetenam",
                        "San Lorenzo",
                        "San Marcos",
                        "San Miguel Ixtahuacán",
                        "San Pablo",
                        "San Pedro Sacatepéquez",
                        "San Rafael Pie de La Cuesta",
                        "San Sibinal",
                        "Sipacapa",
                        "Tacaná",
                        "Tajumulco",
                        "Tejutla"
                    ],
                },
                {
                    "name": "Santa Rosa",
                    "municipios": [
                        "Barberena",
                        "Casillas",
                        "Chiquimulilla",
                        "Cuilapa",
                        "Guazacapán",
                        "Nueva Santa Rosa",
                        "Oratorio",
                        "Pueblo Nuevo Viñas",
                        "San Juan Tecuaco",
                        "San Rafael Las Flores",
                        "Santa Cruz Naranjo",
                        "Santa María Ixhuatán",
                        "Santa Rosa de Lima",
                        "Taxisco"
                    ],
                },
                {
                    "name": "Sololá",
                    "municipios": [
                        "Concepción",
                        "Nahualá",
                        "Panajachel",
                        "San Andrés Semetabaj",
                        "San Antonio Palopó",
                        "San José Chacaya",
                        "San Juan La Laguna",
                        "San Lucas Tolimán",
                        "San Marcos La Laguna",
                        "San Pablo La Laguna",
                        "San Pedro La Laguna",
                        "Santa Catarina Ixtahuacan",
                        "Santa Catarina Palopó",
                        "Santa Clara La Laguna",
                        "Santa Cruz La Laguna",
                        "Santa Lucía Utatlán",
                        "Santa María Visitación",
                        "Santiago Atitlán",
                        "Sololá"
                    ],
                },
                {
                    "name": "Suchitepéquez",
                    "municipios": [
                        "Chicacao",
                        "Cuyotenango",
                        "Mazatenango",
                        "Patulul",
                        "Pueblo Nuevo",
                        "Río Bravo",
                        "Samayac",
                        "San Antonio Suchitepéquez",
                        "San Bernardino",
                        "San Francisco Zapotitlán",
                        "San Gabriel",
                        "San José El Idolo",
                        "San Juan Bautista",
                        "San Lorenzo",
                        "San Miguel Panán",
                        "San Pablo Jocopilas",
                        "Santa Bárbara",
                        "Santo Domingo Suchitepequez",
                        "Santo Tomas La Unión",
                        "Zunilito"
                    ],
                },
                {
                    "name": "Totonicapán",
                    "municipios": [
                        "Momostenango",
                        "San Andrés Xecul",
                        "San Bartolo",
                        "San Cristóbal Totonicapán",
                        "San Francisco El Alto",
                        "Santa Lucía La Reforma",
                        "Santa María Chiquimula",
                        "Totonicapán"
                    ],
                },
                {
                    "name": "Zacapa",
                    "municipios": [
                        "Cabañas",
                        "Estanzuela",
                        "Gualán",
                        "Huité",
                        "La Unión",
                        "Río Hondo",
                        "San Diego",
                        "Teculután",
                        "Usumatlán",
                        "Zacapa"
                    ],
                }
            ],

            day_delivery_at: moment().format('YYYY-MM-DD'),
            hour_delivery: '',

            get items() {

                if (this.form.cliente.cf || this.form.cliente.nit_valido) {
                    if (this.form.direccion.municipio.length > 0 && this.form.direccion.departamento.length > 0 && this.form.direccion.direccion.length > 0 && this.form.cliente.name.length > 0) {
                        this.validacion_cliente = true;
                    }
                }

                municipios = [];

                if (this.form.direccion.departamento != '') {
                    municipios = this.departamentos.find(departamento => departamento.name === this.form.direccion.departamento).municipios;
                }


                return municipios;
            },

            inicio() {
                this.cotizacion = @this.cotizacion;

                this.comentarios = this.cotizacion.comentarios;

                ua = navigator.userAgent.toLowerCase();
                this.isMobile = ua.indexOf("mobile") > -1;
                this.producto_empaques = @this.producto_empaques;
                this.productos = @this.productos;
                this.otros_productos = @this.otros_productos;
                this.clientes = @this.clientes;
                this.tipo_pagos = @this.tipo_pagos;
                this.sede_selected = this.cotizacion.sede_id;

                this.clientes.forEach((item) => {

                    if (item.nit != null) {
                        item.fullname = item.nit + ' - ' + item.name
                    } else {
                        item.fullname = item.name
                    }
                });

                this.productos.forEach((item) => {
                    item.name = item.id + ' - ' + item.corte.name + ' - ' + item.producto_presentacione.name + ' - ' + item.producto_empaque.name
                });

                // ACA EMPIEZA A CARGAR LOS PRODUCTOS DE LA COTIZACION

                // buscar el producto con el id
                this.cotizacion.cotizacion_detalles.forEach((item) => {
                    producto = this.productos.find((producto) => producto.id == item.producto_id);
                    producto.peso = parseFloat(item.peso_solicitado);
                    producto.detalle_id = parseFloat(item.id);
                    producto.discount = parseFloat(item.discount)
                    this.cotizacion_detalle.push(producto);
                });

                this.cotizacion.cotizacion_adicional_detalles.forEach((item) => {
                    producto = this.otros_productos.find((producto) => producto.id == item.adicional_producto_id);
                    producto.cantidad = item.cantidad;
                    producto.precio = item.precio;
                    producto.detalle_id = parseFloat(item.id);
                    this.cotizacion_otros_detalle.push(producto);
                });

                // cliente seleccionado
                this.selectItem_cliente(this.cotizacion.cliente);

                // despacho en local
                if (this.cotizacion.despacho_en_local == 'SI') {
                    this.despacho_en_local = true;
                } else {
                    this.despacho_en_local = false;
                }

                this.direccion_selected = this.cotizacion.direccion_id;

                if (this.cotizacion.dias_credito > 0) {
                    // credito
                    this.contado_credito = 1;
                } else {
                    // contado
                    this.contado_credito = 2;
                }

                this.contado_metodo = this.cotizacion.pago_tipo_id;

                if (this.cotizacion.facturar == 'SI') {
                    this.selector_facturacion = true;
                } else {
                    this.selector_facturacion = false;
                }

                this.day_delivery_at = this.cotizacion.day_delivery_at == null ? moment().format('YYYY-MM-DD') : moment(this.cotizacion.day_delivery_at).format('YYYY-MM-DD');

                this.hour_delivery = parseInt(this.cotizacion.hour_delivery.substring(0, 2)) < 8 ? 8 : parseInt(this.cotizacion.hour_delivery.substring(0, 2));

                this.hour_delivery = this.hour_delivery > 18 ? 18 : this.hour_delivery;

            },

            newCliente() {
                this.modal = true;
            },

            newClienteCancel() {
                this.modal = false;
            },

            async validarNuevoNIT() {
                loader(true);
                cliente_existe = null

                this.clientes.forEach((item) => {
                    if (item.nit == this.form.cliente.nit) {
                        // console.log(item.nit, this.form.cliente.nit)
                        cliente_existe = item;
                    }
                })

                if (cliente_existe != null) {
                    this.selectItem_cliente(cliente_existe);
                    loader(false);
                    this.modal = false
                    this.form.cliente.nit = '';
                    toast({
                        title: 'Cliente ya existe',
                        icon: 'warning'
                    });
                } else {
                    try {
                        await @this.validarNuevoNIT(this.form.cliente.nit);
                        nombre_receptor = @this.nuevoNombre;

                        if (nombre_receptor == 'El receptor no existe en el RTU') {
                            throw new Error('El receptor no existe en el RTU');
                        }

                        message = {
                            title: 'NIT VALIDO, nombre ' + nombre_receptor,
                            icon: 'success',
                        }
                        this.form.cliente.nit_valido = true;
                        this.form.cliente.name = nombre_receptor;
                        this.form.show_nit_button = false;
                    }
                    catch (e) {
                        message = {
                            title: 'NIT INVALIDO, ' + e,
                            icon: 'error',
                        }

                    }
                    finally {
                        loader(false);
                        toast(message);
                    }
                }
            },

            async crearCliente() {
                loader(true);
                try {
                    id = await @this.crearCliente(this.form);
                    this.clientes = @this.clientes
                    this.cliente_selected = this.clientes.find((item) => item.id == id);
                    this.modal = false;
                } catch (e) {

                } finally {
                    loader(false);
                }

            },

            showOptions() {
                this.optionsVisible = true;
            },

            showOptionsOtros() {
                this.optionsVisibleOtros = true;
            },

            showOptions_cliente() {
                this.optionsVisible_cliente = true;
                this.cliente_selected = null;
                this.direccion_selected = '';
                this.dias_credito = 0;
                this.facturar = false;
                this.nit_receptor = 'CF';
                this.nombre_receptor = 'CONSUMIDOR FINAL';
                this.guardar_sin_factura = true;
                this.contado_credito = 2;
            },

            get filteredData() {
                if (this.search === '') {
                    return this.productos;
                }

                return this.productos.filter((item) => {
                    return item.name.toLowerCase().includes(this.search.toLowerCase());
                });
            },

            get filteredDataOtros() {
                if (this.search_otros === '') {
                    return this.otros_productos;
                }

                return this.otros_productos.filter((item) => {
                    return item.name.toLowerCase().includes(this.search_otros.toLowerCase());
                });
            },

            get filteredData_cliente() {
                if (this.search_cliente === '') {
                    return this.clientes;
                }

                return this.clientes.filter((item) => {
                    return item.fullname.toLowerCase().includes(this.search_cliente.toLowerCase());
                });
            },

            selectItem(item) {
                icon = 'success'
                title = 'Producto Agregado';

                this.cotizacion_detalle.find((element) => {
                    if (element.id == item.id) {
                        icon = 'warning'
                        title = 'Producto ya existe'
                    }
                });

                if (icon == 'success') {
                    item.peso = 0;
                    this.cotizacion_detalle.push(item);
                }

                toast({
                    title: title,
                    icon: icon
                });

                this.search = '';
            },

            selectItemOtros(item) {
                icon = 'success'
                title = 'Producto Agregado';

                this.cotizacion_otros_detalle.find((element) => {
                    if (element.id == item.id) {
                        icon = 'warning'
                        title = 'Producto ya existe'
                    }
                });

                if (icon == 'success') {
                    item.cantidad = 1;
                    this.cotizacion_otros_detalle.push(item);
                }

                toast({
                    title: title,
                    icon: icon
                });

                this.search = '';
            },

            selectItem_cliente(item) {
                this.hideOptions_cliente()
                this.cliente_selected = item;
                this.dias_credito = item.dias_credito;

                if (item.cliente_direcciones.length == 1) {
                    this.direccion_selected = item.cliente_direcciones[0].id;
                }

                if (this.cliente_selected.nit != null) {
                    this.nit_cliente = this.cliente_selected.nit;
                    this.nombre_cliente = this.cliente_selected.name;

                    this.nit_receptor = this.cliente_selected.nit;

                    if (this.nit_receptor == 'CF') {
                        this.nombre_receptor = 'CONSUMIDOR FINAL';
                    } else {
                        this.nombre_receptor = this.cliente_selected.nombre_receptor;
                        this.nombre_a_facturar = this.cliente_selected.nombre_a_facturar;
                    }
                }

                this.search_cliente = '';
            },

            hideOptions() {
                this.optionsVisible = false;
            },

            hideOptionsOtros() {
                this.optionsVisibleOtros = false;
            },

            hideOptions_cliente() {
                this.optionsVisible_cliente = false;
            },

            getCargoAdicionalFactor() {
                if (this.cliente_selected == null) {
                    return 1;
                }

                const cargoAdicional = parseFloat(this.cliente_selected.cargo_adicional ?? 0);

                if (Number.isNaN(cargoAdicional) || cargoAdicional < 0) {
                    return 1;
                }

                return 1 + cargoAdicional;
            },

            get productos_seleccionados() {
                this.total = 0
                this.sub_total = 0
                this.descuento = 0
                this.cotizacion_detalle.forEach(producto => {
                    producto.peso = Math.abs(producto.peso);
                    producto.regla_selected = null; // Inicializar antes del bucle
                    producto.regla_selected2 = null
                    producto.producto_empaque.precio_reglas.forEach(item => {
                        item.sede_precio_reglas.forEach(regla => {
                            if (regla.sede_id === this.sede_selected) {
                                if (producto.peso < parseFloat(regla.desde_libras)) {
                                    producto.regla_selected2 = regla.precio_regla_id;
                                }

                                if (producto.peso >= parseFloat(regla.hasta_libras)) {
                                    producto.regla_selected2 = regla.precio_regla_id;
                                }

                                if (producto.peso >= parseFloat(regla.desde_libras) && producto.peso <= parseFloat(regla.hasta_libras)) {
                                    producto.regla_selected = regla.precio_regla_id;
                                }
                            }
                        });
                    });

                    if (producto.regla_selected == null) {
                        producto.precio = producto.producto_precios.reduce((a, b) => {
                            return a.precio > b.precio ? a : b; // Retorna el objeto completo, no solo el precio
                        }).precio;
                    } else {
                        const precioObj = producto.producto_precios.find(p => p.precio_regla_id === producto.regla_selected);
                        const precioObj2 = producto.producto_precios.find(p => p.precio_regla_id === producto.regla_selected2);

                        if (precioObj == undefined && precioObj2 == undefined) {
                            producto.precio = producto.producto_precios.reduce((a, b) => {
                                return a.precio < b.precio ? a : b; // Retorna el objeto completo, no solo el precio
                            }).precio;
                        } else {
                            producto.precio = precioObj ? precioObj.precio : precioObj2.precio; // Manejar el caso si no se encuentra el precio
                        }
                    }

                    // Descuento empleado. esto es para que el precio no se aplique las reglas de precios
                    // si el cliente es un empleado
                    //Descuento por empleado 0.9 
                    if (this.cliente_selected != null) {
                        if (this.cliente_selected.user_id != null) {
                            producto.precio = producto.precio * 0.9;
                        }

                        if(this.cliente_selected.producto_precios.filter(item => item.producto_id == producto.id).length > 0){
                            producto.precio = this.cliente_selected.producto_precios.filter(item => item.producto_id == producto.id)[0].price
                        }
                    }

                    producto.precio = parseFloat(producto.precio) * this.getCargoAdicionalFactor();

                    let discount = Number.isNaN(producto.discount) ? 0 : parseFloat(producto.discount)
                    discount = producto.discount == '' ? 0 : parseFloat(discount)
                    discount = discount < 0 ? 0 : discount

                    discount = discount >= parseFloat(producto.precio) * parseFloat(producto.peso) ? parseFloat(producto.precio) * parseFloat(producto.peso) - 0.01 : discount
                    discount = parseFloat(producto.precio) * parseFloat(producto.peso) == 0 ? 0 : discount

                    producto.discount = discount

                    this.sub_total += parseFloat(producto.precio) * parseFloat(producto.peso);
                    this.total += parseFloat(producto.precio) * parseFloat(producto.peso) - discount;
                    this.descuento += discount;
                });

                return this.cotizacion_detalle;
            },

            get otros_productos_seleccionados() {
                this.total_otros = 0
                this.cotizacion_otros_detalle.forEach(producto => {
                    producto.cantidad = Math.abs(producto.cantidad);

                    this.total_otros += parseFloat(producto.precio) * parseFloat(producto.cantidad);
                });

                return this.cotizacion_otros_detalle;
            },

            actualizarCotizacion() {
                loader(true);
                // texto = this.despacho_en_local ? "Los productos Podrán ser SELECCIONADOS!" : "El Cliente tiene que PREAPROBAR la cotización!";
                texto = ""
                Swal.fire({
                    customClass: {
                        container: "my-swal-container",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Desea Actualizar la Cotización ' + this.cotizacion.id + '?',
                    text: texto,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Actualizarla!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.confirmarCotizacion();
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            async confirmarCotizacion() {
                direcciones = this.cliente_selected.cliente_direcciones;

                if (this.cotizacion.despacho_en_local == 'SI') {
                    this.direccion_selected = null;
                } else {
                    this.direccion_selected = direcciones.filter(item => item.id == this.direccion_selected)[0];
                }

                this.nombre_receptor = this.cliente_selected.nombre_receptor;

                this.facturar = this.selector_facturacion

                if (!this.nit_valido) {
                    toast({
                        title: 'NIT O NOMBRE INVALIDO',
                        icon: 'error'
                    });
                    loader(false);
                    return;
                }

                if (this.facturacion_obligatoria) {
                    this.facturar = this.facturacion_obligatoria;
                }

                if (this.nombre_receptor == null || this.nombre_receptor == '') {
                    await this.consultarNombre(this.nit_receptor);
                }

                form_edit = {
                    cotizacion: this.cotizacion,
                    cotizacion_detalle: this.cotizacion_detalle,
                    cotizacion_otros_detalle: this.cotizacion_otros_detalle,
                    cliente_selected: this.cliente_selected,
                    direccion_selected: this.direccion_selected,
                    facturar: this.facturar,
                    sede_selected: this.sede_selected,
                    contado_credito: this.contado_credito,
                    comentarios: this.comentarios,
                    total: this.total,
                    total_otros: this.total_otros,
                    dias_credito: this.dias_credito,
                    contado_metodo: this.contado_metodo,
                    nit_receptor: this.nit_receptor,
                    nombre_receptor: this.nombre_receptor,
                    nombre_a_facturar: this.nombre_a_facturar,
                    despacho_en_local: this.despacho_en_local,
                    day_delivery_at: this.day_delivery_at,
                    hour_delivery: this.hour_delivery,
                    descuento: this.descuento
                }

                @this.confirmarCotizacion(form_edit).then(response => {
                    window.location.href = '{{ route('cotizaciones.index') }}/' + this.cotizacion.id;
                })

                // const data = await response.json();

                // if(data.message == 'success'){
                //     window.location.href = '{{ route('cotizaciones.index') }}/' + data.cotizacion_id;
                // }else{
                //     toast({
                //         title: data.message,
                //         icon: 'error'
                //     });
                //     loader(false);
                // }

                // @this.confirmarCotizacion(form).then(id => {
                //     loader(false);
                // });
            },

            quitarProducto(id) {
                this.cotizacion_detalle = this.cotizacion_detalle.filter((item) => {
                    return item.id != id;
                });
            },

            quitarProductoOtros(id) {
                this.cotizacion_otros_detalle = this.cotizacion_otros_detalle.filter((item) => {
                    return item.id != id;
                });
            },

            consultarNombre() {

                loader(true);

                if (this.nit_receptor == this.cliente_selected.nit) {
                    toast({
                        title: 'NIT VALIDO',
                        icon: 'success'
                    });
                    loader(false);
                    return;
                }

                if (this.nombre_receptor != 'CONSUMIDOR FINAL') {
                    @this.consultarNombre(this.nit_receptor).then(response => {
                        if (response == "El receptor no existe en el RTU") {
                            this.nit_receptor = 'CF';
                            this.nombre_receptor = 'CONSUMIDOR FINAL';
                            this.nombre_a_facturar = 'CONSUMIDOR FINAL';
                            toast({
                                title: 'NIT INVALIDO',
                                icon: 'error'
                            });
                        } else {
                            this.nombre_receptor = response;
                            this.nombre_a_facturar = response;
                            this.nit_valido = true;
                        }
                        loader(false);
                    });
                } else {
                    loader(false);
                    this.nombre_receptor = 'CLIENTE FINAL';
                    this.nombre_a_facturar = 'CLIENTE FINAL';
                }
            },

            get filtroFacturar() {

                this.facturacion_obligatoria = false;
                this.nit_obligatorio = false;

                if (this.contado_credito == 2 && this.contado_metodo == 2) {
                    this.facturacion_obligatoria = true;
                }

                if (this.contado_credito == 2 && this.contado_metodo == 2 && this.total > 2500) {
                    this.nit_obligatorio = true;
                    this.facturacion_obligatoria = true;
                    if (this.nit_receptor == 'CF') {
                        this.nombre_receptor = '';
                        this.nit_receptor = '';
                        this.nit_valido = false;
                    }
                }

                if (this.selector_facturacion && this.total > 2500) {
                    this.nit_obligatorio = true;
                    if (this.nit_receptor != 'CF') {
                        this.nombre_receptor = this.cliente_selected.nombre_receptor;
                        this.nit_receptor = this.cliente_selected.nit;
                        this.nombre_a_facturar = this.cliente_selected.nombre_a_facturar;
                        this.nit_valido = false;
                    } else {
                        this.nombre_receptor = '';
                        this.nit_receptor = '';
                        this.nit_valido = false;
                    }
                }

                if (this.nit_receptor == 'CF') {
                    this.nombre_receptor = 'CONSUMIDOR FINAL';
                    this.nombre_a_facturar = 'CONSUMIDOR FINAL';
                    this.nit_valido = true;
                }

                if (this.nit_receptor == this.nit_cliente) {
                    this.nit_valido = true;
                }

                return this.facturacion_obligatoria;
            },

            seleccionarConsumidorFinal() {

                if (!this.selector_cliente_final) {
                    this.nit_receptor = 'CF';
                    this.nombre_receptor = 'CONSUMIDOR FINAL';
                    this.nombre_a_facturar = 'CONSUMIDOR FINAL';
                } else {
                    this.nit_receptor = this.nit_cliente;
                    this.nombre_receptor = this.cliente_selected.nombre_receptor;
                    this.nombre_a_facturar = this.cliente_selected.nombre_a_facturar;
                }
            },

        }
    }
</script>
