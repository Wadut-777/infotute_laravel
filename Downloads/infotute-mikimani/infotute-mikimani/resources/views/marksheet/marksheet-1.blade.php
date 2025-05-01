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
                    <th colspan="2">Subject</th>
                    <th>Unit test-1<br>25</th>
                    <th>Half Yearly<br>50</th>
                    <th>Unit test-2<br>25</th>
                    <th>Annual<br>50</th>
                    <th>Remarks</th>
                </tr>
                        <tr>
                   <td>1</td>
                   <th>ENGLISH</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td rowspan="3">UNIT TEST-1</td>
                </tr>
                        <tr>
                   <td>2</td>
                   <th>MATHEMATICS</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                </tr>
                        <tr>
                   <td>3</td>
                   <th>NURSERY RHYMES</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                </tr>
                        <tr>
                   <td>4</td>
                   <th>CONVERSATION</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                    <td rowspan="3">HALF YEARLY</td>
                </tr>
                        <tr>
                   <td>5</td>
                   <th>DRAWING</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                </tr>
                        <tr>
                   <th colspan="2" style="font-size: large">GRAND TOTAL</th>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Percentage</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td rowspan="3">UNIT TEST-2</td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Rank</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Neatness</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Attendance</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td rowspan="3">ANNUAL</td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Conduct</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Games & Sports</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Literary & Culture </th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td rowspan="5"  style="font-family: bold">
                        <p style="font-size: 16px">PROMOTED TO</p>
                        <p style="font-size: 14px">CLASS..............................</p>
                        <p style="font-size: 16px">DETAILED IN</p>
                        <p style="font-size: 14px">CLASS..............................</p>
                    </td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">Signature</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">a. Class Teacher</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">b. Headmistress/Principal</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                        <tr>
                    <th colspan="2" style="text-align: left">c. Parent/Guardian</th>
                    <td></td>
                    <td></td>
                    <td></td>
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
