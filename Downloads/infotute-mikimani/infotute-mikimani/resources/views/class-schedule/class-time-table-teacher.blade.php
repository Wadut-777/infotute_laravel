@extends('layouts_new.master')
@section('title')
    Teacher Time Table
@endsection
@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/class schedule.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px;" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Teacher Time Table</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Teacher Time Table</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-8">
                        <form action="{{route('class-schedule-search')}}" method="get">
                            @csrf
                            <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label">Search Teacher</label>
                                <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary" style="margin-top: 18%">Retrieve</button>
                        </div>
                            </div>
                        </form>
                        </div>
                        <div align="right" class="col-md-4">
                            <a class="btn btn-primary" href="{{route("all-teacher-time-table")}}">View All</a>
                        </div>
                        @if ($show == 2)
                            <div align="right">
                                <button id="btn" class="btn btn-sm" style="background-color: green; color: white;  margin-top: 2%; margin-right: 3%">Print</button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @if ($show == 2)
                @foreach($sections as $section)
                    {!!  $section   !!}
                @endforeach
            @endif
        </div>
    </div>

@endsection

@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
<script>
    var path = "{{ route('search-teachers') }}";

    $( "#search" ).autocomplete({
        source: function( request, response ) {
            if(request.term.length > 2) {
                $.ajax({
                    url: path,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function (data) {
                        if(!data.length){
                            var result = [
                                {
                                    label: 'No matches found',
                                    value: response.term
                                }
                            ];
                            response(result);
                        }
                        else{
                            // normal response
                            response(data);
                        }
                    }
                });
            }
        },
        select: function (event, ui) {
            $('#search').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    let page = document.getElementsByClassName('page');

    btn.addEventListener('click', function(){
        console.log('aaaa');
        html2PDF(page, {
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
@endsection

