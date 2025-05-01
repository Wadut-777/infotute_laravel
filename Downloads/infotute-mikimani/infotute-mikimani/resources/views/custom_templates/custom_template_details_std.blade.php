@extends('layouts_new.master')
@section('title')
    Student Custom Templates
@endsection
@section('custom-css')
    <style>

    </style>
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
                            <a href="javascript:void(0);" class="h3 author-name">Template Details</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("custom-templates")}}">Custom Template</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Template Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h3 style="margin-left: 5%">{{$retrieveTemplate->name}}</h3>
                                </div>
                                <div class="col-md-4">
                                    <form action="{{route('template-search-student',$tid)}}" method="get">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Search Student Name</label>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" name="unique_id" value="{{--{{$unique_id}}--}}" class="typeahead form-control" id="search" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <button class="btn btn-primary" style="">Retrieve</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body">
                                    <div class="tab-content">
                                        {{--tab 1--}}
                                        <div class="tab-pane active " id="timingSet">
                                            <div class="row">
                                                <div class="col-md-12 col-lg-12">
                                                    <div class="card-body">
                                                        @if($applicable=="student")
                                                            <div class="table-responsive">
                                                                <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="wd-15p">Sl. No</th>
                                                                        <th class="wd-15p">Unique Id</th>
                                                                        <th class="wd-15p">Name</th>
                                                                        <th class="wd-15p">Class-Section</th>
                                                                        @foreach($dynamicField as $df)
                                                                            <th class="wd-15p">{{$df->label_name}}</th>
                                                                        @endforeach
                                                                        @if($retrieveTemplate->type=="tc")
                                                                            <th class="wd-15p">Status</th>
                                                                        @endif
                                                                        <th class="wd-20p">Actions</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @foreach($applications as $key=>$sinStd)
                                                                        <tr>
                                                                            <td>{{++$key}}</td>
                                                                            <td>{{$sinStd['id_no']}}</td>
                                                                            <td>{{$sinStd['first_name']}} {{$sinStd['last_name']}}</td>
                                                                            <td>{{$sinStd['class_section']}}</td>
                                                                            @foreach($dynamicField as $df)
                                                                                <td>
                                                                                    @php
                                                                                        $data =   \App\Services\MyHelper::getUserDyFdLabelValue('student',$sinStd['id'],$df->label_name)
                                                                                    @endphp
                                                                                    {{$data}}
                                                                                </td>
                                                                            @endforeach
                                                                            @if($retrieveTemplate->type=="tc")
                                                                                <td>
                                                                                    <span>{{$sinStd['status']}}</span>

                                                                                    <li style="list-style-type: none;" class="dropdown">
                                                                                        <span data-status="{{$sinStd['status']}}" data-bs-toggle="dropdown" @if($sinStd['status']=="active") class="fa fa-eye  text-success" @else class="fa fa-eye-slash text-danger" @endif id="user{{ $sinStd['id_no'] }}"></span>
                                                                                        <div class="dropdown-menu dropdown-menu-end">
                                                                                            <a class="dropdown-item clsStudent" data-value="{{$sinStd['id']}}" data-user="student" data-status="{{$sinStd['status']}}" data-student="{{ $sinStd['id_no'] }}"  data-type="tc">TC</a>
                                                                                            <a class="dropdown-item clsStudent" data-value="{{$sinStd['id']}}" data-user="student" data-status="{{$sinStd['status']}}" data-student="{{ $sinStd['id_no'] }}"  data-type="dropout">DropOut</a>
                                                                                            <a class="dropdown-item clsStudent"  data-student="{{ $sinStd['id_no'] }}" data-value="{{$sinStd['id']}}" data-user="student" @if($sinStd['status']=="active") data-status="deactive" @else data-status="active" @endif @if($sinStd['status']=="active") data-type="deactive" @else data-type="active" @endif>@if($sinStd['status']=="active") Deactive @else Active @endif</a>
                                                                                        </div>
                                                                                    </li>
                                                                                </td>
                                                                            @endif
                                                                            <td>
                                                                                @php
                                                                                    $url1    =   \App\Services\Admin::adminDetails();
                                                                                    $url    =   $url1->template_domain;
                                                                                    /*$url    =   \App\Services\Template::customTemplateUrl();*/
                                                                                    $type   =   "student";
                                                                                    $user_id    =   Hashids::encode($sinStd['id']);
                                                                                    $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";


                                                                                    $url    =   \App\Services\MyHelper::templateResult($temp_id,'image','student',$user_id)
                                                                                @endphp
                                                                                @if($url<>null)
                                                                                    <a href="{{$url}}" target="_blank"><i class="fa fa-info-circle"></i></a>
                                                                                    <a href="{{$url}}" target="_blank" download><i class="fa fa-download"></i></a>

                                                                                    <i class="fa fa-trash" style="color: red" onclick="deleteImage('student','{{$temp_id}}','{{Hashids::encode($sinStd['id'])}}')"></i>
                                                                                    <form action="{{route('download-template-detail')}}" method="post">
                                                                                        @csrf
                                                                                        <input type="hidden" value="{{$url}}" name="url">
                                                                                        <input type="hidden" value="{{$user_id}}" name="student_id">
                                                                                        <button class="btn btn-sm" type="submit" target="_blank" style="background-color: green; color: white">Download</button>
                                                                                    </form>
                                                                                @else
                                                                                    @php $url =    route('template-get');
                                                                    $combine    =   "?url=".$full_url."&temp_type=student&temp_id=$temp_id&user_id=$user_id&width=$retrieveTemplate->width&height=$retrieveTemplate->height";
                                                                    /*$combine    =   "?url=".$domain."&temp_type=student&temp_id=$temp_id&user_id=$user_id&width=$retrieveTemplate->width&height=$retrieveTemplate->height";*/
                                                                    /*$combine    =   $url.+"&temp_type=student&temp_id=$temp_id&user_id=$user_id"*/

                                                                                    @endphp
                                                                                    <a href="{{route('single-template')}}{{$combine}}">Generate</a>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="myInfoTimingSet" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="">View</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Category Name: </label>
                                    <span id="viewSetName"></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Description: </label>
                                    <span class="block" id="viewSetDescription"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="table-responsive">
                                    <table class="table card-table table-vcenter text-nowrap" id="viewTimeSetTable1">
                                        <thead style="font-weight: bold">
                                        <tr>
                                            <th>Period Name</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Break</th>
                                        </tr>
                                        </thead>
                                        <tbody id="viewTimeSetTable">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- new Modal -->
    <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="">Create Set</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('save-new-custom-template')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="template_name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Type</label>
                                    <select name="template_type" id="" class="form-control" required>
                                        <option value="" hidden selected>Select</option>
                                        <option value="certificate">Certificate</option>
                                        <option value="id_card">Id Card</option>
                                        <option value="transcript">Transcript</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Applicable</label>
                                    <select name="template_applicable" id="" class="form-control" required>
                                        <option value="student">Student</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                        <option value="parent">Parent</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- edit Modal -->
    <div class="modal fade" id="myEditTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><b>Edit Set</b></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('update-timing-set')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <b>Category Name</b>
                                    <input type="text" class="form-control" name="editSetName" id="editSetName" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <b>Description</b>
                                    <textarea name="editSetDescription" id="editSetDescription" cols="30" rows="2" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Available TimeSet</h3>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-condensed" id="editTimeSetTable1">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Break</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="editTimeSetTable">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="badge badge-primary" id="editNewSet"> + Add New Set</span>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="editTimeSetId" name="editTimeSetId">
                        <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

    <script>
        var path = "{{ route('search-students') }}";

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

        function deleteCustomTemplate(tId){
            var c   =  confirm('Deleting this Template will delete all generated User Templates. Do you want to delete ? ');
            var templateId  =   tId;
            if (c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-custom-template')}}",
                    dataType  : "json",
                    data: {
                        templateId  :  templateId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==='success'){
                            $('#singleCustomTemplate'+templateId).remove();
                        }
                        else {
                            console.log('error');
                        }

                    }
                });
            }
        }

        function deleteImage(type,template,type_id) {
            if (confirm("Do you want to delete")) {
                $.ajax({
                    method: "delete",
                    url: '/api/custom-image-delete',
                    dataType: "json",
                    data: {
                        type: type,
                        template: template,
                        type_id: type_id,
                    },
                    beforeSend: function () {
                        // console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            alert('deleted');
                            location.reload();
                        }
                    }
                });
            }
        }

        $(function(){

            $(".clsStudent").on("click",function () {
                console.log($(this).data('student'));
                console.log($(this).text());
                let unique_id  =   $(this).data('student');
                let status     =   $(this).data('status');
                let type     =   $(this).data('type');
                axios({
                    method  : 'patch',
                    url     : "{{route('update-user-status')}}",
                    data  : {
                        unique_id  :  unique_id,
                        status     :   status,
                        type        :   type,
                    },
                })
                    .then(function (response) {
                        if (response.data.status=="success"){
                            $('#user'+unique_id).removeClass();
                            $('#user'+unique_id).data('status',response.data.login_status);
                            if(response.data.login_status=="active"){
                                $('#user'+unique_id).addClass('fa fa-eye clsStudent text-success');
                            }
                            else{
                                $('#user'+unique_id).addClass('fa fa-eye-slash clsStudent text-danger');
                            }
                            location.reload();
                        }
                    })
                    .catch(function (error) {

                    });
            });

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
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>

@endsection

