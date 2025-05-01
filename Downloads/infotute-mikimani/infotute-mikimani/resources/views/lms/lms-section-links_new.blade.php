@extends('layouts_new.master')

@section('title')
    LMS Online Class Link
@endsection

@section('custom-css')
    <style>
        .subjectCard:hover {
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/bigbluebutton.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Learning Management System</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("section-links")}}">LMS</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Link</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            @can("lms-write")
                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="classTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary" style="text-align: center">
                                            <tr>
                                                <th class="wd-15p">Sl</th>
                                                <th class="wd-15p">Section</th>
                                                <th class="wd-15p">Code</th>
                                                <th class="wd-25p">Link</th>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            @foreach($allSections as $key=>$section)
                                                <tr id="section{{$section->id}}">
                                                    <td>{{ ++$key }}</td>
                                                    <td>
                                                        <span>{{$section->name}}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{$section->code}}</span>
                                                    </td>
                                                    <td>
                                                        <input type="text" value="{{$section->link}}" class="form-control" data-sess-section-id="{{ $section->accSectionId }}"  onblur="updateSectionLink(this)">
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan

        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        function updateSectionLink(xx) {
            let sectionLink    =   $(xx).val();
            let sessSectionId  =   $(xx).data('sess-section-id');
            if(sectionLink!=="") {
                $.ajax({
                    method: "PUT",
                    url: "{{route('update-section-online-class-link')}}",
                    dataType: "json",
                    data: {
                        sessSectionId: sessSectionId,
                        sectionLink: sectionLink,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status === "success") {
                            alert(response.message);
                        } else if (response.status === "error") {
                            alert(response.message);
                        } else if (response.status === "errors") {
                            alert($.each(response.errors, function (k, v) {
                                v;
                            }));
                        } else {
                            //
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        $(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }

                var mytype  =   '{{\Illuminate\Support\Facades\Session::get('acc_type')}}';
                if (mytype==""){
                    mytype  =   "class";
                }
                $('#deptNav').removeClass("active show");
                $('#deptNav_link').removeClass("active show");
                $('#courseNav').removeClass("active show");
                $('#courseNav_link').removeClass("active show");
                $('#specialNav').removeClass("active show");
                $('#specialNav_link').removeClass("active show");
                $('#subNav').removeClass("active show");
                $('#subNav_link').removeClass("active show");
                $('#classNav').removeClass("active show");
                $('#classNav_link').removeClass("active show");
                if (mytype=="dept"){
                    $('#deptNav').addClass("active show");
                    $('#deptNav_link').addClass("active show");
                }
                else if (mytype=="course"){
                    $('#courseNav').addClass("active show");
                    $('#courseNav_link').addClass("active show");
                }
                else if (mytype=="special"){
                    $('#specialNav').addClass("active show");
                    $('#specialNav_link').addClass("active show");
                }
                else if (mytype=="subject"){
                    $('#subNav').addClass("active show");
                    $('#subNav_link').addClass("active show");
                }
                else if (mytype=="class"){
                    $('#classNav').addClass("active show");
                    $('#classNav_link').addClass("active show");
                }
                else{

                }


            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });
    </script>
@endsection
