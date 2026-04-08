Livewire.on('showToast', (object) => {

    if(typeof object === 'object'){
        title = object.title ?? 'TOAST TITLE' 
        icon = object.icon ?? 'success'
        time = object.time ?? 3500
    }else{
        title = object
        icon = 'success'
        time = 3500
    }
    
    var Toast = Swal.mixin({
        background: '#1A1C2B',
        color: '#fff',
        customClass: {
            container: "my-swal-container ",
        },
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: time,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    Toast.fire({
        icon: icon,
        title: title
    })
});

function toast(object){
    Livewire.dispatch('showToast', object)
}