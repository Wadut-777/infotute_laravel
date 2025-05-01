<html>
<head>
    <title></title>
</head>
<body>
<button type="button" class="btn btn-success" onclick="PopUp()">click me</button>
<button type="button" class="btn btn-success" onclick="PopUp2()">click me2</button>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>

    function PopUp() {

            Swal.fire({
                title: 'Do you want to merge with parent?',
                text:'Student Name' + 'Unique Id',
                showCancelButton: true,
                confirmButtonText: 'Yes,Merge',
                imageUrl: 'https://unsplash.it/400/200',
                imageWidth: 50,
                imageHeight: 50,
                imageAlt: 'Custom image',
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    Swal.fire('Merge Successfully', '', 'success')
                }
            })

    }
    function PopUp2() {

        Swal.fire(
            'Good job!',
            'You clicked the button!',
            'success'
        )

    }
</script>
</body>
</html>
