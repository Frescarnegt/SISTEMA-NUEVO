<div x-data="clienteImport()" x-init="inicio()" class="">

    <form action="{{ route('clientes.import.file') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file"  class="form-control" accept=".xlsx"  required>
        <button class="btn btn-primary" x-on:click="importClientes()">
            Importar Clientes
        </button>
    </form>
    
    
    @include("livewire.Clientes.cliente-import.cliente-import-alpine")
</div>