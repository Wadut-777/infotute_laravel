@extends('layouts_new.master')
@section('title')
    RFID Settings
@endsection
@section('style')
    <style>
        #teacher, #student, #staff {
            display: none;
        }

        .dropdown-form, .dropdown-options {
            width: 500px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #e2e2e2;
            box-shadow: 0 0 15px #000;
        }

        select {
            padding: 5px;
            border-radius: 4px;
            font-size: 16px;
        }

        .dropdown-options {
            font-family: Arial;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="card top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Leave Setting</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">leave setting</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            @can('rfid-settings')
                                @if(!in_array('rfid-settings', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRFID" data-deptid="">Add RFID</button>
                                    </div>
                                @endif
                            @endcan
                            <div class="table-responsive">
                                <table id="table" class="table data-table table-striped table-bordered dataTable no-footer">
                                    <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Name</th>
                                        <th>Controller</th>
                                        <th>Antenna 1</th>
                                        <th>Antenna 2</th>
                                        <th>Antenna 3</th>
                                        <th>Antenna 4</th>
                                        <th>Setting</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl=0; @endphp
                                    @php $sl++; @endphp
                                    @foreach($allrfid as $rfid)
                                        <tr id="rfid{{$rfid->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$rfid->name}}</td>
                                            <td>{{$rfid->controller}}</td>
                                            <td>
                                                {{$rfid->antenna_one}}
                                                {{$rfid->antenna_oneB}}
                                            </td>
                                            <td>
                                                {{$rfid->antenna_two}}
                                                {{$rfid->antenna_twoB}}
                                            </td>
                                            <td>
                                                {{$rfid->antenna_three}}
                                                {{$rfid->antenna_threeB}}
                                            </td>
                                            <td>
                                                {{$rfid->antenna_four}}
                                                {{$rfid->antenna_fourB}}
                                            </td>
                                            <td>
                                                <select name="setting" id="setting" class="form-control select2 clsRfidController" style="width: 100%" data-linkid="{{$rfid->id}}">
                                                    <option value="punch" @if($rfid->setting=="punch") selected @endif>Punch Time</option>
                                                    <option value="save" @if($rfid->setting=="save") selected @endif>Save Time</option>
                                                </select>
                                            </td>
                                            <td>
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteRfid({{$rfid->id}})" style="color: red"></i></a>
                                            </td>
                                            @php $sl++; @endphp

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="newRFID" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route('save-rfid-controller')}}" method="post">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">RFID</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="controller">Name</label>
                                                <input type="text" name="conName" id="conName" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                            <label class="text-success form-label" for="controller">Controller</label>
                                            <input type="text" name="controller" id="controller" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="controller">Setting</label>
                                                <select name="setting" id="setting" class="form-control select2" style="width: 100%">
                                                    <option value="punch">Punch Time</option>
                                                    <option value="save">Save Time</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">

                                            <label for="one">Antenna 1</label>
                                            <select name="one" id="one" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                            <select name="oneB" id="oneB" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <label for="two">Antenna 2</label>
                                            <select name="two" id="two" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                            <select name="twoB" id="twoB" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <label for="three">Antenna Three</label>
                                            <select name="three" id="three" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                            <select name="threeB" id="threeB" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <label for="four">Antenna 4</label>
                                            <select name="four" id="four" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                            <select name="fourB" id="fourB" class="form-control select2" style="width: 100%">
                                                <option value="in">In</option>
                                                <option value="out">Out</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div align="right">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>



@endsection
@section('custom-script')
<script>
    $(function () {

        $('.clsRfidController').change(function () {
            console.log($(this).val(), $(this).data('linkid'));
            axios({
                method: 'patch',
                url: "{{route('update-rfid-controller')}}",
                data: {
                    'link_id': $(this).data('linkid'),
                    'value': $(this).val(),
                },
            })
                .then(function (response) {
                    if (response.data.status == "error") {
                        alert(response.data.message)
                    }

                })
                .catch(function (error) {

                });
        })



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
    })


    function ajaxDeleteRfid(ID){
        let r = confirm("Do you want to delete");
        if (r == true) {
            $.ajax({
                type  : "GET",
                url     : "{{route('delete-rfid-controller')}}",
                dataType: "json",
                data: {
                    rfid_id   :   ID,
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend")
                },
                success: function (response) {
                    if (response.status==="success"){
                        $('#rfid' + ID).remove();
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }
    }

</script>
@endsection







