<script>
    function userEdit(){
        return {
            show: false,
            user: '',
            roles: [],
            permissions: [],
            password: '',
            action:'',
            permissionSelected: [],
            permissionOriginal: [],
            permissionsFilteredAll:[],
            search: '',
            savePermissions: false,
            sedes: [],
            sedesSelected: [],
    
            inicio(){
                this.user = @this.user;
                this.action = @this.action;
                this.roles = @this.roles;
                this.permissions = @this.permissions;
                this.sedes = @this.sedes;
                this.sedesSelected = @this.sedesSelected;
                console.log(this.sedesSelected);

                this.permissions.forEach(permission => {
                    permission.selected = false;
                    permission.selected2 = false;
                });

                this.sedes.forEach(sede => {
                    sede.selected = this.sedesSelected.includes(sede.id);
                });

                if (this.user == null) {
                    this.show = true;
                    this.user = {
                        name: '',
                        username: '',
                        email: '',
                    };
                }else{
                    this.rolesSelected();
                }

                this.permissionsFiltered
                
            },

            showPassword(){
                this.show = !this.show;
                this.password = '';
            },

            rolesSelected(){
                this.roles.forEach(role => {
                    role.selected = this.user.roles.filter(r => r.id == role.id).length > 0;
                });

                this.permissionsSelected();
            },

            permissionsSelected(){
                this.permissions.forEach(permission => {
                    counter = 0;
                    this.roles.forEach(role => {
                        if(role.selected){
                            counter = role.permissions.filter( p => p.id == permission.id).length > 0 ? counter + 1 : counter;
                        }
                    });

                    if(counter > 0){
                        permission.selected = true;
                        permission.selected2 = false;
                    }else{
                        permission.selected = false;

                        if(this.action == 'update'){
                            this.user.permissions.forEach(p => {
                                if(p.id == permission.id){
                                    permission.selected2 = true;
                                }
                            });
                        }
                    }
                });

            },

            selectRole(role){
                this.roles.forEach(r => {
                    if(r.id == role.id){
                        r.selected = !r.selected;
                    }
                });

                this.permissionsSelected();
            },

            selectpermission(id){
                this.permissions.forEach(permission => {
                    if(permission.id == id){
                        if(!permission.selected){
                            permission.selected2 = !permission.selected2;
                        }
                    }
                });
            },

            get permissionsFiltered(){
                
                filtereded = this.permissions.filter(permission => {
                    return permission.name.toLowerCase().includes(this.search.toLowerCase());
                });

                this.permissionsFilteredAll = [].concat(filtereded);

                groupedPermissions = {};

                // Iterar sobre los permisos
                filtereded.forEach(permission => {
                    const parts = permission.name.split('.');
                    typeName = parts[0];

                    typeName = typeName.replace(/([A-Z])/g, ' $1')
                    .replace(/^./, function(match) {
                        return match.toUpperCase();
                    });

                    typeName = typeName.charAt(0).toUpperCase() + typeName.slice(1);
                    type = parts[1]; 
                    if(type != undefined){
                        action = type.charAt(0).toUpperCase() + type.slice(1);
                    }else{
                        action = typeName
                        typeName = 'General Permissions'
                    }
                    
                    // Verificar si ya existe el grupo para ese tipo de permiso
                    if (!groupedPermissions[typeName]) {
                        // Si no existe, crear el grupo
                        groupedPermissions[typeName] = {
                            module: typeName,
                            permissions: [],
                        };
                    }
                    
                    // Agregar el permiso al grupo correspondiente
                    groupedPermissions[typeName].permissions.push({
                        action:action,
                        name: permission.name,
                        id: permission.id,
                        description: permission.description,
                        selected: permission.selected,
                        selected2: permission.selected2,
                    });
                });

                // Convertir el objeto a un array
                permissions = Object.values(groupedPermissions);

                if(this.role != null){
                    this.savePermissions = this.areArraysDifferent(this.permissionSelected, this.permissionOriginal) || this.name != this.role.name || this.guard != this.role.guard_name;
                }

                this.savePermissions = this.areArraysDifferent(this.permissionSelected, this.permissionOriginal)

                return permissions;
            },

            areArraysDifferent(arr1, arr2) {
                // Si las longitudes son diferentes, los arrays son diferentes
                if (arr1.length !== arr2.length) {
                    return true;
                }
                
                // Convertimos los arrays de objetos a cadenas JSON y las comparamos
                const sortedArr1 = arr1.slice().sort((a, b) => a.id - b.id);
                const sortedArr2 = arr2.slice().sort((a, b) => a.id - b.id);
                
                for (let i = 0; i < sortedArr1.length; i++) {
                    if (sortedArr1[i].id !== sortedArr2[i].id) {
                        return true;
                    }
                }

                return false;
            },

            updateUser(){
                @this.updateUser(
                    this.user,
                    this.roles,
                    this.permissions,
                    this.password,
                    this.sedes,
                );
            },

            createUser(){
                @this.createUser(
                    this.user,
                    this.roles,
                    this.permissions,
                    this.password,
                    this.sedes,
                );
            },
        }
    }
</script>