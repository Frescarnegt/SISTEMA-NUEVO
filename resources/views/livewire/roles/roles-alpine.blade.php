<script>
    function roles(){
        return {
            roles: [],
            permissions: [],
            users: [],

            inicio(){
                this.roles = @this.roles;
                this.permissions = @this.permissions;
                this.users = @this.users;

                console.log(this.users);
                
                groupedPermissions = {};

                // Iterar sobre los permisos
                this.permissions.forEach(permission => {
                    const parts = permission.name.split('.');
                    const typeName = parts[0];
                    const type = parts[1];
                    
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
                        action:type,
                        name: permission.name,
                        id: permission.id,
                        description: permission.description,
                    });
                });

                // Convertir el objeto a un array
                this.permissions = Object.values(groupedPermissions);
            },
        }
    }
</script>