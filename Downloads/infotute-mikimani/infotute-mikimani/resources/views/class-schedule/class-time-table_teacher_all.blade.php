<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Document</title>
    <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>
</head>
<body>
<div class="content-area">
    <div class="container-fluid">
        <div align="right">
            <button id="btn" class="btn btn-sm" style="background-color: green; color: white;  margin-top: 2%; margin-right: 3%">Print</button>
        </div>
        @if ($show == 1)
            <div class="pages pages-2" style="">
            @foreach($sections as $section)
                {!!  $section   !!}
            @endforeach
            </div>
        @endif
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
<script>
    let pages = document.getElementsByClassName('pages');

    btn.addEventListener('click', function(){
        console.log('aaaa');
        html2PDF(pages, {
            jsPDF: {unit: 'pt', format: 'a4', orientation: 'Landscape'},
            margin: {top: 15, right: 15, bottom: 15, left: 15,},
            imageQuality: 1,
            html2canvas: {
                dpi: 150,
                scale:2,
                letterRendering: true,
                useCORS: true
            },
            autoResize: true,
            imageType: 'image/jpeg',
            output: './pdf/generate.pdf'
        })
    });
</script>
</body>
</html>


