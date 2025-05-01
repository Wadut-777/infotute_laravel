@extends('layouts.UI.master')
@section('title')
    Students Templates
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Template Details</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Custom Template</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Template Details</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="card">
                        <div class="card-body">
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
                                                                @php
                                                                   $url1    =   \App\Services\Admin::adminDetails();
                                                                   $url    =   $url1->template_domain;
                                                                   /*$url    =   \App\Services\Template::customTemplateUrl();*/
                                                                   $type   =   "section";
                                                                   $user_id    =   $section_id;
                                                                   $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";
                                                                @endphp
                                                                <a href="{{route('template-load',[$temp_id,$section_id,"students"])}}" class="badge badge-secondary">Generate For Section</a>
                                                                <a href="{{route('download-bulk-templates',[$temp_id,'section',$user_id])}}">Download All</a>
{{--                                                                <a href="{{$setUrl}}" class="badge badge-secondary">Generate For Section</a>--}}
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table id="" class="table table-bordered w-100 data-table">
                                                                        <thead>
                                                                        <tr>
                                                                            <th class="wd-15p">Sl. No</th>
                                                                            <th class="wd-15p">Unique Id</th>
                                                                            <th class="wd-15p">Student</th>
                                                                            <th class="wd-20p">Actions</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @foreach($students as $key=>$sinStd)
                                                                            <tr>
                                                                                <td>{{++$key}}</td>
                                                                                <td>{{$sinStd['id_no']}}</td>
                                                                                <td>{{$sinStd['first_name']}} {{$sinStd['last_name']}}</td>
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
                                                                                        <a href="{{route('download-bulk-templates',[$temp_id,'student',$user_id])}}">Download</a>
                                                                                    @else
                                                                                        <a href="{{$setUrl}}" target="_blank">Generate</a>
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

