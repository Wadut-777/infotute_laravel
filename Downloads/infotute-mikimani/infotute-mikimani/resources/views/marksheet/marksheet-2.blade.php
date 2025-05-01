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
                            <th>Hlf. Yearly.</th>
                            <th>ANNUAL</th>
                            <th colspan="4">PROMOTION CRITERIA</th>
                            <th rowspan="3">Remarks</th>
                        </tr>
                        <tr>
                           <td>1st</td>
                           <td>2nd</td>
                           <td>Total</td>
                           <td>Total</td>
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
                            <td>100</td>
                            <td>100</td>
                            <td>20%</td>
                            <td>30%</td>
                            <td>50%</td>
                            <td>100%</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>English-I</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td rowspan="6">1st Unit test</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>English-II</td>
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
                            <td>Mathematics</td>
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
                            <td>General Science</td>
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
                            <td>Social Science</td>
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
                            <td>Assamese/Bodo</td>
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
                            <td>Hindi</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td rowspan="5">Half Yearly</td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>Computer</td>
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
                            <td>Moral Science</td>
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
                            <td>Drawing</td>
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
                        </tr>

                        <tr>
                            <td colspan="2">Percentage</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td rowspan="5">2nd Unit Test</td>
                        </tr>
                        <tr>
                            <td colspan="2">Rank</td>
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
                            <td colspan="2">Neatness</td>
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
                            <td colspan="2">Attendance</td>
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
                            <th colspan="2">Games & Sports</th>
                            <th colspan="2">Literecy & Culture</th>
                            <th>Neatness</th>
                            <th>Homework</th>
                            <th>Charecter</th>
                            <th colspan="2">Work Exp.</th>
                        </tr>

                        <tr>
                            <td colspan="2">1st Unit test</td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="2"></td>
                            <td rowspan="4">Annual</td>
                        </tr>
                        <tr>
                            <td colspan="2">Half Yearly</td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td colspan="2">2nd Unit test</td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td colspan="2">Anuual</td>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="2"></td>
                        </tr>

                        <tr>
                            <th colspan="2">Signature</th>
                            <td colspan="2">1st Unit Test</td>
                            <td colspan="2">Half Yearly</td>
                            <td>2nd Unit test</td>
                            <td>annual</td>
                            <td colspan="4">RESULT</td>
                        </tr>
                        <tr>
                            <th colspan="2">Class Teacher</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                            <td colspan="2" rowspan="2">PROMOTED TO CLASS</td>
                            <td rowspan="2"></td>
                            <td rowspan="3">Principal/Headmistress Signature</td>
                        </tr>
                        <tr>
                            <th colspan="2">Headmistress/Principal</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <th colspan="2">Parents/Guardian</th>
                            <td colspan="2"></td>
                            <td colspan="2"></td>
                            <td></td>
                            <td></td>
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
