<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MARKSHEET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="{{URL::asset('new_UI/marksheet.css')}}" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
</head>
<body>
<div class="content-area">
    <div class="container-fluid">
        <div class="box">

            <div class="box-body">
                <form action="{{route('get-academic-reports')}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-3">
                            <div class="form-group">
                                <label class="text-success form-label" for="">From</label>
                                <input class="form-control" type="date" value="{{$date_from}}" name="date_from">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Till</label>
                                <input class="form-control" type="date" value="{{$date_till}}" name="date_till">
                            </div>
                        </div>
                        <div class="col-2">
                            <input class="btn btn-primary" type="submit" value="submit" style="margin-top: 11%;">
                        </div>
                    </div>
                </form>

                @if($show == 2)
                    <div align="center">
                        <button id="btn" class="btn" style="background-color: green; color: white">Generate</button>
                    </div>
                    <div align="center">
                        <div class="page page-1" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                            <h1 class="text-center" style="font-weight: bolder; font-family: 'Times New Roman', serif">SUMMARY REPORT</h1>
                            <div class="row" style="margin-top: 2%">
                                <div class="col-4 text-center">
                                    <span class="light-logo" style="width: 60%;"><img src="{{asset("/storage/Settings/OrganizationProfile/".$objSchool->inst_logo)}}" style="width: 63px;" alt="logoo"></span>
                                </div>
                                <div class="col-6">

                                </div>
                            </div>

                            <div class="text-center">
                                <h3>{{$objSettings->inst_name}}</h3>
                                <h3>Subject: Interim Summary report of ERP System</h3>
                                <h4 style="margin-top: 2%">Date: 11.05.2021</h4>
                                <h4 style="margin-top: 2%">Prepared By: Apexaspire Digicom Solutions Team</h4>
                            </div>

                            <div align="center" style="/*margin-top: 4%; margin-left: 25%; */width: 50%; border: dashed green">
                                <h1 class="text-center" style="font-weight: bolder; font-family: 'Times New Roman', serif">ApexaspireDigicom Solutions</h1>
                                <h4 style="margin-top: 4%"><b>To:</b> Fr.Principal ( Principal {{$objSettings->inst_name}})</h4>
                                <h4 style="margin-top: 7%"><b>From:</b> ApexaspireDigicom Solutions Team</h4>
                            </div>
                            <div style="margin-top: 10%">
                                <h3 style="color: darkred"><b>Introduction:</b></h3>
                                <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold" disabled>
                                                    Apexaspire’s "Infotute" ERP solution is	envisaged to simplify and automate school administration	process	right from pre-admissions, class management, examinations, librarycmanagement, fee management, automated attendance, time table etc. It is fully browserbased application which includes online access to bring parents, teachers, and students on a common interactive platform. Here the users have role-based	access	right, based on which they can use the ERP management system.
                                                     The Summary Report has	been generated digitally on	the	basis of the data capture on ERP for St. Anthony’s EM School, right	from Students enrollment/admission, Teacher and Staff enrollment Academic Structure	and	Timetable, mapping of Core and Elective	subjects, provision	for	Learning Management	System as well as	Financial/Fees summary report. The Summary report has the below mentioned points and features, which will be mailed	to you every quarterly by	our	team, o as requested by	the	School Management from time	to time. The below mentioned points/reports	are	not	exhaustive,	and	more features and reports will be available	to the School management, from time	to time, with	the	progress of	the	academic year. The application is available	both on	Web	and	Mobile App version for the user	to access. Further, the School	Management can generate	the	different reports from the application itself, by the single click of a	mouse.
                                                    • Student Enrolment Status
                                                    • Teacher Enrolment Status
                                                    • Staff Enrolment Status
                                                    • Academic Structure Status
                                                    • Subjects Allocation for Core and Elective
                                                    • Learning Management System integration
                                                    • Financial Summary and details audit as on dated
                                                </textarea>
                            </div>
                        </div>
                        <p>..........................................page break.............................................</p>
                    </div>
                    <div align="center">
                        <div class="page page-2" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                            <h3 style="margin-top:5%; color: darkred"><b>Background:</b></h3>
                            <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold" disabled>
                                                  Our School ERP is a cloud	based online education management system which enables the different stakeholders of the school to use and operate many of integrated inter-related modules, and manage the administration of school efficiently. The system is accurate and reliable and can be conveniently accessed from school intranet as well as public internet. The availability of mobile app enable the "tutor	and the taught" to have knowledge in "one’s own hand". The Online Classroom Application clubbed with Learning Management System, empowers the students to	access the various	learning contents, from the comfort of their home, in this major pandemic scenario.
                                                      "The waste of plenty is the resource of scarcity".
                                                                                                        - Thomas Love Peacock
                                                    Infotute ERP management solution will enable the school to manage the human and physical resource at its optimum level. Different reports relating to stocks, physical assets, attendance, finance and accounts can be generated from the system time to time.
                                                </textarea>
                            <h3 style="margin-top:5%; color: darkred"><b>Scope:</b></h3>
                            <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold" disabled>
                                                                                     "A person who never made a mistake never tried anything new."
                                                                                                                                                                                           o Albert Einstein
                                                    As stated above our “Infotute” ERP solution is designed to generate different reports, for the management, for the overall progress and development of the school. Data has to be fed into the system regularly to generate the required information. We congratulate St. Anthony’s English Medium School for having started the process of going completely digital and online from the current session. We shall extend our dedicated support and service to you in this venture and guide you with our skills and expertise, where ever necessary. The report which we have collated for you initially, has some limitations which are stated below-
                                                    1. Some student’s data (around 226), who have been enrolled are without photo. This limits us to create the ID cards for the students, which will hamper the automated attendance system in our solution.
                                                    2. The photo of teacher and staff data, which has been enrolled in the application, are awaited from your end.
                                                    3. The teachers have to mapped to the different subjects, taught by them. They can use our Learning Management System created in the solution for uploading any notes, assignments, worksheets etc.
                                                    4. Our Fees Management Solution has been designed to capture the data, in terms of collection through offline and online. The data regarding offline cash collection has be systematically entered in the application and mapped with respective students, class wise and section wise. For online collection, we have incorporated the Bill desk Payment Gateway, in your School’s website, for the parents to make the payment. Correct entry of data will facilitate the accurate information from the application, for your report and reference.
                                                </textarea>
                        </div>
                        <p>..........................................page break.............................................</p>
                    </div>



                    @php $avg = 0; @endphp
                    <div align="center" style="margin-top: 3%">
                        <div class="page page-3" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);" {{--style="width: 210mm; height: 297mm; border: 2px solid rgb(2,2,2);"--}}>
                            <h3 style="background-color: navy; color:white; padding: 1%">Attendance Report</h3>
                            {{-- @foreach($sections_all_details  as  $section)
                                 <div>
                                     <h4 style="background-color: #8d8dff; color:white; padding: 0.5%">Class {{$section->section}}:</h4>
                                     <div class="row"  style="margin-top: 2%; margin-bottom: 2%">
                                         @foreach($section->status as $status)
                                             <div class="col-6">
                                                 @php
                                                     if($status->section <> 0){
                                                         $avg =  ($status->student_attendance_count/$status->section) ;
}
else{
 $avg = 0;
}
                                                 @endphp
                                                 <span>{{$status->status_name}} : --}}{{--{{$status->student_attendance_count}}---{{$status->section}}--}}{{-- {{$avg}}</span>
                                             </div>
                                         @endforeach
                                     </div>
                                 </div>
                             @endforeach--}}
                            <table align="center" class="table table-bordered" style="width: 80%;">
                                <thead class="text-center" style="background-color: #8d8dff;">
                                <tr>
                                    <th scope="col" style="background-color: #8d8dff; color: white">Class Name</th>
                                    <th scope="col" style="background-color: #8d8dff; color: white">Total Students</th>
                                    <th scope="col" style="background-color: #8d8dff; color: white">Average Present</th>
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @foreach($sections_all_details  as  $section)
                                    <tr>
                                        <th>{{$section->section}}</th>
                                        @foreach($section->status as $status)
                                            @php
                                                if($status->section <> 0){
                                                    $avg =  ($status->student_attendance_count/$status->section) ;
}
else{
$avg = 0;
}
                                            @endphp
                                            <td>{{App\Services\MyHelper::getStudentAssigned('section',$status->section_id)}}</td>
                                            <td>
                                                <span>{{--{{$status->status_name}} :--}} {{--{{$status->student_attendance_count}}---{{$status->section}}--}} {{$avg}}</span>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="box">
                                <div align="center" class="box-body"{{-- style="margin-top: 5%;"--}}>
                                    <canvas id="myChart3" height="450px" style="width: 80%"></canvas>
                                </div>
                            </div>
                        </div>
                        <p>..........................................page break.............................................</p>
                    </div>
                    <div align="center" style="margin-top: 3%">

                            <div class="page page-4" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                <h3 style="background-color: navy; color:white; padding: 1%; margin-top: 5%">A Summary of Fee collection</h3>

                                <div class="table-responsive" style="margin-top: 3%">
                                    <table class="table table-bordered"  style="width: 80%;">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th style="background-color: #8d8dff; color: white">sl</th>
                                            <th style="background-color: #8d8dff; color: white">Account Name</th>
                                            <th style="background-color: #8d8dff; color: white">Account No</th>
                                            <th style="background-color: #8d8dff; color: white">Total Collection(Rs)</th>
                                            <th style="background-color: #8d8dff; color: white">Todays Collection(Rs)</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @foreach($allAccounts as $index=>$singleAccount)
                                            <tr>
                                                <td>{{$index+1}}</td>
                                                <td>{{$singleAccount->account_name}}</td>
                                                <td>{{$singleAccount->account_number}}</td>
                                                <td>{{\App\Services\MyHelper::financeAccountCollection($singleAccount->id)}}</td>
                                                <td> {{\App\Services\MyHelper::financeAccountCollection($singleAccount->id,1)}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <h4 style="margin-top: 5%"><b>Payment Mode Summary:</b></h4>
                                <table align="center" class="table table-bordered" style="width: 50%; margin-top: 2%">
                                    <thead class="text-center">
                                    <tr>
                                        <th style="background-color: #8d8dff; color: white">Payment Method</th>
                                        <th style="background-color: #8d8dff; color: white">Total</th>
                                    </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    @foreach($allFeesType as $type)
                                        <tr>
                                            <td>{{$type->fees_type}}</td>
                                            <td>{{$type->tot_paid}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="box">
                                    <div align="center" class="box-body"{{-- style="margin-top: 5%;"--}}>
                                        <canvas id="myChart4" height="500px" style="width: 70%"></canvas>
                                    </div>
                                </div>
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>
                    <div align="center" style="margin-top: 3%">

                            <div class="page page-5" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                <h4 style="margin-top: 5%"><b>Fee Head Summary:</b></h4>
                                <table align="center" class="table table-bordered" style="width: 70%; margin-top: 2%">
                                    <thead class="bg-success-light text-center" style="color: black">
                                    <tr>
                                        <th>PAYMENT METHOD</th>
                                        <th>FEES NAME</th>
                                        <th>TOTAL</th>
                                    </tr>
                                    </thead>
                                    <tbody class="text-center">

                                    @foreach($allFeesType as $type)
                                        <tr>
                                            <td>{{$type->fees_type}}</td>
                                            <td>
                                                @foreach($type->fees_name as $fee)
                                                    <p>{{$fee->fees_name}}</p>
                                                @endforeach
                                                {{--<p> CASH TOTAL</p>--}}
                                            </td>
                                            <td>
                                                @foreach($type->fees_name as $fee)
                                                    <p>{{$fee->tot_amount}}</p>
                                                @endforeach
                                                {{--<p></p>--}}
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>
                    <div align="center" style="margin-top: 3%">

                            <div class="page page-6" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                <h4 style="margin-top: 5%"><b>Assessment Status:</b></h4>
                                @foreach($GradePeriod  as  $gp)
                                    @if($gp->name == "Unit Test-1")
                                    <h4 style="margin-top: 5%"><b>{{$gp->name}}</b></h4>
                                    <table align="center" class="table table-bordered" style="width: 80%; margin-top: 2%">
                                        <thead class="text-center" style="background-color: #8d8dff;">
                                        <tr>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Class Name</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Highest</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Average</th>
                                        </tr>
                                        </thead>
                                        <tbody class="text-center">

                                        @foreach($gp->Section  as  $Section)
                                            @php
                                                $gp_grades    =   \App\Services\MyHelper::getSectionGpValues($gp->id,$Section->section_id);
                                            @endphp
                                            <tr>
                                                <td>{{$Section->name}}</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[1]}} @else N/A @endif</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[0]}} @else N/A @endif</td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                    <div class="box">
                                        <div align="center" class="box-body" style="margin-top: 5%;">
                                            <canvas id="myChart{{$gp->id}}" height="500px" style="width: 70%"></canvas>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>
                    <div align="center" style="margin-top: 3%">

                            <div class="page page-6" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                @foreach($GradePeriod  as  $gp)
                                    @if($gp->name == "HALF YEARLY")
                                    <h4 style="margin-top: 5%"><b>{{$gp->name}}</b></h4>
                                    <table align="center" class="table table-bordered" style="width: 80%; margin-top: 2%">
                                        <thead class="text-center" style="background-color: #8d8dff;">
                                        <tr>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Class Name</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Highest</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Average</th>
                                        </tr>
                                        </thead>
                                        <tbody class="text-center">

                                        @foreach($gp->Section  as  $Section)
                                            @php
                                                $gp_grades    =   \App\Services\MyHelper::getSectionGpValues($gp->id,$Section->section_id);
                                            @endphp
                                            <tr>
                                                <td>{{$Section->name}}</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[1]}} @else N/A @endif</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[0]}} @else N/A @endif</td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                    <div class="box">
                                        <div align="center" class="box-body" style="margin-top: 5%;">
                                            <canvas id="myChart{{$gp->id}}" height="500px" style="width: 70%"></canvas>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>
                    <div align="center" style="margin-top: 3%">

                            <div class="page page-6" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                @foreach($GradePeriod  as  $gp)
                                    @if($gp->name == "Unit Test-2")
                                    <h4 style="margin-top: 5%"><b>{{$gp->name}}</b></h4>
                                    <table align="center" class="table table-bordered" style="width: 80%; margin-top: 2%">
                                        <thead class="text-center" style="background-color: #8d8dff;">
                                        <tr>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Class Name</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Highest</th>
                                            <th scope="col" style="background-color: #8d8dff; color: white">Average</th>
                                        </tr>
                                        </thead>
                                        <tbody class="text-center">

                                        @foreach($gp->Section  as  $Section)
                                            @php
                                                $gp_grades    =   \App\Services\MyHelper::getSectionGpValues($gp->id,$Section->section_id);
                                            @endphp
                                            <tr>
                                                <td>{{$Section->name}}</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[1]}} @else N/A @endif</td>
                                                <td>@if($gp_grades[2]<>"") {{$gp_grades[0]}} @else N/A @endif</td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                    <div class="box">
                                        <div align="center" class="box-body" style="margin-top: 5%;">
                                            <canvas id="myChart{{$gp->id}}" height="500px" style="width: 70%"></canvas>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>

                    <div align="center" style="margin-top: 3%">

                            <div class="page page-9" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                                <h3 style="margin-top:5%; color: darkred"><b>Conclusion:</b></h3>
                                <textarea class="form-control ckeditor" cols="30" rows="5" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                We believe "Service is the key to success". Hence, we strive hard on our service part and we acknowledge our client’s valuable feed back and guidance without which we are incomplete.Based on above mentioned details, we would like to recommend some suggestions which will benefit in production of details report from the ERP system which has been incorporated in your esteemed institution.
                                            </textarea>

                                <h3 style="margin-top:5%; color: darkred"><b>Recommendations:</b></h3>
                                <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                We would like to recommend the following things, which would enable your institute to have the real feel of an ERP system.
                                                1. The teachers should use their individual log in credentials to upload assignment and home works for their respective subjects they teach in the system through the mobile application / web
application as suitable.
                                                2. For intake of fees proper entry related to mode of payment by the parents should be mentioned in the fees collection method.
                                                3. As provided above photographs of mentioned students should be provided in the system for the ID card generation without which it will be not feasible from our end to generate the ID card for
students as well as teachers.
                                                4. For proper implementation of the ERP, cooperation from both ends is compulsory. Hence, we need proper and adequate data from your end and our commitment to produce the desired result.
                                                5. We acknowledge your staff dedication; hence we need some more essential data from your end related to library, school infrastructure and calculation related to examination setting of various
subjects related to each class of your institute. We will be waiting for such valuable data for formation of other modules.
                                                6. All the datasheet against this report is present on the file name “Infotute English Medium School Datssheet 11.05.2021”
                                            </textarea>
                                <div align="center" {{--style="margin-top: 10%; margin-left: 25%; width: 50%;"--}}>
                                    <img src="{{URL::asset('new_UI/images/apex.png')}}">
                                    <h4 style="margin-top: 7%"><b>
                                            <p>Apex Aspire Digicom Solutions</p>
                                            <p>502, Protech Center, Ganeshguri,</p>
                                            <p>Guwahati, Assam, 781005</p>
                                            <p>Contact: 9435011179/7086020908/</p>
                                        </b></h4>
                                </div>
                            </div>
                            <p>..........................................page break.............................................</p>

                    </div>

                @endif
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
        @if($show == 2)

            window.jsPDF = window.jspdf.jsPDF;
        const pages = document.getElementsByClassName('page');

        btn.addEventListener('click', function(){
            $('#btn').attr('disabled', true);
            $('#btn').text('Generating');

            html2PDF(pages, {
                jsPDF: {unit: 'pt', format: 'a4',},
                margin: {top: 15, right: 15, bottom: 15, left: 15,},
                imageQuality: 1,
                html2canvas: {
                    dpi: 150,
                    scale:2,
                    letterRendering: true,
                    useCORS: true
                },
                autoResize: true,
                imageType: 'image/jpeg',
                output: './pdf/generate.pdf'
            })
        });

        @foreach($GradePeriod  as  $gp)
        @php
            $phplabel =   [];
            $phpusers  =   [];
            $phpavg  =   [];

                    foreach($gp->Section as $Section){
                    $phplabel[]  =  $Section->name;
                        $gp_grades2    =   \App\Services\MyHelper::getSectionGpValues($gp->id,$Section->section_id);
                    if ($gp_grades2[2] <> ""){
                        $phpusers[]  =  $gp_grades2[1];
                        $phpavg[]    =  $gp_grades2[0];
                    }
                    else{
                        $phpusers[]  =  0;
                        $phpavg[]    =  0;
                    }
                    }

        @endphp

    var labels{{$gp->id}} =  @php echo json_encode($phplabel) @endphp;
    var users{{$gp->id}} =  @php echo json_encode($phpusers) @endphp;
    var avg{{$gp->id}} =  @php echo json_encode($phpavg) @endphp;

    const data{{$gp->id}} = {
        labels: labels{{$gp->id}},
        datasets: [
            {
            label: 'Hgt',
            backgroundColor: 'rgb(21,168,246)',
            borderColor: 'rgb(16,172,243)',
            data: avg{{$gp->id}},
        },
            {
            label: 'Avg',
            backgroundColor: 'rgb(255,99,132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users{{$gp->id}},
        },
        ]
    };
    const config{{$gp->id}} = {
        type: 'bar',
        data: data{{$gp->id}},
        options: {
            responsive: false,
            indexAxis: 'x',
            scale: {
                min: 0,
                max: 100,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {
                xAxes: [{
                    display: true,
                    scaleLabel: {
                        display: true,
                        labelString: 'Month',
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        stepSize: 1
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        steps: 10,
                        stepValue: 5,
                        min: 0,
                        max: 5,
                        precision: 0,
                        stepSize: 1
                    }
                }]
            },
        }
    };
    const myChart{{$gp->id}} = new Chart(
        document.getElementById('myChart'+'{{$gp->id}}'),
        config{{$gp->id}}
    );
@endforeach

        @php
            $phplabel2 =   [];
            $phpusers2  =   [];
            foreach($sections_all_details  as  $sec){
                    $phplabel2[]  =  $sec->section;
                    foreach($sec->status as $status){
                    if ($status->section <> 0){
                        $phpusers2[]  =  ($status->student_attendance_count/$status->section);
                    }
                    else{
                        $phpusers2[]  =  0;
                    }
                    }
            }
        @endphp

    var labels3 =  @php echo json_encode($phplabel2) @endphp;
    var users3 =  @php echo json_encode($phpusers2) @endphp;

    const data3 = {
        labels: labels3,
        datasets: [{
            label: 'Attendance',
            backgroundColor: 'rgb(255,99,132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users3,
        }]
    };
    const config3 = {
        type: 'bar',
        data: data3,
        options: {
            responsive: false,
            indexAxis: 'y',
            scale: {
                min: 0,
                max: 100,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {
                xAxes: [{
                    display: true,
                    scaleLabel: {
                        display: true,
                        labelString: 'Month',
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        stepSize: 1
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        steps: 10,
                        stepValue: 5,
                        min: 0,
                        max: 5,
                        precision: 0,
                        stepSize: 1
                    }
                }]
            },
        }
    };
    const myChart3 = new Chart(
        document.getElementById('myChart3'),
        config3
    );

            @php
                $phplabel4 =   [];
                $phpusers4  =   [];
                foreach($allFeesType  as  $type){
                        $phplabel4[]  =  $type->fees_type;

                        if ($type->tot_paid <> 0){
                            $phpusers4[]  =  ($type->tot_paid);
                        }
                        else{
                            $phpusers4[]  =  0;
                        }

                }
            @endphp

        var labels4 =  @php echo json_encode($phplabel4) @endphp;
        var users4 =  @php echo json_encode($phpusers4) @endphp;

        const data4 = {
            labels: labels4,
            datasets: [{
                label: 'Fees',
                backgroundColor: 'rgb(83,69,224)',
                borderColor: 'rgb(20,2,184)',
                data: users4,
            }]
        };
        const config4 = {
            type: 'bar',
            data: data4,
            options: {
                responsive: false,
                indexAxis: 'x',
                scale: {
                    min: 0,
                    max: 100,
                    callback: function (value) { if (Number.isInteger(value)) { return value; } },
                    stepSize: 1
                },
                scales: {
                    xAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Month',
                            callback: function (value) { if (Number.isInteger(value)) { return value; } },
                            stepSize: 1
                        }
                    }],
                    yAxes: [{
                        display: true,
                        ticks: {
                            beginAtZero: true,
                            callback: function (value) { if (Number.isInteger(value)) { return value; } },
                            steps: 10,
                            stepValue: 5,
                            min: 0,
                            max: 5,
                            precision: 0,
                            stepSize: 1
                        }
                    }]
                },
            }
        };
        const myChart4 = new Chart(
            document.getElementById('myChart4'),
            config4
        );
        @endif
</script>

</body>
</html>
