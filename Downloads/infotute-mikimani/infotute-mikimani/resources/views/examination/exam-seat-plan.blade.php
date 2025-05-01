@extends('layouts_new.master')

@section('title')
    Examination Seat Plan
@endsection

@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/student attendance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Examination Seat Plan</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Examination Seat Plan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">
                    <div class="row">
                    <div class="col-xl-9 col-lg-12 col-md-12 col-12">
                    <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">KAUSHIK PRADHAN</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Prithvi Dube</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Bornil Sinha</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Musharaf Alam</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Anurag Nath</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Mustafa Rahman</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Rehan Handique</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Joshua Singson</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Anumita Paul</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Arham Mamun</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Madhu Jain</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Anurag Nath</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Prithvi Dube</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Mustafa Rahman</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Wadut Mamun</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Josua Baskey</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Rinki Brahma</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Rohit Agarwal</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Jatin Sharma</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Surojit Roy</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Pranab Karmakar</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Abhinav Barua</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Jeev Bordoloi</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Rehan Handique</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Azhan Alam</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Dristi Sangma</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: blue"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Anisha Sarkar</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="ms-15">
                                                    <h6 class="mb-0">Ajit Sarma</h6>
                                                    <p class="text-fade fs-12 mb-0">Class</p>
                                                </div>
                                            </div>
                                            <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: green"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        </tbody>
                    </table>
                    </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4 col-4">
                        <div class="box bg-secondary-light">
                            <div  class="box-body">
                                <div  class="box">
                                    <div class="box-body">
                                <div class="row">
                                    <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                    <div class="col-10">
                                        <div class="ms-15">
                                            <h6 class="mb-0">Albinus Marak</h6>
                                            <p class="text-fade fs-12 mb-0">Class</p>
                                        </div>
                                    </div>
                                </div>
                                    </div>
                                </div>
                                <div  class="box">
                                    <div class="box-body">
                                <div class="row">
                                    <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                    <div class="col-10">
                                        <div class="ms-15">
                                            <h6 class="mb-0">Anurag Thakur</h6>
                                            <p class="text-fade fs-12 mb-0">Class</p>
                                        </div>
                                    </div>
                                </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="row" style="margin-top: 2%">
                        <div class="col-4"><h5>English</h5></div>
                        <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: red"></i></div>
                    </div>
                    <div class="row">
                        <div class="col-4"><h5>Science</h5></div>
                        <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: green"></i></div>
                    </div>
                    <div class="row">
                        <div class="col-4"><h5>Maths</h5></div>
                        <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: blue"></i></div>
                    </div>
                </div>
            </div>

        </div>
    </div>


@endsection

@section('custom-script')

@endsection
