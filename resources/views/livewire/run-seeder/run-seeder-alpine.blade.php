<script>
    function runSeeder(){
        return {

            inicio(){
                
            },

            runSeeder(){
                loader(true)
                @this.runSeeder().then( () => {
                    loader(false)
                    toast({'title': 'SEEDER EJECUTADO', 'icon':'success'})
                })
                    
            }
        }
    }
</script>