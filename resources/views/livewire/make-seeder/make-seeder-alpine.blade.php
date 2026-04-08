<script>
    function makeSeeder(){
        return {

            inicio(){
                
            },

            makeSeeder(){
                loader(true)
                @this.generateSeeder().then( () => {
                    loader(false)
                    toast({'title': 'SEEDER GENERADO', 'icon':'success'})
                })
                    
            }
        }
    }
</script>