@extends('layouts_new.master')
@section('title')
    Skills Class Grade Period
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
                            <a href="javascript:void(0);" class="h3 author-name">Link Class Subject Assessment </a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Link Class Subject Assessment</li>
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
                        <div class="box-body">
                            <div class="tab-pane m-t-10" id="cls_sub_ass">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <h2>Section Grade Setup</h2>
                                        <div class="table-responsive">
                                            <form action="{{route('save-section-skills',[$gp_id])}}" method="post">
                                                @csrf
                                            <table id="gradeSetupTable" class="table data-table table-striped table-bordered dataTable no-footer">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th class=""><span>Sl No.</span></th>
                                                    <th class=""><span>Section</span></th>
                                                    <th class=""><span>Class</span></th>
                                                    <th class=""><span>Category</span></th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl = 0; @endphp
                                                @foreach($sections as $singleSection)

                                                        <tr>
                                                            <td><span>{{ ++$sl }}</span></td>
                                                            <td><span>{{$singleSection->sec_name}}</span></td>
                                                            <td><span>{{$singleSection->cls_name}}( {{$singleSection->cls_code}} )</span></td>
                                                            <td style="width: 70%">
                                                                <select name="skills[{{$singleSection->id}}][]" id="" class="form-control select2" multiple style="width: 100%">
                                                                    @foreach($skills as $skill)
                                                                        @php
                                                                            $checkSkill    =   \App\Services\MyHelper::checkSectionSkill($singleSection->id,$skill->id,$gp_id);
                                                                        @endphp
                                                                        <option @if($checkSkill) selected @endif value="{{$skill->id}}">{{$skill->name}}</option>
                                                                    @endforeach
                                                                </select>

                                                            </td>
                                                        </tr>


                                                @endforeach

                                                </tbody>
                                            </table>
                                                <div align="right">
                                                    <input type="hidden" name="gp_id" value="{{$gp_id}}">
                                                    <input type="submit" class="btn btn-primary" name="submit" value="Submit">
                                                </div>
                                            </form>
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
            $('#ass_link').removeClass("active show");
            $('#grd_setup_link').addClass("active show");

        });
    </script>
@endsection
