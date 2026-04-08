<script>
    function search_{{ $unique }}(){
        return {
            data: [],
            model_name: '',
            name: '',
            search: '',
            optionsVisible: false,
            selected:{
                id: '',
                name: ''
            },
            selected_name: '',
            id_selected: '',
            form:{},

            inicio(){
                this.data = @this.data
                this.id_selected = @this.id_selected

                if(this.id_selected != null){
                    this.selected = this.data.find(item => item.id == this.id_selected)
                    this.selected_name = this.selected.name
                }

                this.model_name = @this.model_name
                this.name = @this.name
                this.filteredData
            },

            hideOptions(){
                this.optionsVisible = false
                this.selected_name = this.selected.name
                this.search = ''
            },

            showOptions(){
                this.optionsVisible = true
                this.search = ''
            },

            get filteredData(){
                if(this.selected.name != this.selected_name){
                    this.selected_name = ''
                }
                return this.data.filter(item => item.name.toLowerCase().includes(this.search.toLowerCase()))
            },

            selectItem(item){
                @this.dispatch('item-selected',{modelo_emit: [this.model_name, item.id]})
                this.selected = item
            },

            store(){
                loader(true)
                @this.store(this.form).then(record =>  {
                    record
                    item = {
                        id: record.id,
                        name: record.name
                    }
                    toast({'title': '{{ __("Record saved successfully") }}', 'icon':'success'})
                    this.form = {}
                    this.inicio()
                    this.selectItem(item)
                    this.hideOptions()
                    loader(false)
                })
            },
        }
    }
</script>