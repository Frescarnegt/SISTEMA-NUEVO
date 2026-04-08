<script>
    function clienteCreate(){
        return {
            cliente: null,
            nombre_a_facturar: '',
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
            
            form: {
                name: '',
                nit: '',
                email: '',
                nombre_receptor: '',
                cargo_adicional: 0,
            },

            inicio() {

                this.cliente = @json($cliente);

                if(this.cliente != null){
                    this.form = {
                        name: this.cliente.name,
                        nit: this.cliente.nit,
                        email: this.cliente.email,
                        dpi: this.cliente.dpi,
                        user_id: this.cliente.user_id,
                        nombre_a_facturar: this.cliente.nombre_a_facturar,
                        cargo_adicional: (parseFloat(this.cliente.cargo_adicional ?? 0) * 100).toFixed(2),
                        limite_credito: this.cliente.limite_credito,
                        dias_credito: this.cliente.dias_credito,
                        facturas_permitidas: this.cliente.facturas_permitidas,
                        direccion: [],
                        telefono: [],
                    }

                    this.cliente.cliente_direcciones.forEach(direccion => {
                        this.form.direccion.push({
                            id: direccion.id,
                            departamento: direccion.departamento,
                            municipio: direccion.municipio,
                            direccion: direccion.direccion,
                            principal: direccion.principal,
                            checked: direccion.principal === '1' ? true : false,
                            lat: direccion.lat,
                            long: direccion.long,
                        });
                    });

                    this.cliente.cliente_telefonos.forEach(telefono => {
                        this.form.telefono.push({
                            id: telefono.id,
                            numero: telefono.numero,
                            principal: telefono.principal,
                            checked: telefono.principal === '1' ? true : false,
                            whatsapp: telefono.whatsapp === 'SI' ? true : false,
                        });
                    });
                }else{
                    this.form.direccion = [{
                        departamento: 'Guatemala',
                        municipio: 'Guatemala City',
                        direccion: '',
                        principal: true,
                        lat: '',
                        lng: '',
                    }]
                    this.form.telefono = [{
                        telefono: '',
                        principal: true,
                    }]
                }
            },

            nuevaDireccion() {
                this.form.direccion.push({
                    departamento: 'Guatemala',
                    municipio: 'Guatemala City',
                    direccion: '',
                    principal: false,
                    lat: '',
                    long: '',
                });
            },

            nuevoTelefono() {
                this.form.telefono.push({
                    telefono: '',
                    principal: false,
                    whatsapp: false,
                });
            },

            get items() {
                this.form.direccion.forEach(item => {
                    if(item.departamento != '') {
                        item.municipios = this.departamentos.find(departamento => departamento.name === item.departamento).municipios;
                    }
                });

                return this.form.direccion;
            },

            get telefonos(){
                return this.form.telefono;
            },

            eliminarDireccion(index) {
                if(this.cliente != null){
                    loader(true);
                    this.modalEliminarDireccion(this.form.direccion[index].id);
                }else{

                    this.form.direccion.splice(index, 1);
                }
            },

            eliminarTelefono(index) {
                if(this.cliente != null){
                    loader(true);
                    this.modalEliminarTelefono(this.form.telefono[index].id);
                }else{
                    this.form.telefono.splice(index, 1);
                }
            },

            modalEliminarDireccion(id, index) { 
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Esta Seguro?',
                    text: "No podra revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Borrar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('{{ route('clienteDirecciones.index') }}'+ '/' + id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                        }).then(response => {
                            this.form.direccion.splice(index, 1);
                            loader(false);
                            toast({
                                title: 'Dirección eliminada',
                                icon: 'success'
                            });
                        })
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            modalEliminarTelefono(id,index) {
                Swal.fire({
                    customClass: {
                        container: "my-swal-container ",
                    },
                    background: '#1A1C2B',
                    color: '#fff',
                    title: 'Esta Seguro?',
                    text: "No podra revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Borrar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('{{ route('clienteTelefonos.index') }}'+ '/' + id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                        }).then(response => {
                            this.form.telefono.splice(index, 1);
                            loader(false);
                            toast({
                                title: 'Telefono eliminado',
                                icon: 'success'
                            });
                        })
                    }
                    if (result.isDismissed) {
                        loader(false);
                    }
                })
            },

            consultarNombre(){

                if(this.form.nit.length < 5 ){
                    toast({
                        title: 'NIT INVALIDO',
                        icon: 'error'
                    });
                    this.form.nit = '';
                    this.form.nombre_receptor = '';
                    return;
                }


                loader(true);
                @this.consultarNombre(this.form.nit).then(response => {
                    if(response == "El receptor no existe en el RTU"){
                        toast({
                            title: 'NIT INVALIDO',
                            icon: 'error'
                        });

                        this.form.nombre_receptor = '';
                        this.form.nit = '';
                    }else{

                        toast({
                            title: 'NIT VALIDO',
                            icon: 'success'
                        });

                        this.form.nombre_receptor = response;
                        this.form.nombre_a_facturar = response;
                        this.nit_valido = true;
                    }
                    loader(false);
                });
            },
        }
    }
</script>
