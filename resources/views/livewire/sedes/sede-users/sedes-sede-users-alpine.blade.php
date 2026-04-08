<script>
    function sedesSedeUsers(){
        return {
            sede: '',
            users: [],
            userSelecteds: [],

            inicio(){
                this.sede = @this.sede
                this.users = @this.users
                this.userSelecteds = @this.userSelecteds;

                this.users.forEach(user => {
                    if (this.userSelecteds.filter(u => u.id == user.id).length > 0) {
                        user.selected = true;
                    } else {
                        user.selected = false;
                    }
                });

                console.log(this.sede, this.users, this.userSelecteds);
                
            },
        }
    }
</script>