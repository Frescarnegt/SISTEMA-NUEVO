<script>
    function rolePermissions(){
        return {
            role: [],
            permissions: [],
            search: '',
            savePermissions: false,
            permissionsFilteredAll:[],
            permissionSelected: [],
            permissionOriginal: [],
            name:'',
            guard:'web',
            action:'', 

            inicio(){
                this.role = @this.role;
                this.action = @this.action;

                if(this.role != null){
                    this.name = this.role.name;
                    this.guard = this.role.guard_name;
                    this.permissionSelected = this.role.permissions.map((permission) => {
                        return {'id': permission.id}
                    });
                    this.permissionOriginal = this.role.permissions.map((permission) => {
                        return {'id': permission.id}
                    });
                }
                this.permissions = @this.permissions;
            },

            changePermission(permission_id){
                let index = this.permissionSelected.findIndex(permission => permission.id == permission_id);
                if(index == -1){
                    this.permissionSelected.push({'id': permission_id});
                }else{
                    this.permissionSelected.splice(index, 1);
                }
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

                    
                    selected = this.permissionSelected.filter( p => p.id == permission.id).length;
                    
                    // Agregar el permiso al grupo correspondiente
                    groupedPermissions[typeName].permissions.push({
                        action:action,
                        name: permission.name,
                        id: permission.id,
                        description: permission.description,
                        selected: selected > 0 ? true : false,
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

            selectAll(){
                this.permissionSelected = this.permissions.map((permission) => {
                    return {'id': permission.id}
                });
            },

            selectFiltered(){
                this.permissionSelected = this.permissionSelected.concat(this.permissionsFilteredAll.map((permission) => {
                    return {'id': permission.id}
                }))
                
                this.search = '';
            },

            clearAll(){
                this.permissionSelected = [];
            },

            updatePermission(){
                @this.updatePermission(this.name, this.guard, this.permissionSelected)
            },

            createRole(){
                @this.createRole(this.name, this.guard, this.permissionSelected)
            }
        }
    }
</script>