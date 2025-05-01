@extends('layouts_new.master')
@section('title')
    Markksheet
@endsection
@section('custom-css')
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        text-align: center;
        padding: 8px;
    }
</style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box">
                <div class="box-body">
                    <div class="row">
                <div class="col-6">
                    <h4>Name.....................................................</h4>
                </div>
                <div class="col-3">
                    <h4>Class......................</h4>
                </div>
                <div class="col-3">
                    <h4>Roll No.............</h4>
                </div>
            </div>
                    <table style="width:100%">
                        <tr>
                            <th rowspan="3" colspan="2">SUBJECT</th>
                            <th colspan="3">UNIT TEST</th>
                            <th colspan="3">Hlf. Yearly.</th>
                            <th colspan="3">ANNUAL</th>
                            <th colspan="4">PROMOTION CRITERIA</th>
                        </tr>
                        <tr>
                           <td>1st</td>
                           <td>2nd</td>
                           <td>Total</td>
                            <td>Theory</td>
                            <td>Prac/Oral</td>
                           <td>Total</td>
                            <td>Theory</td>
                            <td>Prac/Oral</td>
                           <td>Total</td>
                           <td>Unit test</td>
                           <td>Half.Y</td>
                           <td>Annual</td>
                           <td>Total</td>
                        </tr>
                        <tr>
                            <td>50</td>
                            <td>50</td>
                            <td>100</td>
                            <td>80</td>
                            <td>20</td>
                            <td>100</td>
                            <td>80</td>
                            <td>20</td>
                            <td>100</td>
                            <td>20%</td>
                            <td>30%</td>
                            <td>50%</td>
                            <td>100%</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <th>English</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <th>Mathematics</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <th>Science</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <th>Social Science</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <th>Adv.Maths/Computer</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <th>Assamese/Boro/Hindi</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <th>Moral Science</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <th colspan="2">Grand Total</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>8</td>
                            <th>Percentage</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <th>Rank</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <th>Attendance</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <th colspan="2">CO-CURRICULAR</th>
                            <td>Cult.Activity</td>
                            <td>Lity.Activity</td>
                            <td>Sports</td>
                            <td>Homework</td>
                            <td>Cleanliness</td>
                            <td>Character</td>
                            <td>Work Exp.</td>
                            <td colspan="6">Remarks</td>
                        </tr>
                        <tr>
                            <th colspan="2">1st Unit test</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <th>1st Unit Test</th>
                        </tr>
                        <tr>
                            <th colspan="2">Half Yearly</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <th>Half Yearly</th>
                        </tr>
                        <tr>
                            <th colspan="2">2nd Unit test</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <th>2nd Unit test</th>
                        </tr>
                        <tr>
                            <th colspan="2">Annual</th>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <th>Annual</th>
                        </tr>

                        <tr>
                            <th colspan="2">Signature</th>
                            <td colspan="2">1st Unit test</td>
                            <td colspan="2">Half Yearly</td>
                            <td colspan="2">2nd Unit test</td>
                            <td colspan="2">Annual</td>
                            <td colspan="5">Result</td>
                        </tr>
                        <tr>
                            <th colspan="2">Class Teacher</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2" rowspan="2">PROMOTED TO CLASS</td>
                            <td rowspan="2"></td>
                            <td colspan="2" rowspan="3">Principal/Headmistress Signature</td>
                        </tr>
                        <tr>
                            <th colspan="2">Parent/Guardian</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <th colspan="2">Parents/Guardian</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td colspan="2">DETAILED IN CLASS</td>
                            <td></td>
                        </tr>

                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

@endsection
