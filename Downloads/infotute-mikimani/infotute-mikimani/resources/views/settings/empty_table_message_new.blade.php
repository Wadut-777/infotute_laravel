@extends('layouts_new.master')
@section('title')
    Organisation Terms and Conditions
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
                            <a href="javascript:void(0);" class="h3 author-name">Empty Table Message</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Empty Table Message</a></li>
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
                        <div class="box-header without-border mt-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <span class="card-title">Messages</span>
                                </div>
                                @can('empty-table-message-write')
                                    @if(!in_array('empty-table-message-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div class="col-md-6" style="float: right" align="right">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalClassSession">
                                                New Message
                                            </button>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table id="departmentTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary" style="text-align: center">
                                            <tr>
                                                <th class="wd-15p">Sl No.</th>
                                                <th class="wd-15p">Message</th>
                                                <th class="wd-15p">Image</th>
                                                <th class="wd-20p">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            @php $sl=0; @endphp
                                            @foreach($allEmptyTableMessage as $mesg)
                                                @php $sl++; @endphp
                                                <tr id="message{{$mesg->id}}">
                                                    <td>{{ $sl }}</td>
                                                    <td>
                                                        <span>{{$mesg->message}}</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{asset('storage/Settings/empty_message/'.$mesg->empty_image)}}" target="_blank">Image</a>
                                                    </td>
                                                    <td>
{{--                                                        <i class="fa fa-eye clsdept" style="color: #4FC3F7" data-bs-toggle="modal" data-bs-target="#modalViewDept" data-deptid="{{$mesg->id}}"></i> &nbsp;--}}
{{--                                                        <i class="fa fa-pencil clsdept" style="color: #0b7ec4" data-bs-toggle="modal" data-bs-target="#modalEditDept" data-deptid="{{$mesg->id}}"></i>&nbsp;&nbsp;--}}
                                                        <i class="fa fa-trash-o deleteCls" style="color: red"  data-message="{{$mesg->id}}"></i> &nbsp;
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

    <div class="modal fade" id="modalClassSession" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Message</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form style="" method="post" action="{{route('save-empty-table-message')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Message</label>
                                    <input type="text" class="form-control" name="message" value="{{old('message')}}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Image</label>
                                    <input type="file" name="message_file" id="" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script>
        $(function() {

            $('.deleteCls').click(function () {
                if(confirm("Do you want to delete ? ")){
                    let message =   $(this).data('message');
                    console.log(message);
                    axios({
                        method  : 'delete',
                        url     : '{{route('delete-empty-message')}}',
                        data  : {
                            message_id   :   message
                        },
                    })
                        .then(function (response) {
                            let mydata  =   response.data;
                            if(mydata.status==="success"){
                                $('#message'+message).remove();
                            }
                            else{
                                alert("error");
                            }
                        })
                        .catch(function (error) {

                        });
                }

            });

        });
    </script>
@endsection







