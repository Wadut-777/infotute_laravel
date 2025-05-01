<style>
    #table td{
        font-size: 10px;
    }
</style>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
{{--<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Document</title>
   --}}{{-- <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>--}}{{--
</head>--}}
@foreach($student_all_details as $stu)
    @foreach($stu as $student)
        <body >
        <div style="break-after:page;">
        <div align="center">
            <div style="font-size: 20pt; color: #385623">DELHI PUBLIC SCHOOL JORHAT</div>
            <div style="color:#385623">Borbheti Namghar Road, Rowriahjaan, Opposite Haroocharai Tea Estate</div>
            <div style="color:#385623">P.O Charingia, P.S : Pulibor, Jorhat, Pin:785006</div>
            <div style="color:#385623; font-size: 10pt">TRANSFER CERTIFICATE</div>

        </div>
     <table id="table" align="center" class="table table-bordered table-center" >
         <tbody>
         <tr>
             <td  colspan="2">
             <div class="row">
                 <div class="col-4"> Book No:</div>
                 <div class="col-4">Sl.No:</div>
                 <div class="col-4">Admission No.:{{$student->admission_no}}</div>
             </div>
             </td>
         </tr>

         <tr>
             <td>1. Name of Pupil</td>
             <td>{{$student->name}}</td>
         </tr>

         <tr>
             <td>2. Father&rsquo;s/Guardian&rsquo;s Name</td>
             <td>{{$student->father_name}}</td>
         </tr>

         <tr>
             <td>Mother&rsquo;s Name</td>
             <td>{{$student->mother_name}}</td>
         </tr>

         <tr>
             <td>(A) Nationality</td>
             <td>
                 @foreach($details as $detail)
                     @if($detail->label_name=="Nationality")
                         {{$detail->value}}
                     @endif
                 @endforeach
             </td>
         </tr>

         <tr>
             <td>(B) Religion and Caste </td>
             <td>
                 {{--@foreach($allDynamicFields as $df)
                 @foreach($details as $detail)
                     @if($detail->ftype=="select")

                     @foreach($options as $fo)
                             @if(($df->id==$fo->dynamic_field_id))
                                 @if($detail->foid==$fo->id)
                                     {{$fo->option_name}}
                                 @endif
                             @endif

                 @endforeach
                         @endif
                 @endforeach
                 @endforeach

                     @foreach($details as $detail)
                         @foreach($options as $fo)
                             @if($detail->foid==$fo->id)
                                 {{$fo->option_name}}
                             @endif
                         @endforeach
                     @endforeach--}}
             </td>
         </tr>

         <tr>
             <td>Whether the candidate belongs to scheduled caste or Scheduled tribe. </td>
             <td></td>
         </tr>

         <tr>
             <td>Date of first admission in the school with class</td>
             <td>
                 @foreach($details as $detail)
                     @if($detail->label_name=="Admission Date")
                         {{$detail->value}}
                     @endif
                 @endforeach
             </td>
         </tr>

         <tr>
             <td>Date of Birth (in Christian era) according to the admission register (in figures &amp; words)</td>
             <td>{{$student->dob}}</td>
         </tr>

         <tr>
             <td>Class in which the pupil last studied (in figures &amp; words)</td>
             <td>{{$student->class_code}} and {{$student->class_name}}</td>
         </tr>

         <tr>
             <td>School/Board annual examination last taken with result</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Whether failed, if so once/twice in the same class</td>
             <td><input ></td>

         <tr>
             <td>Subject studied</td>
             <td></td>
         </tr>

         <tr>
             <td>Whether qualified for promotion to the higher class. If so to which class (in figures &amp; words)</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Month upto which the pupil has paid school fees</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Any concession availed of: if so, the nature of such concession</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Total no of working days</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Total no of working days when the pupil was present</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Whether NCC Cadet/Boy Scout/Girl Guide (Details may be given)</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Games played or extra curricular activities which the pupil usually took part (mention achievement level there in)</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>General conduct</td>
             <td><input ></td>
         </tr>

         <tr>
             <td>Date of application for certificate</td>
             <td><input type="date"></td>
         </tr>

         <tr>
             <td>Date of issue of certificate</td>
             <td><input type="date"></td>
         </tr>

         <tr>
             <td>Reason for leaving the school</td>
             <td><input></td>
         </tr>

         <tr>
             <td>Any other remarks</td>
             <td><input ></td>
         </tr>
         </tbody>
     </table>
            <div align="center" class="row">
                <div class="col-4">Signature of Class Teacher</div>
                <div class="col-4">Checked by</div>
                <div class="col-4">Principal</div>
            </div>
        </div>
        </body>
    @endforeach
@endforeach
</html>

