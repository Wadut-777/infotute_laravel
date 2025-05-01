@extends('layouts_new.master')

@section('title')
    Link Class Subjects
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Link Subject Students</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic')}}">Class/Sem/Year</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Link Subject</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Students</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-header box bb-2 border-warning">
                    <div class="row">
                        <div class="col-4">
                            <h4> Class : <b>{{$ClassName}}</b> </h4>
                        </div>
                        <div align="right">
                            <button id="btn" class="btn btn-sm" style="background-color: green; color: white;">Print</button>
                    </div>
                </div>
                </div>
                <div class="box-body pt-0">
                    <div class="page page-2" {{--style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black"--}}>
                    @foreach($AllSection as $key=>$section)
                        <h4>{{$section->name}}</h4>
                        @foreach($section->stu as $subject)
                                <h4>Subject : <b>{{$subject['subject_name']}}</b></h4>
                                <div class="table-responsive">
                            <table id="" class="table export_functions table-bordered table-hover nowrap margin-top-10 w-p100 ">
                                <thead class="bg-secondary" style="text-align:center">
                                <tr>
                                    <th class="wd-15p">Sl No.</th>
                                    <th class="wd-15p">Roll No.</th>
                                    <th class="wd-15p">Unique Id</th>
                                    <th class="wd-15p">Name</th>
                                </tr>
                                </thead>
                                <tbody style="text-align:center">
                                @php $sl = 0; @endphp
                                @foreach($subject['student'] as $std)
                                    @php $sl++  @endphp
                                    <tr>
                                    <td>{{$sl}}</td>
                                    <td><span>{{$std['roll_number']}}</span></td>
                                    <td><span>{{$std['id_no']}}</span></td>
                                    <td><span>{{$std['std_full_name']}}</span></td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endforeach
                    @endforeach
                    </div>
                </div>
        </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
    <script>
        let page = document.getElementsByClassName('page');

        btn.addEventListener('click', function(){
            console.log('aaaa');
            html2PDF(page, {
                jsPDF: {unit: 'pt', format: 'a4',},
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
            });
        });
    </script>
@endsection
