<div x-data="sedesSedeUsers()" x-init="inicio()" class="row">

    <template x-for="user in users" :key="user.id">
        <div class="col-12 col-md-4 mb-3">
            <div class="form-check">
                <input 
                    name="usersSelected[]"
                    class="form-check-input" 
                    type="checkbox" 
                    :value="user.id"
                    :checked="user.selected"
                >
                <label class="form-check-label" :for="'user-'+user.id" x-text="user.name"></label>
            </div>
        </div>

    </template>

    
    @include("livewire.sedes.sede-users.sedes-sede-users-alpine")
</div>