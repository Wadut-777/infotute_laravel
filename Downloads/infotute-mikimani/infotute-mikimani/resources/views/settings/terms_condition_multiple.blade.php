@extends('layouts_new.master')
@section('title')
    Organisation Terms and Conditions
@endsection
@section('custom-css')
    <style>
        .tooltip-toggle::before {
            width: 210px;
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
                            <a href="javascript:void(0);" class="h3 author-name">Org. Terms and Conditions</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Org. Terms and Conditions</a></li>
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
                            <h4 class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">Org. Terms and Conditions</h4>
                            <div align="right">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSave">+ Add New</button>

                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th class="wd-15p">Sl</th>
                                            <th class="wd-15p">Key</th>
                                            <th class="wd-15p">subject</th>
                                            <th class="wd-15p">Sort</th>
                                            <th class="wd-25p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @foreach($TermsConditionMultiple as $key=>$term)
                                            <tr id="term{{$term->id}}">
                                                <td>{{++$key}}</td>
                                                <td>{{$term->key}}</td>
                                                <td>{{$term->subject}}</td>
                                                <td>
                                                    <input type="text" class="form-control onlyNumeric clsSubject" value="{{$term->sort}}" onblur="updateSort(this)" data-limit="3" data-id="{{$term->id}}" size="1">
                                                </td>
                                                <td>
                                                    <a class="tooltip-toggle" data-tooltip="Edit" href="{{route('retrieve-terms-condition-multiple',[$term->id])}}"><i class="fa fa-edit" aria-hidden="true" style="color: blue"></i></a>&nbsp;&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="fa fa-trash deleteDetails" style="color: #FF0000" data-id="{{$term->id}}"></i></a>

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


        <div class="modal fade" id="modalSave" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Add New</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-terms-condition-multiple')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Key</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="key" required id="key">
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="subject" required id="subject">
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Value</label>
                                        <textarea class="form-control" name="terms_conditions" id="terms_conditions" placeholder="Enter a Description"></textarea>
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

    </div>

        <!-- End Footer-->

@endsection
@section('custom-script')
    <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
    <script>

        $(function() {
            CKEDITOR.replace( 'terms_conditions' );
        });
        $(function() {
            CKEDITOR.replace( 'update_terms_conditions' );
        });

        function updateSort(xx) {
            let sortValue     =   $(xx).val();
            let sortID       =   $(xx).data('id');
            $.ajax({
                method      :   "GET",
                url         :   "{{route('update-terms-condition-multiple-sort')}}",
                dataType    :   "json",
                data: {
                    sortID          :   sortID,
                    sortValue       :   sortValue,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        /* alert(response.message);*/
                        xx.style.backgroundColor = "#90EE90";
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                }
            })
        }

        $('.deleteDetails').click(function () {
            if(confirm("Do you want to delete ? ")){
                let TypeId =   $(this).data('id');
                console.log(TypeId);
                axios({
                    method  : 'delete',
                    url     : '{{route('delete-terms-condition-multiple')}}',
                    data  : {
                        TypeId   :   TypeId
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            $('#term'+TypeId).remove();
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });
            }

        });

    </script>
@endsection







