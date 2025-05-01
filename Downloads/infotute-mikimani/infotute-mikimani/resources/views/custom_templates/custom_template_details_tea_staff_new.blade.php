@extends('layouts_new.master')
@section('title')
    Custom Templates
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
                            <a href="javascript:void(0);" class="h3 author-name">{{$type}}</a>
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
            @if($type=='Teachers')
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="box">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-primary">
                                        <div class="panel-body tabs-menu-body">
                                            <div class="tab-content">
                                                {{--tab 1--}}
                                                <div class="tab-pane active " id="timingSet">
                                                    <div class="row">
                                                        <div class="col-md-12 col-lg-12">
                                                            <div class="card-header">

                                                                <a href="{{route('teacher_all_idcard',[$temp_id])}}" class="btn btn-primary btn-sm">view all</a>
                                                                <a href="{{route('teacher_all_idcard1',[$temp_id])}}" class="btn btn-primary btn-sm">print all</a>
{{--                                                                <a href="{{route('template-load',[$temp_id,"teachers","teachers"])}}" class="badge badge-secondary">Generate For Teachers</a>--}}
{{--                                                                <a href="{{$setUrl}}" class="badge badge-secondary">Generate For Section</a>--}}
                                                                @php $url =    route('template-image-save');
                                                                   // $domain =   $_SERVER['REQUEST_SCHEME']."://".$_SERVER['SERVER_NAME']."/api/";
                                                                   $domain =   "https"."://".$_SERVER['SERVER_NAME']."/api/";
                                                                    $width  =   $retrieveTemplate->width   ;
                                                                    $height  =   $retrieveTemplate->height ;
                                                                    $combine    =   "?url=".$domain."&temp_type=teachers&temp_id=$temp_id&width=$width&height=$height"
                                                                @endphp
                                                                @if($all)
                                                                    <a href="{{route('single-template')}}{{$combine}}">All Teachers</a>
                                                                @endif

                                                                @if($all)
                                                                    <a href="{{route('download-bulk-templates',[$temp_id,'teachers'])}}">Download All</a>
                                                                @endif
                                                                @can('delete-template-image-bulk')
                                                                    @if(!in_array('delete-template-image-bulk', \Illuminate\Support\Facades\Session::get('block_permissions')))     <i class="fa fa-trash" style="color: red" onclick="deleteImageBulk('teachers','{{$temp_id}}','')"></i>
                                                                    @endif
                                                                @endcan

                                                            </div>
                                                            <div class="box-body">
                                                                <div class="table-responsive">
                                                                    <table id="" class="table table-bordered data-table">
                                                                        <thead>
                                                                        <tr>
                                                                            <th class="wd-15p">Sl. No</th>
                                                                            <th class="wd-15p">Unique Id</th>
                                                                            <th class="wd-15p">Name</th>
                                                                            <th class="wd-20p">Actions</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @foreach($applications as $key=>$sinStd)
                                                                            <tr>
                                                                                <td>{{++$key}}</td>
                                                                                <td>{{$sinStd['id_no']}}</td>
                                                                                <td>{{$sinStd['first_name']}} {{$sinStd['middle_name']}} {{$sinStd['last_name']}}</td>
                                                                                <td>
                                                                                    @php
                                                                                        $url1    =   \App\Services\Admin::adminDetails();
                                                                                        $url    =   $url1->template_domain;
                                                                                        /*$url    =   \App\Services\Template::customTemplateUrl();*/
                                                                                        $type   =   "teacher";
                                                                                        $user_id    =   Hashids::encode($sinStd['id']);
                                                                                        $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";


                                                                                        $url    =   \App\Services\MyHelper::templateResult($temp_id,'image','teacher',$user_id);
                                                                                    $ext = pathinfo($url, PATHINFO_EXTENSION);
                                                                                    @endphp
                                                                                    @if($url<>null)
                                                                                        <a href="{{$url}}" target="_blank"><i class="fa fa-info-circle"></i></a>
                                                                                        {{--<a href="{{$url}}" target="_blank" download><i class="fa fa-download"></i></a>--}}
                                                                                        <a href="{{$url}}" download="{{$sinStd['id_no']}}.{{$ext}}" target="_blank"><i class="fa fa-download"></i></a>
                                                                                        <i class="fa fa-trash" style="color: red" onclick="deleteImage('teacher','{{$temp_id}}','{{Hashids::encode($sinStd['id'])}}')"></i>
                                                                                       {{-- <i class="fa fa-trash" style="color: red" onclick="deleteImage('student','{{$temp_id}}','{{Hashids::encode($sinStd['id'])}}')"></i>--}}
                                                                                    @else
                                                                                        @php $url =    route('template-get');
                                                                    $width  =   $retrieveTemplate->width  ;
                                                                    $height  =   $retrieveTemplate->height;
                                                                    $combine    =   "?&url=".$domain."&temp_type=teacher&temp_id=$temp_id&user_id=$user_id&width=$width&height=$height"
                                                                    /*$combine    =   $url.+"&temp_type=student&temp_id=$temp_id&user_id=$user_id"*/

                                                                                        @endphp
                                                                                        <a href="{{route('single-template')}}{{$combine}}">Generate</a>
                                                                                        <a href="{{route('vue-fabric-edit').'#/'}}{{$combine}}">Generate2</a>
                                                                                    @endif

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

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @elseif($type=='Staffs')
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12" >
                        <div class="box">
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="panel panel-primary">
                                            <div class="panel-body tabs-menu-body">
                                                <div class="tab-content">
                                                    {{--tab 1--}}
                                                    <div class="tab-pane active " id="timingSet">
                                                        <div class="row">
                                                            <div class="col-md-12 col-lg-12">
                                                                <div class="card-header">

                                                                    <a href="{{route('staff_all_idcard',[$temp_id])}}" class="btn btn-primary btn-sm">view all</a>
                                                                    <a href="{{route('staff_all_idcard1',[$temp_id])}}" class="btn btn-primary btn-sm">print all</a>
{{--                                                                    <a href="{{route('template-load',[$temp_id,"staffs","staffs"])}}" class="badge badge-secondary">Generate For Staffs</a>--}}
                                                                    {{--                                                                <a href="{{$setUrl}}" class="badge badge-secondary">Generate For Section</a>--}}
                                                                    @php $url =    route('template-image-save');
                                                                  //  $domain =   $_SERVER['REQUEST_SCHEME']."://".$_SERVER['SERVER_NAME']."/api/";
                                                                  $domain =   "https"."://".$_SERVER['SERVER_NAME']."/api/";
                                                                    $width  =   $retrieveTemplate->width   ;
                                                                    $height  =   $retrieveTemplate->height ;
                                                                    $combine    =   "?url=".$domain."&temp_type=staffs&temp_id=$temp_id&width=$width&height=$height"
                                                                    @endphp
                                                                    @if($all)
                                                                        <a href="{{route('single-template')}}{{$combine}}">All Staffs</a>
                                                                    @endif

                                                                    @if($all)
                                                                        <a href="{{route('download-bulk-templates',[$temp_id,'staffs'])}}">Download All</a>
                                                                    @endif
                                                                    @can('delete-template-image-bulk')
                                                                        @if(!in_array('delete-template-image-bulk', \Illuminate\Support\Facades\Session::get('block_permissions')))     <i class="fa fa-trash" style="color: red" onclick="deleteImageBulk('staffs','{{$temp_id}}','')"></i>
                                                                        @endif
                                                                    @endcan

                                                                </div>
                                                                <div class="box-body">
                                                                    <div class="table-responsive">
                                                                        <table id="" class="table table-bordered data-table">
                                                                            <thead>
                                                                            <tr>
                                                                                <th class="wd-15p">Sl. No</th>
                                                                                <th class="wd-15p">Unique Id</th>
                                                                                <th class="wd-15p">Name</th>
                                                                                <th class="wd-20p">Actions</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            @foreach($applications as $key=>$sinStd)
                                                                                <tr>
                                                                                    <td>{{++$key}}</td>
                                                                                    <td>{{$sinStd['id_no']}}</td>
                                                                                    <td>{{$sinStd['first_name']}} {{$sinStd['middle_name']}} {{$sinStd['last_name']}}</td>
                                                                                    <td>
                                                                                        @php
                                                                                            $url1    =   \App\Services\Admin::adminDetails();
                                                                                            $url    =   $url1->template_domain;
                                                                                            /*$url    =   \App\Services\Template::customTemplateUrl();*/
                                                                                            $type   =   "staff";
                                                                                            $user_id    =   Hashids::encode($sinStd['id']);
                                                                                            $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";


                                                                                            $url    =   \App\Services\MyHelper::templateResult($temp_id,'image','staff',$user_id);
                                                                                        $ext = pathinfo($url, PATHINFO_EXTENSION);
                                                                                        @endphp
                                                                                        @if($url<>null)
                                                                                            <a href="{{$url}}" target="_blank"><i class="fa fa-info-circle"></i></a>
                                                                                            <a href="{{$url}}" target="_blank" download="{{$sinStd['id_no']}}.{{$ext}}"><i class="fa fa-download"></i></a>
                                                                                            <i class="fa fa-trash" style="color: red" onclick="deleteImage('staff','{{$temp_id}}','{{Hashids::encode($sinStd['id'])}}')"></i>
                                                                                            {{-- <i class="fa fa-trash" style="color: red" onclick="deleteImage('student','{{$temp_id}}','{{Hashids::encode($sinStd['id'])}}')"></i>--}}
                                                                                        @else
                                                                                            @php $url =    route('template-get');
                                                                    $width  =   $retrieveTemplate->width  ;
                                                                    $height  =   $retrieveTemplate->height;
                                                                    $combine    =   "?&url=".$domain."&temp_type=staff&temp_id=$temp_id&user_id=$user_id&width=$width&height=$height"
                                                                    /*$combine    =   $url.+"&temp_type=student&temp_id=$temp_id&user_id=$user_id"*/

                                                                                            @endphp
                                                                                            <a href="{{route('single-template')}}{{$combine}}">Generate</a>
                                                                                            <a href="{{route('vue-fabric-edit')}}{{$combine}}">Generate2</a>
                                                                                        @endif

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

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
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
                                <div class="box">
                                    <div class="box-header">
                                        <h3 class="box-title">Available TimeSet</h3>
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

        function deleteImage(type,template,type_id){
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
        function deleteImageBulk(type,template,type_id){
            if (confirm("Do you want to delete")) {
                $.ajax({
                    method: "delete",
                    url: '/api/custom-image-delete-bulk',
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

