@extends('layouts_new.master')
@section('title')
    Grade Setups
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Setup</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">grade-setup</li>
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
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                            @include('assessment-gradings.grading_navbar_new')
                        <div class="box-body pt-0">
                            <div id="basicwizard">
{{--                                <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                                <div class="row mt-0">
                                    <div class="col-12">
                                        <h2>Grade Setup</h2>
                                        <div class="form-group clearfix">
                                            @can('grade-setup-write')
                                                @if(!in_array('grade-setup-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end" style="margin-right: 2%">
                                                        <span class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#gradeSetupModal">New Grade Setup</span>
                                                    </div>
                                                @endcan
                                            @endcan
                                                @if(count($allGradeSetups)>0)
                                                    <table style="text-align: center" id="table-grade-view" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                        <thead class="bg-secondary" style="text-align: center">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Name</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody style="text-align: center">
                                                        @foreach($allGradeSetups as $key=>$setup)
                                                            <tr>
                                                                <td>{{++$key}}</td>
                                                                <td>
                                                                    <a href="{{route('grade-setup-details',[Hashids::encode($setup->id)])}}">{{$setup->name}}</a>
                                                                </td>
                                                                <td>
{{--                                                                    <i class="glyphicon glyphicon-trash deleteCls" data-setup="{{Hashids::encode($setup->id)}}" style="color: red"></i>--}}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <table style="text-align: center" id="table-grade-view" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                        <thead class="bg-secondary" style="text-align: center">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Name</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody style="text-align: center">
                                                            <tr>
                                                                <td colspan="2">
                                                                {!! \App\Services\MyHelper::getEmptyMessage() !!}
                                                                <td>
                                                                <td style="display: none"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                @endif

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <h2>Section Grade Setup</h2>
                                        <div class="table-responsive">
                                            <table id="gradeSetupTable" class="table data-table table-striped table-bordered dataTable no-footer">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th class=""><span>Sl No.</span></th>
                                                    <th class=""><span>Section</span></th>
                                                    <th class=""><span>Class</span></th>
                                                    <th class=""><span>Grade Setup</span></th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl = 0; @endphp
                                                @foreach($allClass as $singleClass)
                                                    @foreach($allSections as $singleSection)
                                                        @if($singleSection->classid==$singleClass->id)
                                                            <tr>
                                                                <td><span>{{ ++$sl }}</span></td>
                                                                <td><span>{{$singleSection->name}}</span></td>
                                                                <td><span>{{$singleClass->name}}( {{$singleClass->code}} )</span></td>
                                                                <td>
                                                                    @php $write=0; @endphp
                                                                    @can('grade-setup-write')
                                                                        @if(!in_array('grade-setup-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            @php $write=1; @endphp
                                                                        @else
                                                                            @php $write=0; @endphp
                                                                        @endif
                                                                    @else
                                                                        @php $write=0; @endphp
                                                                    @endcan
                                                                    @if($write==1)
                                                                        {{--@php $selectedSetId  =  0;@endphp
                                                                        @foreach($allGradeSetups as $singleGrSetup)
                                                                            @if(($singleSection->gr_setup_id==$singleGrSetup->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                                @php $selectedSetId =   $singleGrSetup->id; @endphp
                                                                            @endif
                                                                        @endforeach--}}
                                                                        <select name="" id="" class="form-control select2 changeGradeSetup" style="width: 50%" tabindex="-1" aria-hidden="true" data-section="{{Hashids::encode($singleSection->id)}}">
                                                                            <option value="" selected hidden disabled>Select a Time Set</option>
                                                                            @foreach($allGradeSetups as $singleGrSetup)
                                                                                <option value="{{Hashids::encode($singleGrSetup->id)}}" @if($singleSection->gr_setup_id==$singleGrSetup->id) selected @endif>{{$singleGrSetup->name}}</option>
                                                                                {{--                                                                                            <option value="{{Hashids::encode($singleGrSetup->id)}}" @if(($singleSection->gr_setup_id==$singleGrSetup->id)) selected @endif>{{$singleGrSetup->name}}</option>--}}
                                                                            @endforeach
                                                                        </select>
                                                                    @else
                                                                        @foreach($allGradeSetups as $singleGrSetup)
                                                                            @if(($singleSection->gr_setup_id==$singleGrSetup->id))
                                                                                <span>{{$singleGrSetup->name}}</span>
                                                                            @else
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif

                                                    @endforeach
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
            @can('grade-setup-write')
                <div class="modal fade" id="gradeSetupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('save-gradesetup')}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Grade Setup</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="category_name">Name</label>
                                        <input type="text" placeholder="Category Name" id="grade_setup_name" name="grade_setup_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="submit" value="Save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>


        $(function() {
            $('#ass_link').removeClass("active show");
            $('#grd_setup_link').addClass("active show");

            $('#gradeSetupTable tr .changeGradeSetup').change(function()
            /*$("#gradeSetupTable").on('change','tr',function()*/
            /*$('.changeGradeSetup').change(function ()*/ {
                let grade_setup_id    =   $(this).val();
                let section_id    =   $(this).data('section');
                console.log(grade_setup_id,section_id);
                axios({
                    method  : 'patch',
                    url     : "{{route('update-section-grade-setup')}}",
                    data    :   {
                        'grade_setup_id'    :   grade_setup_id,
                        'section_id'    :   section_id,
                        "_token": "{{ csrf_token() }}",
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
            $('.deleteCls').click(function () {
                let gr_setup   =   $(this).data('setup');
                if (confirm('Do you want to delete?')){
                    console.log(gr_setup)
                    axios({
                        method  : 'delete',
                        url     : "{{route('delete-grade-setup')}}",
                        data    :   {
                            'gr_setup'      :   gr_setup,
                        },
                    })
                        .then(function (response) {
                            let myResponse =    response.data;
                            if(myResponse.status=="error"){
                                alert(myResponse.message);
                            }
                            else if(myResponse.status=="success"){
                                location.reload();
                            }
                        })
                        .catch(function (error) {
                        });
                }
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
