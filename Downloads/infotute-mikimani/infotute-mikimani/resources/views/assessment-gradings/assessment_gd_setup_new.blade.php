@extends('layouts_new.master')
@section('title')
    Assessments
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 500px;
            background-color: white;
            color: #000000;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }

        .my-custom-scrollbar {
            position: relative;
            height: 200px;
            overflow: auto;
        }
        .table-wrapper-scroll-y {
            display: block;
        }

        .grade-text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important;
        }

        .text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important;border-color: #d0d7dd !important;color: #555 !important;
        }

        .my-full-width{
            width: 100%!important;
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
                            <img src="{{asset("/new_UI/images/assesment.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Assessment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Assessment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- BASIC WIZARD -->
                <div class="col-xl-12">
                    <div class="box">
                    @include('assessment-gradings.grading_navbar_new')
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        {{--<div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                        <div class="box-body">
                            <div id="basicwizard">
                                <div class=" box-body">

                                    <!-- tab cls_sub_ass starts-->
                                    <div class="tab-pane m-t-10" id="cls_sub_ass">
                                        <div class="row">
                                            @foreach($allGradeSetups as $key=>$setup)
                                                <div class="col-3">
                                                    <div class="card">

                                                        <div class="card-body" align="center">
                                                            <a href="{{route('assessments',[Hashids::encode($setup->id)])}}" class="card-title">{{$setup->name}}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{--<div class="col-12">
                                                    <div class="form-group clearfix">
                                                        <table style="width:100%;text-align: center" id="table-grade-view" class="table table-bordered w-100 data-table dataTable no-footer">
                                                            <thead>
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Name</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($allGradeSetups as $key=>$setup)
                                                                <tr>
                                                                    <td>{{++$key}}</td>
                                                                    <td>
                                                                        <a href="{{route('assessments',[Hashids::encode($setup->id)])}}">{{$setup->name}}</a>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>--}}
                                            @endforeach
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

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>


        $(function() {
            // $('#ass_link').removeClass("active show");
            // $('#grd_setup_link').addClass("active show");

            $('.changeGradeSetup').change(function () {
                let grade_setup_id    =   $(this).val();
                let section_id    =   $(this).data('section');
                console.log(grade_setup_id,section_id);
                axios({
                    method  : 'patch',
                    url     : "{{route('update-section-grade-setup')}}",
                    data    :   {
                        'grade_setup_id'    :   grade_setup_id,
                        'section_id'    :   section_id,
                    },
                })
                    .then(function (response) {
                        let myresponse    =   response.data;
                        if (myresponse.status=="error"){
                            alert(myresponse.message);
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
