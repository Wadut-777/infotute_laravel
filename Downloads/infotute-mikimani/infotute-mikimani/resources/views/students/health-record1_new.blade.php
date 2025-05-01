@extends('layouts_new.master')
@section('title')
    Student Health Record
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }


        [type="checkbox"]:checked:disabled + label:before {
            border-right: 2px solid rgba(4, 94, 250, 0.98);
            border-bottom: 2px solid rgba(4, 94, 250, 0.98);

    </style>
    <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link href="https://www.jqueryscript.net/demo/Tiny-Text-Field-Based-Tags-Input-Plugin-For-jQuery-Tagify/tagify.css" rel="stylesheet" type="text/css">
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
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Health Record</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>
                <div class="col-xl-9 mt-2">
                    @include('students.student-details1_topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="card-body">
                                <div id="basicwizard" class="border pt-0">
                                    <ul class="nav nav-tabs nav-justified">
                                        <li class="nav-item"><a href="#medicalRecords" data-bs-toggle="tab" class="nav-link font-bold active">Medical Records</a></li>
                                        <li class="nav-item"><a href="#incidents" data-bs-toggle="tab" class="nav-link font-bold">Routine check-ups & Incidents </a></li>
                                    </ul>
                                    <div class="tab-content card-body mt-3 b-0 mb-0">
                                        @php $write    =   false; @endphp
                                        @can('student-health-record-write')
                                            @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                @php $write    =   true; @endphp
                                            @else
                                                @php $write    =   false; @endphp
                                            @endif
                                        @else
                                            @php $write    =   false; @endphp
                                        @endcan
                                        @if($write)
                                            {{--  medical records tab 1 starts  --}}
                                            <div class="tab-pane m-t-10 fade active show" id="medicalRecords">
                                                <div class="row">
                                                    <div class="box-controls pull-right">
                                                        <label class="switch switch-border switch-success mt-2 p-1">
                                                            <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                                            <span class="switch-indicator"></span>
                                                            <span class="switch-description"></span>
                                                        </label>
                                                        <span class="margin-adjustment me-1">Edit Data</span>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group clearfix">
                                                            <div class="row ">
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Blood Group </b></h6>
                                                                    <select id="bloodGroup" class="form-control custom-select select2 field-disabled clsEnable" disabled>
                                                                        <option value="0">Select Blood Group</option>
                                                                        @if(($studentBloodGroup)=='O-')
                                                                            <option value="O-" selected>O-</option>
                                                                        @else
                                                                            <option value="O-">O-</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='O+')
                                                                            <option value="O+" selected>O+</option>
                                                                        @else
                                                                            <option value="O+">O+</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='A-')
                                                                            <option value="A-" selected>A-</option>
                                                                        @else
                                                                            <option value="A-">A-</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='A+')
                                                                            <option value="A+" selected>A+</option>
                                                                        @else
                                                                            <option value="A+">A+</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='B-')
                                                                            <option value="B-" selected>B-</option>
                                                                        @else
                                                                            <option value="B-">B-</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='B+')
                                                                            <option value="B+" selected>B+</option>
                                                                        @else
                                                                            <option value="B+">B+</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='AB-')
                                                                            <option value="AB-" selected>AB-</option>
                                                                        @else
                                                                            <option value="AB-">AB-</option>
                                                                        @endif
                                                                        @if(($studentBloodGroup)=='AB+')
                                                                            <option value="AB+" selected>AB+</option>
                                                                        @else
                                                                            <option value="AB+">AB+</option>
                                                                        @endif
                                                                    </select>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Allergies </b></h6>
                                                                    @php $a=null @endphp
                                                                    @foreach($studentAllergies as $sa)
                                                                        @php $a.=$sa->allergy_name."," @endphp
                                                                    @endforeach
                                                                    @php $a=rtrim($a,", "); @endphp
                                                                    <input type="text" class="form-control field-disabled clsEnable" id="allergy" name="" value="{{$a}}" onclick="fieldOnClickFunction(this,'Allergies')" onblur="fieldOnBlurFunction(this,'Allergies')" placeholder="Allergy name" disabled>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group  clearfix">
                                                            <div class="row" >
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Medications </b></h6>
                                                                    {{$a=null}}
                                                                    @foreach($studentMedications as $sm)
                                                                        @php $a.=$sm->medication_name."," @endphp
                                                                    @endforeach
                                                                    @php $medications=rtrim($a,", "); @endphp
                                                                    <input class="form-control field-disabled clsEnable" type="text" onclick="fieldOnClickFunction(this,'Medication')" onblur="fieldOnBlurFunction(this,'Medication')" name="" value="{{$medications}}" placeholder="Medication1, Medication2, Medication3" disabled>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <h6> <b>  Medical Notes </b></h6>
                                                                    <input class="form-control field-disabled clsEnable" type="text" id="MedicalNote" name="" value="{{$studentMedicalNote}}" placeholder="Medical Note" disabled>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- checkboxes  --}}
                                                    <div class="col-6" style="margin-top: 30px">
                                                        <h6> <b> Immunization </b></h6>
                                                        <div class="form-group m-0">
                                                            <div class="custom-controls-stacked">

                                                                <?php $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8=$a9=$a10=$a11=$a12=0?>
                                                                @foreach($studentImmunization as $si)
{{--                                                                    <label class="custom-control custom-checkbox">--}}
                                                                    <div class="">
                                                                        @if(($si->immunization_name)=="Diphtheria, pertussis, and tetanus")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Diphtheria, pertussis, and tetanus" id="DiphtheriaPertussisTetanus" disabled checked>
                                                                                <label class="form-check-label" for="DiphtheriaPertussisTetanus">
                                                                                    Diphtheria, pertussis, and tetanus
                                                                                </label>
                                                                            </div>
                                                                            <?php $a1=1; ?>
                                                                        @elseif(($si->immunization_name)=="Hepatitis A")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Hepatitis A" id="HepatitisA" disabled checked>
                                                                                <label class="form-check-label" for="HepatitisA">
                                                                                    Hepatitis A
                                                                                </label>
                                                                            </div>
                                                                            <?php $a2=1; ?>
                                                                        @elseif(($si->immunization_name)=="Hepatitis B (HepB)")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Hepatitis B (HepB)" id="HepatitisB" disabled checked>
                                                                                <label class="form-check-label" for="HepatitisB">
                                                                                    Hepatitis B (HepB)
                                                                                </label>
                                                                            </div>
                                                                            <?php $a3=1; ?>
                                                                        @elseif(($si->immunization_name)=="Haemophilus influenzae type b (Hib)")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Haemophilus influenzae type b (Hib)" id="Hib" disabled checked>
                                                                                <label class="form-check-label" for="Hib">
                                                                                    Haemophilus influenzae type b (Hib)
                                                                                </label>
                                                                            </div>
                                                                            <?php $a4=1; ?>
                                                                        @elseif(($si->immunization_name)=="Human papillomavirus vaccine")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Human papillomavirus vaccine"  id="HumanPapillomavirusVaccine" disabled checked>
                                                                                <label class="form-check-label" for="HumanPapillomavirusVaccine">
                                                                                    Human papillomavirus vaccine
                                                                                </label>
                                                                            </div>
                                                                            <?php $a5=1; ?>
                                                                        @elseif(($si->immunization_name)=="Influenza")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Influenza"  id="Influenza" disabled checked>
                                                                                <label class="form-check-label" for="Influenza">
                                                                                    Influenza
                                                                                </label>
                                                                            </div>
                                                                            <?php $a6=1; ?>
                                                                        @elseif(($si->immunization_name)=="Meningococcus")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Meningococcus"  id="Meningococcus" disabled checked>
                                                                                <label class="form-check-label" for="Meningococcus">
                                                                                    Meningococcus
                                                                                </label>
                                                                            </div>
                                                                            <?php $a7=1; ?>
                                                                        @elseif(($si->immunization_name)=="Measles, mumps, and rubella (MMR)")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Measles, mumps, and rubella (MMR)"  id="MeaslesMumpsRubella" disabled checked>
                                                                                <label class="form-check-label" for="MeaslesMumpsRubella">
                                                                                    Measles, mumps, and rubella (MMR)
                                                                                </label>
                                                                            </div>
                                                                            <?php $a8=1; ?>
                                                                        @elseif(($si->immunization_name)=="Pneumococcal")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Pneumococcal"  id="Pneumococcal" disabled checked>
                                                                                <label class="form-check-label" for="Pneumococcal">
                                                                                    Pneumococcal
                                                                                </label>
                                                                            </div>
                                                                            <?php $a9=1; ?>
                                                                        @elseif(($si->immunization_name)=="Polio vaccine, inactivated (IPV)")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Polio vaccine, inactivated (IPV)"  id="PolioVaccineInactivated" disabled checked>
                                                                                <label class="form-check-label" for="PolioVaccineInactivated">
                                                                                    Polio vaccine, inactivated (IPV)
                                                                                </label>
                                                                            </div>
                                                                            <?php $a10=1; ?>
                                                                        @elseif(($si->immunization_name)=="Varicella (chickenpox)")
                                                                            <div class="form-check">
                                                                                <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Varicella (chickenpox)"  id="Varicella" disabled checked>
                                                                                <label class="form-check-label" for="Varicella">
                                                                                    Varicella (chickenpox)
                                                                                </label>
                                                                            </div>
                                                                            <?php $a11=1; ?>
                                                                        @endif
                                                                    </div>
                                                                @endforeach

                                                                @if($a1!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Diphtheria, pertussis, and tetanus" id="DiphtheriaPertussisTetanus" disabled>
                                                                        <label class="form-check-label" for="DiphtheriaPertussisTetanus">
                                                                            Diphtheria, pertussis, and tetanus
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a2!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Hepatitis A" id="HepatitisA" disabled>
                                                                        <label class="form-check-label" for="HepatitisA">
                                                                            Hepatitis A
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a3!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Hepatitis B (HepB)" id="HepatitisB" disabled>
                                                                        <label class="form-check-label" for="HepatitisB">
                                                                            Hepatitis B (HepB)
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a4!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Haemophilus influenzae type b (Hib)" id="Hib" disabled>
                                                                        <label class="form-check-label" for="Hib">
                                                                            Haemophilus influenzae type b (Hib)
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a5!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Human papillomavirus vaccine"  id="HumanPapillomavirusVaccine" disabled>
                                                                        <label class="form-check-label" for="HumanPapillomavirusVaccine">
                                                                            Human papillomavirus vaccine
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a6!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Influenza"  id="Influenza" disabled>
                                                                        <label class="form-check-label" for="Influenza">
                                                                            Influenza
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a7!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Meningococcus"  id="Meningococcus" disabled>
                                                                        <label class="form-check-label" for="Meningococcus">
                                                                            Meningococcus
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a8!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Measles, mumps, and rubella (MMR)"  id="MeaslesMumpsRubella" disabled>
                                                                        <label class="form-check-label" for="MeaslesMumpsRubella">
                                                                            Measles, mumps, and rubella (MMR)
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a9!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Pneumococcal"  id="Pneumococcal" disabled>
                                                                        <label class="form-check-label" for="Pneumococcal">
                                                                            Pneumococcal
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a10!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Polio vaccine, inactivated (IPV)"  id="PolioVaccineInactivated" disabled>
                                                                        <label class="form-check-label" for="PolioVaccineInactivated">
                                                                            Polio vaccine, inactivated (IPV)
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                @if($a11!=1)
                                                                    <div class="form-check">
                                                                        <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Varicella (chickenpox)"  id="Varicella" disabled>
                                                                        <label class="form-check-label" for="Varicella">
                                                                            Varicella (chickenpox)
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                                    @if($a12!=1)
                                                                        <div class="form-check">
                                                                            <input class="immunization_class form-check-input clsEnable" type="checkbox" name="immunization" value="Covid-19"  id="Covid-19" disabled>
                                                                            <label class="form-check-label" for="Covid-19">
                                                                                Covid-19
                                                                            </label>
                                                                        </div>
                                                                    @endif


                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- checkboxes ends  --}}
                                                </div>

                                                <div class="row" style="margin-top: 30px">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Document Attachments</b></h6>
                                                        <div align="right">
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#attachDocument">
                                                                <i class="fs-6" data-feather="plus"></i>
                                                                <div class="d-inline pt-1">Add</div>
                                                            </button>
                                                        </div>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                <thead class="bg-secondary">
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Title</th>
                                                                    <th>Description</th>
                                                                    <th>Attachment</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                <?php $sl=0?>
                                                                @foreach($studentAttachment as $sa)
                                                                    <tr>
                                                                        <th scope="row">{{++$sl}}</th>
                                                                        <td>{{$sa->title}}</td>
                                                                        <td>{{$sa->description}}</td>
                                                                        <td>
                                                                            <a target="_blank" href="{{asset("storage/attachments/".$sa->attachment_name)}}">attachment</a>
                                                                        </td>
                                                                        <td>
                                                                            <a href="{{route('delete-attachment',$sa->id)}}" onclick="return confirm('Are you sure want to delete?')">
                                                                                <i class="fa fa-trash-o" style="color: red"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--  medical records tab 1 ends  --}}

                                            {{-- incidents tab 2 --}}
                                            <div class="tab-pane m-t-10 fade" id="incidents">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Routine check-ups</b></h6>
                                                        <div align="right">
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#routine">
                                                            <i class="fs-6" data-feather="plus"></i>
                                                            <div class="d-inline pt-1">Add</div>
                                                        </button>
                                                        </div>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                <thead class="bg-secondary text-center">
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Date</th>
                                                                    <th>Height(cms)</th>
                                                                    <th>Weight(kgs)</th>
                                                                    <th>BMI</th>
                                                                    <th>Left Eye Sight</th>
                                                                    <th>Right Eye Sight</th>
                                                                    <th>Comment</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                @foreach($studentRoutineCheckUpLogs as $key=>$rcu)
                                                                    <?php $BMI=round($rcu->weight/(pow($rcu->height/100,2)))?>

                                                                    <tr id="checkup{{$rcu->id}}">
                                                                        <th scope="row">{{++$key}}</th>
                                                                        <th>{{\Carbon\Carbon::parse($rcu->check_up_date)->format('d-m-Y')}}</th>
                                                                        <td>{{$rcu->height}}</td>
                                                                        <td>{{$rcu->weight}}</td>
                                                                        <td>
                                                                            {{$BMI}}
                                                                            @if($BMI>=30)
                                                                                <label style="color: red">(Obese)</label>
                                                                            @elseif($BMI>=25 && $BMI<30)
                                                                                (Overweight)
                                                                            @elseif($BMI>=18 && $BMI<25)
                                                                                <label style="color: green">(Healthy)</label>
                                                                            @elseif($BMI<18)
                                                                                (Underweight)
                                                                            @endif
                                                                        </td>
                                                                        <td>{{$rcu->eye_left}}</td>
                                                                        <td>{{$rcu->eye_right}}</td>
                                                                        <td>{{$rcu->comment}}</td>
                                                                        <td><a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteCheckup({{$rcu->id}})" style="color: red"></i></a></td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Incident</b></h6>
                                                        <div align="right">
                                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                                <i class="fa fa-info-circle" aria-hidden="true"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#inci">
                                                                <i class="fs-6" data-feather="plus"></i>
                                                                <div class="d-inline pt-1">Add</div>
                                                            </button>
                                                        </div>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                <thead class="bg-secondary text-center">
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Date</th>
                                                                    <th>Incident</th>
                                                                    <th>Comment</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                @foreach($studentIncidentLogs as $key=>$sil)
                                                                    <tr id="incident{{$sil->id}}">
                                                                        <th scope="row">{{++$key}}</th>
                                                                        <th>{{Carbon\Carbon::parse($sil->incident_date)->format('d-m-Y')}}</th>
                                                                        <td>{{$sil->incident_name}}</td>
                                                                        <td>{{$sil->comment}}</td>
                                                                        <td><a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteIncident({{$sil->id}})" style="color: red"></i></a></td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="tab-pane m-t-10 fade" id="medicalRecords">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <div class="form-group clearfix">
                                                            <div class="row ">
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Blood Group : {{$studentBloodGroup}} </b></h6>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Allergies : </b></h6>
                                                                    @php $a=null @endphp
                                                                    @foreach($studentAllergies as $sa)
                                                                        @php $a.=$sa->allergy_name."," @endphp
                                                                    @endforeach
                                                                    @php $a=rtrim($a,", "); @endphp
                                                                    <span>{{$a}}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group  clearfix">
                                                            <div class="row" >
                                                                <div class="col-sm-6">
                                                                    <h6> <b> Medications </b></h6>
                                                                    {{$a=null}}
                                                                    @foreach($studentMedications as $sm)
                                                                        @php $a.=$sm->medication_name."," @endphp
                                                                    @endforeach
                                                                    @php $medications=rtrim($a,", "); @endphp
                                                                    <span>{{$medications}}</span>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <h6> <b>  Medical Notes </b></h6>
                                                                    <span>{{$studentMedicalNote}}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- checkboxes  --}}
                                                    <div class="col-6" style="margin-top: 30px">
                                                        <h6> <b> Immunization </b></h6>
                                                        <div class="form-group m-0">
                                                            <div class="custom-controls-stacked">

                                                                <?php $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8=$a9=$a10=$a11=0?>
                                                                @foreach($studentImmunization as $si)
                                                                    <label class="custom-control custom-checkbox">
                                                                        @if(($si->immunization_name)=="Diphtheria, pertussis, and tetanus")
                                                                            <input type="checkbox" checked class="custom-control-input clsEnable" name="immunization" value="Diphtheria, pertussis, and tetanus" disabled><span class="custom-control-label">Diphtheria, pertussis, and tetanus</span>
                                                                            <?php $a1=1; ?>
                                                                        @elseif(($si->immunization_name)=="Hepatitis A")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Hepatitis A" disabled><span class="custom-control-label">Hepatitis A</span>
                                                                            <?php $a2=1; ?>
                                                                        @elseif(($si->immunization_name)=="Hepatitis B (HepB)")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Hepatitis B (HepB)" disabled><span class="custom-control-label">Hepatitis B (HepB)</span>
                                                                            <?php $a3=1; ?>
                                                                        @elseif(($si->immunization_name)=="Haemophilus influenzae type b (Hib)")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Haemophilus influenzae type b (Hib)" disabled><span class="custom-control-label">Haemophilus influenzae type b (Hib)</span>
                                                                            <?php $a4=1; ?>
                                                                        @elseif(($si->immunization_name)=="Human papillomavirus vaccine")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Human papillomavirus vaccine" disabled><span class="custom-control-label">Human papillomavirus vaccine</span>
                                                                            <?php $a5=1; ?>
                                                                        @elseif(($si->immunization_name)=="Influenza")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Influenza" disabled><span class="custom-control-label">Influenza</span>
                                                                            <?php $a6=1; ?>
                                                                        @elseif(($si->immunization_name)=="Meningococcus")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Meningococcus" disabled><span class="custom-control-label">Meningococcus</span>
                                                                            <?php $a7=1; ?>
                                                                        @elseif(($si->immunization_name)=="Measles, mumps, and rubella (MMR)")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Measles, mumps, and rubella (MMR)" disabled><span class="custom-control-label">Measles, mumps, and rubella (MMR)</span>
                                                                            <?php $a8=1; ?>
                                                                        @elseif(($si->immunization_name)=="Pneumococcal")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Pneumococcal" disabled><span class="custom-control-label">Pneumococcal</span>
                                                                            <?php $a9=1; ?>
                                                                        @elseif(($si->immunization_name)=="Polio vaccine, inactivated (IPV)")
                                                                            <input type="checkbox" checked class=" custom-control-input clsEnable" name="immunization" value="Polio vaccine, inactivated (IPV)" disabled><span class="custom-control-label">Polio vaccine, inactivated (IPV)</span>
                                                                            <?php $a10=1; ?>
                                                                        @elseif(($si->immunization_name)=="Varicella (chickenpox)")
                                                                            <input type="checkbox" checked class="immunization_class custom-control-input clsEnable" name="immunization" value="Varicella (chickenpox)" disabled><span class="custom-control-label">Varicella (chickenpox)</span>
                                                                            <?php $a11=1; ?>
                                                                        @endif
                                                                    </label>
                                                                @endforeach

                                                                @if($a1!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Diphtheria, pertussis, and tetanus" disabled><span class="custom-control-label">Diphtheria, pertussis, and tetanus</span>
                                                                    </label>
                                                                @endif
                                                                @if($a2!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Hepatitis A" disabled><span class="custom-control-label">Hepatitis A</span>
                                                                    </label>
                                                                @endif
                                                                @if($a3!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Hepatitis B (HepB)" disabled><span class="custom-control-label">Hepatitis B (HepB)</span>
                                                                    </label>
                                                                @endif
                                                                @if($a4!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Haemophilus influenzae type b (Hib)" disabled><span class="custom-control-label">Haemophilus influenzae type b (Hib)</span>
                                                                    </label>
                                                                @endif
                                                                @if($a5!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Human papillomavirus vaccine" disabled><span class="custom-control-label">Human papillomavirus vaccine</span>
                                                                    </label>
                                                                @endif
                                                                @if($a6!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Influenza" disabled><span class="custom-control-label">Influenza</span>
                                                                    </label>
                                                                @endif
                                                                @if($a7!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Meningococcus" disabled><span class="custom-control-label">Meningococcus</span>
                                                                    </label>
                                                                @endif
                                                                @if($a8!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Measles, mumps, and rubella (MMR)" disabled><span class="custom-control-label">Measles, mumps, and rubella (MMR)</span>
                                                                    </label>
                                                                @endif
                                                                @if($a9!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Pneumococcal" disabled><span class="custom-control-label">Pneumococcal</span>
                                                                    </label>
                                                                @endif
                                                                @if($a10!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Polio vaccine, inactivated (IPV)" disabled><span class="custom-control-label">Polio vaccine, inactivated (IPV)</span>
                                                                    </label>
                                                                @endif
                                                                @if($a11!=1)
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class=" custom-control-input clsEnable" name="immunization" value="Varicella (chickenpox)" disabled><span class="custom-control-label">Varicella (chickenpox)</span>
                                                                    </label>
                                                                @endif


                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- checkboxes ends  --}}
                                                </div>

                                                <div class="row" style="margin-top: 30px">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Document Attachments</b></h6>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table card-table table-vcenter text-nowrap data-table">
                                                                <thead >
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Title</th>
                                                                    <th>Description</th>
                                                                    <th>Attachment</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                <?php $sl=0?>
                                                                @foreach($studentAttachment as $sa)
                                                                    <tr>
                                                                        <th scope="row">{{++$sl}}</th>
                                                                        <td>{{$sa->title}}</td>
                                                                        <td>{{$sa->description}}</td>
                                                                        <td>
                                                                            <a target="_blank" href="{{asset("storage/attachments/".$sa->attachment_name)}}">attachment</a>
                                                                        </td>
                                                                        <td>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane m-t-10 fade" id="incidents">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Routine check-ups</b></h6>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table card-table table-vcenter text-nowrap data-table">
                                                                <thead >
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Date</th>
                                                                    <th>Height(cms)</th>
                                                                    <th>Weight(kgs)</th>
                                                                    <th>BMI</th>
                                                                    <th>Comment</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                @foreach($studentRoutineCheckUpLogs as $key=>$rcu)
                                                                    <?php $BMI=round($rcu->weight/(pow($rcu->height/100,2)))?>

                                                                    <tr>
                                                                        <th scope="row">{{++$key}}</th>
                                                                        <th>{{\Carbon\Carbon::parse($rcu->check_up_date)->format('d-m-Y')}}</th>
                                                                        <td>{{$rcu->height}}</td>
                                                                        <td>{{$rcu->weight}}</td>
                                                                        <td>
                                                                            {{$BMI}}
                                                                            @if($BMI>=30)
                                                                                <label style="color: red">(Obese)</label>
                                                                            @elseif($BMI>=25 && $BMI<30)
                                                                                (Overweight)
                                                                            @elseif($BMI>=18 && $BMI<25)
                                                                                <label style="color: green">(Healthy)</label>
                                                                            @elseif($BMI<18)
                                                                                (Underweight)
                                                                            @endif
                                                                        </td>
                                                                        <td>{{$rcu->comment}}</td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <h6> <b> Incident</b></h6>
                                                        <div class="table-responsive vscroll h-250">
                                                            <table class="table card-table table-vcenter text-nowrap data-table">
                                                                <thead >
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Date</th>
                                                                    <th>Incident</th>
                                                                    <th>Comment</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody style="text-align: center">
                                                                @foreach($studentIncidentLogs as $key=>$sil)
                                                                    <tr>
                                                                        <th scope="row">{{++$key}}</th>
                                                                        <th>{{Carbon\Carbon::parse($sil->incident_date)->format('d-m-Y')}}</th>
                                                                        <td>{{$sil->incident_name}}</td>
                                                                        <td>{{$sil->comment}}</td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Footer-->
        </div>

        <!-- example Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel">Example</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                          <div class="row">
                              <div class="col-6">Fever</div>
                              <div class="col-6">100</div>
                          </div>
                          <div class="row">
                              <div class="col-6">Blood Pressure High</div>
                              <div class="col-6">120</div>
                          </div>
                          <div class="row">
                              <div class="col-6">Blood Pressure Low</div>
                              <div class="col-6">80</div>
                          </div>
                          <div class="row">
                              <div class="col-6">Heart Rate</div>
                              <div class="col-6">75/100</div>
                          </div>
                          <div class="row">
                              <div class="col-6">Height</div>
                              <div class="col-6">20 (cm)</div>
                          </div>
                          <div class="row">
                              <div class="col-6">Weight</div>
                              <div class="col-6">30 (kg)</div>
                          </div>
                          <div class="row">
                              <div class="col-6">BMI</div>
                              <div class="col-6"> overweight/underwight/obese</div>
                          </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- attach document Modal -->
        <div class="modal fade" id="attachDocument" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="post" action="{{route("save-student-attachment",$student_id)}}"  enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Attach New Document</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label"> Title</label>
                                <input type="text" class="form-control" id="" name="Title" required>
                            </div>
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label">Description</label>
                                <input type="text" class="form-control" id="" name="Description" required>
                            </div>
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label">Attach File</label>
                                <div class="form-control">
                                    <input type="file" name="attachment">
{{--                                    <label class="custom-file-label"></label>--}}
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

        <!-- Routine check-ups Modal -->
        <div class="modal fade" id="routine" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="post" action="{{route("save-routine-check-up",$student_id)}}">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Add routine check up</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label"> Date</label>
                                <input type="date" class="form-control" id="" name="RoutineCheckUpDate" required>
                            </div>
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label">Height(cms)</label>
                                <input type="text" class="form-control onlyNumeric" id=""  name="height" required>
                            </div>
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label">Weight(kgs)</label>
                                <input type="text" class="form-control onlyNumeric" id="" name="weight" required>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        {{--<span style="color: #ff0000">*</span>--}}<label for="" class="text-success form-label">Left Eye Sight</label>
                                        <input type="text" class="form-control" id="" name="eye_left">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        {{--<span style="color: #ff0000">*</span>--}}<label for="" class="text-success form-label">Right Eye Sight</label>
                                        <input type="text" class="form-control" id="" name="eye_right">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <span style="color: #ff0000">*</span><label for="recipient-name" class="text-success form-label">Comment</label>
                                <textarea rows="2" class="form-control" placeholder="Enter About your description" name="comment" required></textarea>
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


        <!-- Incident Modal -->
        <div class="modal fade" id="inci" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="post" action="{{route("save-student-incident",$student_id)}}">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Add</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="recipient-name" class="text-success form-label"> Date</label>
                                <input type="date" class="form-control" id="" name="incidentDate" required>
                            </div>
                            <div class="form-group">
                                <label for="recipient-name" class="text-success form-label">Incident Name</label>
                                <input type="text" class="form-control" name="incidentName" required>
                            </div>
                            <div class="form-group">
                                <label for="recipient-name" class="text-success form-label">Comment</label>
                                <textarea rows="2" class="form-control"  placeholder="Enter About your description" name="incidentComment" required></textarea>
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
@endsection
@section('custom-script')
    <script src="https://www.jqueryscript.net/demo/Tiny-Text-Field-Based-Tags-Input-Plugin-For-jQuery-Tagify/jQuery.tagify.js"></script>
    <script>
        function ajaxDeleteIncident(ID){
            let r = confirm("Do you want to delete");
            if (r == true) {
                $.ajax({
                    type  : "GET",
                    url     : "{{route('delete-record')}}",
                    dataType: "json",
                    data: {
                        incident_id   :   ID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            $('#incident' + ID).remove();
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

        function ajaxDeleteCheckup(ID){
            let r = confirm("Do you want to delete");
            if (r == true) {
                $.ajax({
                    type  : "GET",
                    url     : "{{route('delete-checkup')}}",
                    dataType: "json",
                    data: {
                        checkup_id   :   ID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            $('#checkup' + ID).remove();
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

        function fieldOnClickFunction(xx,label_name) {
            /*console.log({{$student_id}})
            $(xx).addClass('fiels-disabled')*/
        }

        function fieldOnBlurFunction(xx,label_name) {
            // if ($(xx).val()!=""){
            console.log(($(xx).val().split(",")))
            var student_id = {{$student_id}}
            var fieldValue = $(xx).val().split(",")
            if(label_name=="Allergies"){
                custom_url="{{route('student-allergies')}}";
            }
            else if(label_name=="Medication"){
                custom_url="{{route('student-medications')}}";
            }
            $.ajax({
                method: "PUT",
                url: custom_url,
                dataType: "json",
                data: {
                    student_id:student_id,
                    fieldValue: fieldValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("successfully");
                    console.log(response);
                    $("#message").html("");
                    $("#message").fadeIn();
                    $("#message").html(label_name+" Updated Successfully");
                    $("#message").fadeOut(3000);
                },
                error: function () {
                    console.log("error");
                }
            })
            // }
        }

        $(function () {
            $('#home_student').removeClass("active show");
            $('#health_record').addClass("active show");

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
            @if($write)
                /*$('#allergy').tagify();*/
            @endif

            $("#MedicalNote").blur(function() {
                //console.log($("#MedicalNote").val());

                var url = "{{route('student-medical-note')}}";
                var medicalNote = $("#MedicalNote").val();
                $.post(url, {
                        student_id: "{{$student_id}}",
                        medicalNote: medicalNote,
                        _token: "{{csrf_token()}}"
                    },
                    function (data) {
                        if (data.status === "success") {
                            $("#message").html("");
                            $("#message").fadeIn();
                            $("#message").html("Medical Note Updated Successfully");
                            $("#message").fadeOut(3000);
                        } else {
                            alert("error");
                        }
                    })

            });

            $('#bloodGroup').on('change', function() {
                //alert( this.value);
                if(this.value!=0){
                    var url = "{{route('student-blood-group')}}";
                    var bloodGroup=this.value;
                    $.post(url,{
                            student_id:"{{$student_id}}",
                            bloodGroup:bloodGroup,
                            _token:"{{csrf_token()}}"
                        },
                        function (data) {
                            if(data.status==="success"){
                                $("#message").html("");
                                $("#message").fadeIn();
                                $("#message").html("Blood Group Updated Successfully");
                                $("#message").fadeOut(3000);
                            }else{

                            }
                        })
                }
            });

            $('.immunization_class').click(function(){
                console.log($(this).val());
                var url = "{{route('student-immunization')}}";
                var studentImmunization=$(this).val();
                $.post(url,{
                        student_id:"{{$student_id}}",
                        studentImmunization:studentImmunization,
                        _token:"{{csrf_token()}}"
                    },
                    function (data) {
                        if(data.status==="success"){
                            $("#message").html("");
                            $("#message").fadeIn();
                            $("#message").html("Updated Successfully");
                            $("#message").fadeOut(3000);
                        }else{
                            alert("error");
                        }
                    })

            });


        });
    </script>
@endsection


