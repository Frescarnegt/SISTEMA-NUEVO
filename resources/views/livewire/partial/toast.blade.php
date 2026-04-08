<div>

    <script>
        const Toast = Swal.mixin({
            background: '#1A1C2B',
            color: '#fff',
            customClass: {
                container: "my-swal-container ",
            },
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: '{{ $icon }}',
            title: '{{ $title }}'
        })
    </script>
</div>
