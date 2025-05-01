@extends('layouts_new.master')
@section('title')
    Custom Templates
@endsection
@section('custom-css')
    <style>
        #c {
            border: 1px solid;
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Templates</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Custom Template</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Custom Template</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="box">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="panel panel-primary">
                                    <div class="panel-body tabs-menu-body">
                                        <div class="tab-content">
                                            {{--tab 1--}}
                                            <div class="tab-pane active " id="timingSet">
                                                <div class="row">
                                                    <div class="col-md-12 col-lg-12">
                                                        {{--@can('class-schedule-write')
                                                            @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#teacherDynamicFields">
                                                                    <i class="glyphicon glyphicon-edit"></i>
                                                                    <div class="d-inline pt-1">Teacher Fields</div>
                                                                </button>&nbsp;&nbsp;
                                                            </div>
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#staffDynamicFields">
                                                                    <i class="glyphicon glyphicon-edit"></i>
                                                                    <div class="d-inline pt-1">Staff Fields</div>
                                                                </button>&nbsp;&nbsp;
                                                            </div>
                                                            <div class="col-4">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#studentDynamicFields">
                                                                    <i class="glyphicon glyphicon-edit"></i>
                                                                    <div class="d-inline pt-1">Student Fields</div>
                                                                </button>&nbsp;&nbsp;
                                                            </div>
                                                            <div class="col-4" align="right">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewTimingSet">
                                                                    <i class="glyphicon glyphicon-edit"></i>
                                                                    <div class="d-inline pt-1">New Template</div>
                                                                </button>&nbsp;&nbsp;
                                                            </div>
                                                        </div>
                                                        {{--@endif
                                                    @endcan--}}

                                                        <div class="box-body">
                                                            <div class="table-responsive">
                                                                <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                    <thead class="bg-secondary" style="text-align:center">
                                                                    <tr>
                                                                        <th class="wd-15p">Sl. No</th>
                                                                        <th class="wd-15p">Name</th>
                                                                        <th class="wd-20p">Type</th>
                                                                        <th class="wd-20p">Applicable</th>
                                                                        <th class="wd-20p">Height</th>
                                                                        <th class="wd-20p">Width</th>
                                                                        <th class="wd-20p">Generate with blank data</th>
                                                                        @role("super_admin")
                                                                        <th class="wd-15p">Compress (40%)</th>
                                                                        @endrole
                                                                        <th class="wd-15p">Action</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @foreach($allCustomTemplates as $key=>$sinTemp)
                                                                        <tr id="singleCustomTemplate{{$sinTemp->id}}">
                                                                            <td>{{++$key}}</td>
                                                                            <td>{{$sinTemp->name}}</td>
                                                                            <td>{{$sinTemp->type}}</td>
                                                                            <td>{{$sinTemp->applicable}}</td>
                                                                            <td>{{$sinTemp->height}}</td>
                                                                            <td>{{$sinTemp->width}}</td>
                                                                            <td>

                                                                                <div class="box-controls pull-right">
                                                                                    <label class="switch switch-border switch-success mt-2 p-1">
                                                                                        <input type="checkbox" @if($sinTemp->empty_generate==1) checked @endif class="changeStatus" onchange="changeStatus(this,'{{$sinTemp->id}}')" data-group-id="{{ $sinTemp->id }}">
                                                                                        <span class="switch-indicator"></span>
                                                                                        <span class="switch-description"></span>
                                                                                    </label>

                                                                                </div>
                                                                            </td>
                                                                            @role("super_admin")
                                                                            <td>
                                                                                @if($sinTemp->compressed_at==null)
                                                                                    <a href="{{route('template-image-compress',[$sinTemp->id])}}">Compress</a>
                                                                                @else
                                                                                    {{\Carbon\Carbon::parse($sinTemp->compressed_at)->format('d-m-Y H:i:s')}}
                                                                                @endif
                                                                                    @can('delete-template-image-bulk')
                                                                                        @if(!in_array('delete-template-image-bulk', \Illuminate\Support\Facades\Session::get('block_permissions')))     <i class="fa fa-trash" style="color: red" onclick="deleteImageBulk('template','{{Hashids::encode($sinTemp->id)}}','')"></i>
                                                                                        @endif
                                                                                    @endcan

                                                                            </td>
                                                                            @endrole
                                                                            <td>
                                                                                @php
                                                                                    // $url1    =   \App\Services\Admin::adminDetails();
                                                                                    // $url    =   $url1->template_domain;
                                                                                    $type   =  null;
                                                                                    if($sinTemp->json_name<>null){
                                                                                        $type   =   "edit";
                                                                                    }
                                                                                    else{
                                                                                        $type   =   "new";
                                                                                    }

                                                                                    $temp_id    =   Hashids::encode($sinTemp->id);
                                                                                @endphp
                                                                                @if($type=="edit")
                                                                                    <a href="{{route('template-detail',[Hashids::encode($sinTemp->id)])}}" class=""><i class="fa fa-user"></i></a>
                                                                                @endif

                                                                                @if($sinTemp->json_name<>null)
                                                                                    <a href="{{asset('storage/custom_templates/templates/'.$sinTemp->json_name)}}" target="_blank" class="">Json</a>
                                                                                @endif
                                                                                @if($sinTemp->image_name<>null)
                                                                                    <a href="{{asset('storage/custom_templates/templates/'.$sinTemp->image_name)}}" target="_blank" class="">Image</a>
                                                                                @endif


                                                                                {{-- @php
                                                                                    $setUrl     =   $url."?type=$type&tempid=$temp_id";
                                                                                @endphp --}}
                                                                                @if($type=="new")
                                                                                        @php $url =    route('template-post');
                                                                    $combine    =   "?&url=".$url."&temp_type=new&temp_id=$temp_id&user_id=&width=$sinTemp->width&height=$sinTemp->height"
                                                                                        @endphp
                                                                                        <a href="{{route('single-template')}}{{$combine}}">New</a>
                                                                                    <a href="{{route('vue-fabric-edit').'#/'}}{{$combine}}">New2</a>
{{--                                                                                    <a href="{{ route('templates_editor') }}?template_id={{$temp_id}}" target="_blank" class="">New</a>&nbsp;--}}

                                                                                @elseif($type=="edit")
                                                                                        @php $url =    route('template-get');
                                                                                        $temp_id    =   \Vinkla\Hashids\Facades\Hashids::encode($sinTemp->id);
                                                                    $combine    =   "?url=".$url."&temp_type=student&temp_id=$temp_id&user_id=$user_id"

                                                                                        @endphp
                                                                                        <a href="{{route('single-template')}}{{$combine}}">Sample</a>
                                                                                        @php $url =    route('template-post');
                                                                                            $urlGet =    route('template-get');
                                                                    $combine    =   "?&url=".$url."&temp_type=edit&temp_id=$temp_id&user_id=&urlGet=$urlGet&width=$sinTemp->width&height=$sinTemp->height"
                                                                                        @endphp
                                                                                        <a href="{{route('single-template')}}{{$combine}}">Edit</a>
                                                                                    <a href="{{ url('/vue-fabric-editor#/')}}{{$combine}}">Edit2</a>
{{--                                                                                    <a href="{{ route('templates_edit') }}?template_id={{$temp_id}}" target="_blank" class="">Edit</a>&nbsp;--}}
                                                                                @else
                                                                                    <a href="">other</a>
                                                                                @endif


                                                                                <i class="glyphicon glyphicon-trash" onclick="deleteCustomTemplate('{{$sinTemp->id}}')" style="color: red"></i>
                                                                                <i class="glyphicon glyphicon-file" onclick="uploadCustomTemplate('{{$sinTemp->id}}')" style="color: red" data-bs-toggle="modal" data-bs-target="#fileUploadModal"></i>
                                                                                <a class="tooltip-toggle checktemp" data-temp="{{$sinTemp->id}}" data-tooltip="Add Class" data-bs-toggle="modal" data-bs-target="#addPayerModal"><i class="glyphicon glyphicon-plus"></i></a>&nbsp;
                                                                               {{-- @if($type=="edit")
                                                                                    <form action="{{ route('generate_template_user') }}" method="GET" target="_blank">
                                                                                        @csrf
                                                                                        <input  hidden type="text" name="template_id" value="{{ $temp_id }}" required>
                                                                                        <input  hidden type="text" name="user_id" value="1" required>
                                                                                        <button type="submit" class="btn btn-primary">GENERATE</button>
                                                                                    </form>
                                                                                @endif--}}
                                                                                {{--@php
                                                                                    $type   =   "student";
                                                                                    $user_id    =   6;
                                                                                    $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";
                                                                                @endphp
                                                                                <a href="{{$setUrl}}" target="_blank">Student</a>--}}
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
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addPayerModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" action="{{route('add-classes')}}">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black;">Add Class</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">Class</label>
                            <select id="e2" class="form-select select2 " name="class[]" aria-label="Default select example" multiple style="width: 100%">
                                @foreach($classes as $class)
                                    <option value="{{$class->id}}">{{$class->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkbox2">
                            <label class="form-check-label" for="checkbox2">Select All</label>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <input type="hidden" name="temp_id" id="temp" value="">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="fileUploadModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('template-json-upload')}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Upload Json</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-control">
                            <label for="template_json">Json</label>
                            <input type="file" name="template_json" id="template_json" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="template_id" name="template_id" value="">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--<div class="modal fade" id="myInfoTimingSet" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md " role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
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
    </div>--}}

    <!-- new Modal -->
    <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="" style="color: black">Create New Template</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{route('save-new-custom-template')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Name</label>
                                    <input type="text" class="form-control" name="template_name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Type</label>
                                    <select name="template_type" id="" class="form-control select2" required style="width: 100%">
                                        <option value="" hidden selected>Select</option>
                                        <option value="certificate">Certificate</option>
                                        <option value="id_card">Id Card</option>
                                        <option value="transcript">Transcript</option>
                                        <option value="tc">TC</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Applicable</label>
                                    <select name="template_applicable" id="" class="form-control select2 gradingsAss" required style="width: 100%">
                                        <option value="student">Student</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                        <option value="parent">Parent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 allstudent">
                                <div class="form-group">
                                <label class="text-success form-label">Class</label>
                                <select id="e1" class="form-select select2 " name="class[]" aria-label="Default select example" multiple style="width: 100%">
                                    @foreach($classes as $class)
                                        <option value="{{$class->id}}">{{$class->name}}</option>
                                    @endforeach
                                </select>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                    <label class="form-check-label" for="checkbox">Select All</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Width (only integer pixel)</label>
                                    <input type="text" class="form-control onlyNumeric" name="template_width" value="640" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Height (only integer pixel)</label>
                                    <input type="text" class="form-control onlyNumeric" name="template_height" value="480" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Generate with Blank Data</label>
                                    <select name="blank" id="" class="form-control" required style="width: 100%">
                                        <option value="yes">Yes</option>
                                        <option value="no" selected>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label" style="color: red;display: block">Note:</label>
                                    <label class="form-label" style="color: red;display: block">1 inch = 96 pixels</label>
                                    <label class="form-label" style="color: red;display: block">1 centimeter = 37.795275591 pixel</label>
                                    <label class="form-label" style="color: red;display: block">1 millimeter = 3.7795275591 pixel</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <div class="modal fade" id="studentDynamicFields" role="dialog" style="margin-top: 1%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="" style="color: black">Student Fields</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <h4>Static Fields</h4>
                    <div class="row">
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">std_full_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"std_full_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','std_full_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">address</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"address",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','address','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">dob_formated</span>
                            {{--<select name="" id="">
                                <option value="">N/A</option>
                                <option value="caps">CAPS</option>
                                <option value="small">small</option>
                                <option value="title">Title</option>
                            </select>--}}
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">std_qr</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">std_barcode</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">std_photo</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">class_section</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"class_section",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','class_section','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">class_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"class_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','class_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">class_code</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"class_code",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','class_code','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">section_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"section_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','section_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">section_code</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"section_code",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','section_code','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"father_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','father_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_mobile</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">id_no</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">admission_no</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"admission_no",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','admission_no','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">roll_number</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"roll_number",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','roll_number','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">core_subjects
                            <br>core_subjects_code</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"core_subjects",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','core_subjects','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">elective_subjects
                            <br>elective_subjects_code</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"elective_subjects",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','elective_subjects','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">mil_subjects
                            <br>mil_subjects_code</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"mil_subjects",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','mil_subjects','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">core1,core2....
                            <br>core_code1,core_code2..</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"core1",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','core1','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                                elective1....
                                <br>elective_code1....
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"elective1",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','elective1','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                                mil1....
                                <br>mil_code1....
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"mil1",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','mil1','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                               class_teacher_name
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"class_teacher_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','class_teacher_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                               class_teacher_mobile
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"class_teacher_mobile",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','class_teacher_mobile','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                                alt_teacher_name
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"alt_teacher_name",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','alt_teacher_name','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">
                                alt_teacher_mobile
                            </span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"alt_teacher_mobile",'student');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','alt_teacher_mobile','student')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                    </div>
                    @foreach($dynamic_group as $dg)
                        <h4>{{$dg->group_name}}</h4>
                        <div class="row">
                            @foreach($dynamicField as $field)
                                @if($dg->id==$field->dynamic_group_id)
                                    @php
                                        $check    =   \App\Services\MyHelper::checkFieldDisplay('dynamic',$field->dfid,'student');
                                    @endphp
{{--                                    {{$check[0]}}--}}
                                    <div class="col-sm-4 border">
                                        <span style="cursor: pointer">{{$field->label_name}}</span>
                                        <select name="" id="" onchange="updateFieldType(this,'dynamic','{{$field->dfid}}','student')">
                                            <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                            <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                            <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                            <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                                        </select>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                    </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="staffDynamicFields" role="dialog" style="margin-top: 1%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="" style="color: black">Staff Fields</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <h4>Static Fields</h4>
                    <div class="row">
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">staff_full_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"staff_full_name",'staff');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','staff_full_name','staff')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">address</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"address",'staff');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','address','staff')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">dob_formated</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">staff_qr</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">staff_barcode</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">staff_photo</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"father_name",'staff');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','father_name','staff')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_mobile</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">id_no</span>
                        </div>
                    </div>
                    @foreach($dynamic_group_staff as $dg)
                        <h4>{{$dg->group_name}}</h4>
                        <div class="row">
                            @foreach($dynamicField_staff as $field)
                                @if($dg->id==$field->dynamic_group_id)
                                    @php
                                        $check    =   \App\Services\MyHelper::checkFieldDisplay('dynamic',$field->dfid,'staff');
                                    @endphp
                                    <div class="col-sm-4 border">
                                        <span style="cursor: pointer">{{$field->label_name}}</span>
                                        <select name="" id="" onchange="updateFieldType(this,'dynamic','{{$field->dfid}}','staff')">
                                            <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                            <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                            <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                            <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                                        </select>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="teacherDynamicFields" role="dialog" style="margin-top: 1%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="" style="color: black">Teacher Fields</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <h4>Static Fields</h4>
                    <div class="row">
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">tea_full_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"tea_full_name",'teacher');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','tea_full_name','teacher')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">address</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"address",'teacher');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','address','teacher')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">dob_formated</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">tea_qr</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">tea_barcode</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">tea_photo</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_name</span>
                            @php
                                $check    =   \App\Services\MyHelper::checkFieldDisplay('static',"father_name",'teacher');
                            @endphp
                            <select name="" id="" onchange="updateFieldType(this,'static','father_name','teacher')">
                                <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                            </select>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">father_mobile</span>
                        </div>
                        <div class="col-sm-4 border">
                            <span style="cursor: pointer">id_no</span>
                        </div>
                    </div>
                    @foreach($dynamic_group_tea as $dg)
                        <h4>{{$dg->group_name}}</h4>
                        <div class="row">
                            @foreach($dynamicField_tea as $field)
                                @if($dg->id==$field->dynamic_group_id)
                                    @php
                                        $check    =   \App\Services\MyHelper::checkFieldDisplay('dynamic',$field->dfid,'teacher');
                                    @endphp
                                    <div class="col-sm-4 border">
                                        <span style="cursor: pointer">{{$field->label_name}}</span>
                                        <select name="" id="" onchange="updateFieldType(this,'dynamic','{{$field->dfid}}','teacher')">
                                            <option value="" @if($check[0]=="") selected @endif>N/A</option>
                                            <option value="caps" @if($check[0]=="caps") selected @endif>CAPS</option>
                                            <option value="small" @if($check[0]=="small") selected @endif>small</option>
                                            <option value="title" @if($check[0]=="title") selected @endif>Title</option>
                                        </select>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>


   {{-- <!-- edit Modal -->
    <div class="modal fade" id="myEditTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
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
    </div>--}}

<!--
    <canvas id="c" width="800" height="600"></canvas>
    <input id="b" type="button" value="Save as Image" />
-->

@endsection

@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/451/fabric.js" integrity="sha512-dtiNm9C8FwmoX5+zAtJTTKM9EBXVlmdlH5AwBkSldaBnvAG2gnQnhzfbtCXMyZeOJrMEXynqWk1aTkhw1YXTmg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.0/FileSaver.min.js" integrity="sha512-csNcFYJniKjJxRWRV1R7fvnXrycHP6qDR21mgz1ZP55xY5d+aHLfo9/FcGDQLfn2IfngbAHd8LdfsagcCqgTcQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>

        var canvas = new fabric.Canvas('c');
        var image   =   '{{asset('storage/male.jpg')}}';
        {{--var image   =   '{{asset('storage/custom_templates/templates/id_1623480041.json')}}';--}}

        /*fabric.Image.fromURL(image, function(img){
            /!*img.setWidth(200);
            img.setHeight(200);*!/
            canvas.add(img);
        });*/
        /*canvas.loadFromJSON(image, function() {
            canvas.renderAll();
        },function(o,object){
            console.log(o,object)
        })*/


        /*$("#b").click(function(){
            $("#c").get(0).toBlob(function(blob){
                saveAs(blob, "myIMG.png");
            });
        });

        function canvasJSONCallBack() {
            canvas.renderAll();
            canvas.calcOffset();
        }
*/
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
        function uploadCustomTemplate(tId){
            $('#template_id').val(tId);
        }

        function deleteCustomTemplate(tId){
            var c   =  confirm('Do you want to delete ? ');
            var templateId  =   tId;
            if (c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-cus-template')}}",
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
                            alert(response.message);
                        }

                    }
                });
            }
        }

        function changeStatus(that,cId) {
            let isChecked = $(that)[0].checked
            console.log(isChecked, cId)
            $.ajax({
                method: "PATCH",
                url: "{{route('update-custom-template')}}",
                dataType: "json",
                data: {
                    cId: cId,
                    checked: isChecked,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status == "success") {

                    } else if (response.status == "error") {

                    } else {
                    }
                },
                error: function () {

                }

            });
        }

        function updateFieldType(that,type,typeId,userType) {
            console.log(that.value);
            $.ajax({
                method: "PATCH",
                url: "{{route('update-field-display-type')}}",
                dataType: "json",
                data: {
                    type:type,
                    typeId: typeId,
                    value: that.value,
                    userType: userType,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status == "success") {

                    } else if (response.status == "error") {
                        alert(response.message);
                    } else {
                    }
                },
                error: function () {

                }

            });

        }

        $(function(){
            // /*var text = new fabric.IText("Click to change Text", {
            //     originX: "left",
            //     originY: "top",
            //     lockMovementX: false,
            //     lockMovementY: false,
            //     lockScalingX: false,
            //     lockScalingY: false,
            //     lockRotation: false,
            //     lockUniScaling: false,
            //     lockScalingFlip: false,
            //     borderColor: "rgba(102,153,255,0.75)",
            //     cornerColor: "rgba(102,153,255,0.5)",
            //     transparentCorners: true,
            //     padding: 0,
            //     hasBorders: true,
            //     hasControls: true,
            //     cornerSize: 12,
            //     id: 5,
            //     nombre: "Objeto_5",
            //     lnk: "Pantalla_1",
            //     left: 10,
            //     top: 50,
            //     width: 300,
            //     height: 52,
            //     fill: "rgb(0,0,0)",
            //     stroke: null,
            //     strokeWidth: 1,
            //     strokeDashArray: null,
            //     strokeLineCap: "butt",
            //     strokeLineJoin: "miter",
            //     strokeMiterLimit: 10,
            //     scaleX: 1,
            //     scaleY: 1,
            //     angle: 0,
            //     flipX: false,
            //     flipY: false,
            //     opacity: 1,
            //     shadow: null,
            //     visible: true,
            //     clipTo: null,
            //     backgroundColor: "",
            //     fillRule: "nonzero",
            //     globalCompositeOperation: "source-over",
            //     transformMatrix: null,
            //     fontSize: 40,
            //     fontWeight: "normal",
            //     fontFamily: "Times New Roman",
            //     fontStyle: "",
            //     lineHeight: 1.16,
            //     textDecoration: "",
            //     textAlign: "left",
            //     textBackgroundColor: ""
            // });
            // canvas.add(text).renderAll().setActiveObject(text);
            // var JSon = JSON.stringify(canvas.toDatalessJSON(['id', 'lnk', 'lockUniScaling', 'borderColor', 'cornerColor', 'cornerSize']));
            // canvas.loadFromJSON(JSon, canvasJSONCallBack, function(o, object) {
            //     console.log(JSon);
            //     canvas.setActiveObject(object);
            // });*/




        /*$.ajax({
                method    : "get",
                url       : "{{route('json-data')}}",
                dataType  : "json",

                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    var text = new fabric.IText("Click to change Text", {
                        "type": "textbox",
                        "version": "3.6.6",
                        "originX": "left",
                        "originY": "top",
                        "left": 122.73,
                        "top": 39.92,
                        "width": 183.99,
                        "height": 36.16,
                        "fill": "rgba(0, 0, 0, 1)",
                        "stroke": "rgba(255, 255, 255, 0)",
                        "strokeWidth": 1,
                        "strokeDashArray": null,
                        "strokeLineCap": "butt",
                        "strokeDashOffset": 0,
                        "strokeLineJoin": "miter",
                        "strokeMiterLimit": 4,
                        "scaleX": 1,
                        "scaleY": 1,
                        "angle": 0,
                        "flipX": false,
                        "flipY": false,
                        "opacity": 1,
                        "shadow": null,
                        "visible": true,
                        "clipTo": null,
                        "backgroundColor": null,
                        "fillRule": "nonzero",
                        "paintFirst": "fill",
                        "globalCompositeOperation": "source-over",
                        "transformMatrix": null,
                        "skewX": 0,
                        "skewY": 0,
                        "text": "First Name",
                        "fontSize": 32,
                        "fontWeight": "normal",
                        "fontFamily": "Times New Roman",
                        "fontStyle": "normal",
                        "lineHeight": 1.16,
                        "underline": false,
                        "overline": false,
                        "linethrough": false,
                        "textAlign": "left",
                        "textBackgroundColor": null,
                        "charSpacing": 0,
                        "minWidth": 20,
                        "splitByGrapheme": false,
                        "id": "63836701-8a13-4c5c-90f9-c8495eb552d3",
                        "name": "first_name",
                        "link": {
                            "enabled": false,
                            "type": "resource",
                            "state": "new",
                            "dashboard": []
                        },
                        "tooltip": {
                            "enabled": true,
                            "type": "resource",
                            "template": "<div>aasa<\/div>"
                        },
                        "animation": {
                            "type": "none",
                            "loop": true,
                            "autoplay": true,
                            "duration": 1000
                        },
                        "userProperty": [],
                        "trigger": {
                            "enabled": false,
                            "type": "alarm",
                            "script": "return message.value > 0;",
                            "effect": "style"
                        },
                        "editable": true,
                        "styles": [],
                        "userId": "first_name"
                    });
                    canvas.add(text).renderAll().setActiveObject(text);
                    var JSon = JSON.stringify(canvas.toDatalessJSON(['id', 'lnk', 'lockUniScaling', 'borderColor', 'cornerColor', 'cornerSize']));
                    canvas.loadFromJSON(JSon, canvasJSONCallBack, function(o, object) {
                        console.log(JSon);
                        canvas.setActiveObject(object);
                    });


                    /!*canvas.loadFromJSON(response, function() {
                        canvas.renderAll();
                    },function(o,object){
                        console.log(o,object)
                    })*!/

                    /!*const option = {
                        name: 'New Image',
                        format: 'image/jpeg',
                        quality: 1,
                        multiplier: 7
                    }
                    const dataUrl = new fabric.Canvas.toDataURL(option);
                    if (dataUrl) {
                        const anchorEl = document.createElement('a');
                        anchorEl.href = dataUrl;
                        anchorEl.download = `${option.name}.jpg`;
                        document.body.appendChild(anchorEl); // required for firefox
                        anchorEl.click();
                        anchorEl.remove();
                    }*!/


                    //console.log(response);
                    /!*var canvas = new fabric.Canvas('c');
                    canvas.loadFromJSON(response);
                    canvas.toDataURL('png');*!/

                    // var canvas = new fabric.Canvas('c');
                    // canvas.loadFromJSON(response, function(){
                    //     var url = canvas.toDataURL();
                    //     var $img = getImage();
                    //     $imageContainer.append($img);
                    // });

                    /!*const anchorEl = document.createElement('a');
                    anchorEl.href = dataUrl;
                    anchorEl.download = `${option.name}.png`;
                    document.body.appendChild(anchorEl); // required for firefox
                    anchorEl.click();
                    anchorEl.remove();*!/

                }
            });

            function getImage(idx) {

                var width = 343;
                var height = 300;

                var resizedCanvas = document.createElement("c");
                var resizedContext = resizedCanvas.getContext("2d");

                resizedCanvas.width = "" + width;
                resizedCanvas.height = "" + height;

                var canvas = document.getElementById("canvas"+idx);

                resizedContext.drawImage(canvas, 0, 0, width, height);
                var myResizedData = resizedCanvas.toDataURL();

                return $('<img>').attr("src", myResizedData);

            }*/



            /*fabric.Image.prototype.toObject = (function(toObject) {
                return function() {
                    return fabric.util.object.extend(toObject.call(this), {
                        src: "http://infotute.abi.com/storage/custom_templates/templates/id_1623480041.json"
                    });
                };
            })(fabric.Image.prototype.toObject);*/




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

        $('.gradingsAss').change(function () {
            $('.allstudent').prop('hidden',true);
            if($(this).val()!==""){
                console.log($(this).val());
                if($(this).val()==='student'){
                    $('.allstudent').prop('hidden',false);
                }
                else{
                    $('.allstudent').prop('hidden',true);
                }
            }
        });

        $("#e1").select2();
        $(document).ready(function() {
            $("#checkbox").click(function(){
                if($("#checkbox").is(':checked') ){ //select all
                    $("#e1").find('option').prop("selected",true);
                    $("#e1").trigger('change');
                } else { //deselect all
                    $("#e1").find('option').prop("selected",false);
                    $("#e1").trigger('change');
                }
            });
        });

        $("#e2").select2();
        $(document).ready(function() {
            $("#checkbox2").click(function(){
                if($("#checkbox2").is(':checked') ){ //select all
                    $("#e2").find('option').prop("selected",true);
                    $("#e2").trigger('change');
                } else { //deselect all
                    $("#e2").find('option').prop("selected",false);
                    $("#e2").trigger('change');
                }
            });
        });

        $('.checktemp').click(function () {
            var temp    =  $(this).data('temp');
            console.log(temp);

            $("#temp").val(temp);
        });

    </script>

@endsection

