@if(session('success'))
    Swal.fire(
    'Good job!',
    '{{session('success')}}',
    'success'
    )
@endif
@if(session('error'))
    Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '{{session('error')}}',
    })
@endif
@if(session('fail'))
    Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '{{session('fail')}}',
    })
@endif
