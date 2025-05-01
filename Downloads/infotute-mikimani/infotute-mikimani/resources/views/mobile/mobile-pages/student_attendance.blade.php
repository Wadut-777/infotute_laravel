@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">

        <div class="container">
            <div class="card">
                <div class="card-body">
                    <p style="text-align: justify">
                       <b>Class</b>  - Computer <br>
                        <b>Section </b> - A
                    </p>
                </div>
            </div>
        </div>

        <div class="container" style="margin-top: 5%">
            <div class="card">
                <div class="card-body">
                    <table class="data-table w-100" id="dataTable">
                        <thead style="text-align: center">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>

                                <select name="dataTable_length" aria-controls="dataTable" class="form-select form-select-sm">
                                    <option value="10">P</option>
                                    <option value="25">L</option>
                                    <option value="50">CL</option>
                                    <option value="100">SL</option>
                                    <option value="100">H</option>
                                </select>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td style="text-align: center">1</td>
                            <td style="text-align: center">Abi</td>
                            <td>
                                <span class="badge bg-success">P</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center">2</td>
                            <td style="text-align: center">Pari</td>
                            <td>
                                <span class="badge bg-danger">A</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center">3</td>
                            <td style="text-align: center">mmm</td>
                            <td>
                                <span class="badge bg-warning">L</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center">4</td>
                            <td style="text-align: center">Abi</td>
                            <td>
                                <span class="badge bg-success">P</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center">5</td>
                            <td style="text-align: center">Accountant</td>
                            <td>
                                <span class="badge bg-success">A</span>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
